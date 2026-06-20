"""
detector.py
YOLOv8-based pet detector. Used by /api/validate to check that
uploaded photos actually contain the animal the user claims.
"""

import io
import logging
from PIL import Image, UnidentifiedImageError
import numpy as np
from ultralytics import YOLO

logger = logging.getLogger(__name__)

# Tuneable values
MODEL_NAME = "yolov8n.pt"
CONFIDENCE_THRESHOLD = 0.35
SUPPORTED_ANIMALS = {"cat", "dog"}


class PetDetector:
    """
    Loads YOLOv8 once at startup, then runs inference per request.

    detect(image_bytes) returns a dict like:
      {
        "accepted": True,
        "detections": [{"animal": "cat", "confidence": 0.91}],
        "message": "..."
      }
    """

    def __init__(self):
        logger.info("Loading YOLO model: %s", MODEL_NAME)
        self._model = YOLO(MODEL_NAME)
        logger.info("YOLO model loaded.")

    def detect(self, image_bytes: bytes) -> dict:
        image_array = self._bytes_to_array(image_bytes)
        detections = self._run_inference(image_array)

        if detections:
            names = ", ".join(d["animal"] for d in detections)
            return {
                "accepted": True,
                "detections": detections,
                "message": f"{len(detections)} animal(s) detected ({names}).",
            }
        return {
            "accepted": False,
            "detections": [],
            "message": "No cat or dog detected in the image.",
        }

    @staticmethod
    def _bytes_to_array(image_bytes: bytes) -> np.ndarray:
        try:
            pil_image = Image.open(io.BytesIO(image_bytes)).convert("RGB")
        except UnidentifiedImageError:
            raise ValueError("Could not decode uploaded file as an image.")
        return np.array(pil_image)

    def _run_inference(self, image_array: np.ndarray) -> list:
        results = self._model.predict(
            source=image_array,
            conf=CONFIDENCE_THRESHOLD,
            verbose=False,
        )

        # Keep only highest-confidence detection per animal class
        best = {}
        for result in results:
            if result.boxes is None:
                continue
            for box in result.boxes:
                class_id = int(box.cls[0].item())
                class_name = result.names[class_id].lower()
                confidence = round(float(box.conf[0].item()), 4)

                if class_name not in SUPPORTED_ANIMALS:
                    continue  # ignore "person", "car", etc.

                if class_name not in best or confidence > best[class_name]["confidence"]:
                    best[class_name] = {"animal": class_name, "confidence": confidence}

        return list(best.values())