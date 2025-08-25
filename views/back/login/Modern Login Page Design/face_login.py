import face_recognition
import cv2
import os
import time
import sys

# Dossier des visages enregistrés
database_folder = "C:/xampp/htdocs/cinema/views/back/login/Modern Login Page Design/uploads"

def recognize_face():
    # Vérifier si le dossier existe
    if not os.path.exists(database_folder):
        print("Dossier des visages non trouvé")
        return None
    
    # Vérifier s'il y a des images dans le dossier
    image_files = [f for f in os.listdir(database_folder) if f.lower().endswith(('.png', '.jpg', '.jpeg'))]
    if not image_files:
        print("Aucune image de visage trouvée dans la base de données")
        return None

    # Caméra sans affichage
    video_capture = cv2.VideoCapture(0, cv2.CAP_DSHOW)

    if not video_capture.isOpened():
        print("Erreur : impossible d'ouvrir la caméra.")
        return None

    print("Caméra activée, recherche de visage en cours...")
    
    start_time = time.time()
    frame_counter = 0
    recognized_face = None

    while True:
        ret, frame = video_capture.read()
        if not ret:
            print("Erreur : aucune image capturée.")
            break

        small_frame = cv2.resize(frame, (640, 480))

        frame_counter += 1
        if frame_counter % 5 == 0:  # Traiter une frame sur 5 pour optimiser
            try:
                face_locations = face_recognition.face_locations(small_frame, model="hog")
                
                if not face_locations:
                    continue  # Aucun visage détecté, continuer
                
                face_encodings = face_recognition.face_encodings(small_frame, face_locations)

                for face_encoding in face_encodings:
                    best_match_name = None
                    best_match_score = float('inf')

                    for filename in image_files:
                        image_path = os.path.join(database_folder, filename)
                        
                        try:
                            known_face = face_recognition.load_image_file(image_path)
                            encodings = face_recognition.face_encodings(known_face)

                            if len(encodings) == 0:
                                continue

                            known_face_encoding = encodings[0]
                            distance = face_recognition.face_distance([known_face_encoding], face_encoding)[0]

                            if distance < best_match_score:
                                best_match_score = distance
                                best_match_name = filename
                                
                        except Exception as e:
                            print(f"⚠️ Erreur lors du traitement de {filename}: {str(e)}")
                            continue

                    # Seuil de reconnaissance (0.6 = 60% de similarité)
                    if best_match_name and best_match_score < 0.6:
                        recognized_face = best_match_name
                        print(f"Visage reconnu : {best_match_name} (score: {best_match_score:.3f})")
                        break

            except Exception as e:
                print(f"Erreur lors de la reconnaissance: {str(e)}")
                continue

        # Limite de temps (10 secondes)
        if time.time() - start_time > 10:
            print("Temps écoulé, aucun visage reconnu")
            break

        if recognized_face:
            break

    video_capture.release()
    cv2.destroyAllWindows()

    return recognized_face

if __name__ == "__main__":
    try:
        result = recognize_face()
        
        if result:
            print(f"Visage reconnu : {result}")
            sys.exit(0)  # Succès
        else:
            print("Aucun visage reconnu")
            sys.exit(1)  # Échec
            
    except Exception as e:
        print(f"Erreur critique : {str(e)}")
        sys.exit(2)  # Erreur
