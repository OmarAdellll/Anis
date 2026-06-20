"""
build_index.py
Rebuilds the lost-pet-matching index from ANIS stray reports.

Two ways to run:
  CLI:        python build_index.py
  Imported:   from build_index import build; build()
"""

import os
import time
import numpy as np
import pymysql
from PIL import Image
import torch
import torchvision.transforms as transforms
import torchvision.models as models
import torch.nn as nn
from dotenv import load_dotenv

load_dotenv()
SCRIPT_DIR   = os.path.dirname(os.path.abspath(__file__))
DB_HOST      = os.getenv("DB_HOST", "127.0.0.1")
DB_PORT      = int(os.getenv("DB_PORT", "3306"))
DB_DATABASE  = os.getenv("DB_DATABASE", "anis")
DB_USERNAME  = os.getenv("DB_USERNAME", "root")
DB_PASSWORD  = os.getenv("DB_PASSWORD", "")
STORAGE_PATH = os.getenv("STORAGE_PATH") or os.path.join(SCRIPT_DIR, "..", "storage", "app", "public")
INDEX_FILE   = os.path.join(SCRIPT_DIR, "index.npz")
VECTOR_DIM   = 512


def build():
    """Build the index from DB + storage. Returns count of indexed reports."""

    print("Connecting to MySQL...")
    try:
        conn = pymysql.connect(
            host=DB_HOST, port=DB_PORT, user=DB_USERNAME,
            password=DB_PASSWORD, database=DB_DATABASE, charset='utf8mb4'
        )
    except pymysql.err.OperationalError as e:
        print(f"ERROR: Could not connect to MySQL.")
        print(f"  Host={DB_HOST}:{DB_PORT}  DB={DB_DATABASE}  User={DB_USERNAME}")
        print(f"  Detail: {e}")
        raise

    with conn.cursor() as cursor:
        cursor.execute("""
            SELECT id, image
            FROM stray_reports
            WHERE status IN ('open', 'rescue_pending')
              AND image IS NOT NULL
              AND image != ''
            ORDER BY id
        """)
        rows = cursor.fetchall()
    conn.close()

    print(f"Found {len(rows)} reports with status open/rescue_pending and an image.")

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

    ids, vectors = [], []
    start = time.time()

    for i, (report_id, image_rel) in enumerate(rows, 1):
        image_full = os.path.join(STORAGE_PATH, image_rel)
        if not os.path.exists(image_full):
            print(f"  [{i}/{len(rows)}] SKIP report #{report_id} (image not found on disk)")
            continue
        try:
            img = Image.open(image_full).convert("RGB")
            tensor = transform(img).unsqueeze(0)
            with torch.no_grad():
                vec = model(tensor)[0].numpy().astype(np.float32)
            vec = vec / (np.linalg.norm(vec) + 1e-10)
            ids.append(report_id)
            vectors.append(vec)
            print(f"  [{i}/{len(rows)}] OK   report #{report_id}")
        except Exception as e:
            print(f"  [{i}/{len(rows)}] FAIL report #{report_id}: {e}")

    ids_arr = np.array(ids, dtype=np.int64)
    vectors_arr = np.array(vectors, dtype=np.float32) if vectors else np.zeros((0, VECTOR_DIM), dtype=np.float32)
    np.savez(INDEX_FILE, ids=ids_arr, vectors=vectors_arr)

    elapsed = time.time() - start
    print()
    print(f"Done in {elapsed:.1f}s")
    print(f"  Indexed: {len(ids)} / {len(rows)} reports")
    print(f"  Saved to: {INDEX_FILE}")
    return len(ids)


if __name__ == '__main__':
    build()