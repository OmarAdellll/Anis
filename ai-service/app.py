"""
app.py
Flask microservice for ANIS lost-pet image matching.

Endpoints:
  GET  /api/status   - service health & stats (no auth)
  POST /api/match    - find similar pets (needs X-API-Key header + form file 'image')
  POST /api/rebuild  - trigger background index rebuild (needs X-API-Key header)

Run with:  python app.py
"""

import os
import threading
from datetime import datetime
import numpy as np
from PIL import Image
import torch
import torchvision.transforms as transforms
import torchvision.models as models
import torch.nn as nn
from flask import Flask, request, jsonify
from dotenv import load_dotenv
from detector import PetDetector

import build_index

# -- Config -----------------------------------------------------------
load_dotenv()
SCRIPT_DIR     = os.path.dirname(os.path.abspath(__file__))
INDEX_FILE     = os.path.join(SCRIPT_DIR, "index.npz")
API_KEY        = os.getenv("AI_SERVICE_KEY", "")
HOST           = os.getenv("AI_SERVICE_HOST", "127.0.0.1")
PORT           = int(os.getenv("AI_SERVICE_PORT", "5000"))
MAX_RESULTS    = int(os.getenv("MAX_RESULTS", "12"))
MAX_UPLOAD_MB  = 8
VECTOR_DIM     = 512

if not API_KEY:
    print("WARNING: AI_SERVICE_KEY is empty in .env. The service will reject all match/rebuild requests.")

# -- Flask app --------------------------------------------------------
app = Flask(__name__)
app.config['MAX_CONTENT_LENGTH'] = MAX_UPLOAD_MB * 1024 * 1024

# -- Load model once at startup --------------------------------------
print("Loading ResNet18 model...")
weights = models.ResNet18_Weights.IMAGENET1K_V1
model = models.resnet18(weights=weights)
model.fc = nn.Identity()
model.eval()

transform = transforms.Compose([
    transforms.Resize(256),
    transforms.CenterCrop(224),
    transforms.ToTensor(),
    transforms.Normalize(mean=[0.485, 0.456, 0.406], std=[0.229, 0.224, 0.225])
])

# -- Load YOLO detector at startup (used by /api/validate) ----------
pet_detector = PetDetector()

# -- In-memory index state -------------------------------------------
index_lock      = threading.Lock()
rebuild_lock    = threading.Lock()
index_ids       = np.array([], dtype=np.int64)
index_vectors   = np.zeros((0, VECTOR_DIM), dtype=np.float32)
last_loaded_at  = None
last_rebuild_at = None
is_rebuilding   = False


def load_index_from_disk():
    """Load index.npz into memory."""
    global index_ids, index_vectors, last_loaded_at
    if not os.path.exists(INDEX_FILE):
        print(f"No index file at {INDEX_FILE}. Run build_index.py first.")
        with index_lock:
            index_ids = np.array([], dtype=np.int64)
            index_vectors = np.zeros((0, VECTOR_DIM), dtype=np.float32)
            last_loaded_at = datetime.now()
        return
    data = np.load(INDEX_FILE)
    with index_lock:
        index_ids = data['ids']
        index_vectors = data['vectors']
        last_loaded_at = datetime.now()
    print(f"Loaded {len(index_ids)} vectors from index.")


load_index_from_disk()


# -- Helpers ----------------------------------------------------------
def check_api_key():
    return request.headers.get('X-API-Key', '') == API_KEY and API_KEY != ''


def embed_image(pil_img):
    tensor = transform(pil_img).unsqueeze(0)
    with torch.no_grad():
        vec = model(tensor)[0].numpy().astype(np.float32)
    return vec / (np.linalg.norm(vec) + 1e-10)


# -- Routes -----------------------------------------------------------
@app.route('/api/status', methods=['GET'])
def status():
    return jsonify({
        'ok': True,
        'service': 'anis-pet-matching',
        'indexed_count': int(len(index_ids)),
        'last_loaded_at': last_loaded_at.isoformat() if last_loaded_at else None,
        'last_rebuild_at': last_rebuild_at.isoformat() if last_rebuild_at else None,
        'is_rebuilding': is_rebuilding,
    })


@app.route('/api/match', methods=['POST'])
def match():
    if not check_api_key():
        return jsonify({'error': 'unauthorized'}), 401

    if 'image' not in request.files:
        return jsonify({'error': 'no image uploaded (expected form field "image")'}), 400

    try:
        img = Image.open(request.files['image'].stream).convert('RGB')
    except Exception as e:
        return jsonify({'error': f'invalid image: {e}'}), 400

    query_vec = embed_image(img)

    with index_lock:
        if len(index_ids) == 0:
            return jsonify({'results': [], 'message': 'index is empty - rebuild needed'})

        # Cosine similarity: since all vectors are unit-normalized, this is a dot product.
        # Result shape: (N,) one similarity per indexed report.
        sims = index_vectors @ query_vec
        order = np.argsort(-sims)[:MAX_RESULTS]

        results = [
            {
                'stray_report_id': int(index_ids[i]),
                'similarity': round(float(sims[i]) * 100.0, 1)
            }
            for i in order
        ]

    return jsonify({'results': results})


@app.route('/api/validate', methods=['POST'])
def validate():
    """
    Checks that the uploaded image matches the expected animal category.

    Rules:
      expected = "cat"   → photo must contain a cat
      expected = "dog"   → photo must contain a dog
      expected = "other" → photo must NOT contain a cat or dog

    Request:
      - X-API-Key header
      - form field 'image' (the uploaded file)
      - form field 'expected' = "cat" | "dog" | "other"
    """
    if not check_api_key():
        return jsonify({'error': 'unauthorized'}), 401

    if 'image' not in request.files:
        return jsonify({'error': 'no image uploaded (expected form field "image")'}), 400

    expected = (request.form.get('expected') or '').strip().lower()
    if expected not in ('cat', 'dog', 'other'):
        return jsonify({'error': 'expected must be "cat", "dog", or "other"'}), 400

    try:
        image_bytes = request.files['image'].read()
        result = pet_detector.detect(image_bytes)
    except ValueError as e:
        return jsonify({'error': str(e)}), 400
    except Exception as e:
        return jsonify({'error': f'detection failed: {e}'}), 500

    detections = result['detections']
    detected_animals = {d['animal'] for d in detections}

    # ─── Case: user selected "other" ─────────────────────────────────
    if expected == 'other':
        if detected_animals:
            wrong = detections[0]
            wrong_animal = wrong['animal'].capitalize()
            return jsonify({
                'accepted': False,
                'detected': wrong['animal'],
                'confidence': wrong['confidence'],
                'all_detections': detections,
                'reason': (
                    f"This looks like a {wrong['animal']}. "
                    f"Please change the animal type to '{wrong_animal}'."
                ),
            })
        return jsonify({
            'accepted': True,
            'detected': None,
            'confidence': None,
            'all_detections': [],
            'reason': "Photo accepted.",
        })

    # ─── Case: user selected "cat" or "dog" ──────────────────────────
    expected_match = next((d for d in detections if d['animal'] == expected), None)

    if expected_match:
        return jsonify({
            'accepted': True,
            'detected': expected,
            'confidence': expected_match['confidence'],
            'all_detections': detections,
            'reason': "Photo accepted.",
        })

    # Strict mode: the expected animal was not detected with sufficient
    # confidence, regardless of whether nothing was detected at all or a
    # different animal was detected. Always reject.
    if not detections:
        detected = None
        confidence = None
        reason = (
            f"We couldn't confidently detect a {expected} in this photo. "
            f"Please upload a clearer photo of a {expected}."
        )
    else:
        other = detections[0]
        detected = other['animal']
        confidence = other['confidence']
        other_animal = other['animal'].capitalize()
        reason = (
            f"You selected {expected.capitalize()}, but this photo looks like a {other['animal']}. "
            f"Please upload a photo of a {expected}, "
            f"or change the animal type to '{other_animal}'."
        )

    return jsonify({
        'accepted': False,
        'detected': detected,
        'confidence': confidence,
        'all_detections': detections,
        'reason': reason,
    })


def do_rebuild():
    """Run the index build, then reload into memory."""
    global is_rebuilding, last_rebuild_at
    try:
        is_rebuilding = True
        print("[rebuild] Starting background rebuild...")
        build_index.build()
        load_index_from_disk()
        last_rebuild_at = datetime.now()
        print("[rebuild] Done.")
    except Exception as e:
        print(f"[rebuild] FAILED: {e}")
    finally:
        is_rebuilding = False



@app.route('/api/rebuild', methods=['POST'])
def rebuild():
    if not check_api_key():
        return jsonify({'error': 'unauthorized'}), 401

    if not rebuild_lock.acquire(blocking=False):
        return jsonify({'ok': True, 'status': 'already rebuilding'}), 202

    def task():
        try:
            do_rebuild()
        finally:
            rebuild_lock.release()

    threading.Thread(target=task, daemon=True).start()
    return jsonify({'ok': True, 'status': 'rebuild started'}), 202


# -- Main -------------------------------------------------------------
if __name__ == '__main__':
    print(f"Starting Flask on http://{HOST}:{PORT}")
    print(f"API key configured: {'YES' if API_KEY else 'NO — set AI_SERVICE_KEY in .env!'}")
    app.run(host=HOST, port=PORT, debug=False)