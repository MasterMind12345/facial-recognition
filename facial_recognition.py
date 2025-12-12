import face_recognition
import sys
import json
import os

def compare_faces(reference_path, test_path):
    try:
        # Vérification des fichiers
        if not os.path.exists(reference_path):
            return {"error": "Reference image not found", "match": False}
        
        if not os.path.exists(test_path):
            return {"error": "Test image not found", "match": False}

        # Chargement des images
        ref_image = face_recognition.load_image_file(reference_path)
        test_image = face_recognition.load_image_file(test_path)

        # Encodage des visages
        ref_encodings = face_recognition.face_encodings(ref_image)
        test_encodings = face_recognition.face_encodings(test_image)

        if not ref_encodings:
            return {"error": "No face found in reference image", "match": False}
            
        if not test_encodings:
            return {"error": "No face found in test image", "match": False}

        # Comparaison
        results = face_recognition.compare_faces([ref_encodings[0]], test_encodings[0])
        distance = face_recognition.face_distance([ref_encodings[0]], test_encodings[0])[0]

        return {
            "match": bool(results[0]),
            "distance": float(distance),
            "status": "success"
        }

    except Exception as e:
        return {"error": str(e), "match": False, "status": "error"}

if __name__ == "__main__":
    try:
        if len(sys.argv) != 3:
            print(json.dumps({"error": "Invalid arguments", "match": False}))
            sys.exit(1)
            
        result = compare_faces(sys.argv[1], sys.argv[2])
        print(json.dumps(result))
        
    except Exception as e:
        print(json.dumps({"error": f"Fatal error: {str(e)}", "match": False}))
        sys.exit(1)