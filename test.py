import face_recognition
import cv2
import os
import time

# Dossier des visages enregistrés
database_folder = "C:/xampp/htdocs/cinema/views/back/login/Modern Login Page Design/uploads"

def recognize_face():
    # Caméra sans affichage
    video_capture = cv2.VideoCapture(0, cv2.CAP_DSHOW)

    if not video_capture.isOpened():
        print("Erreur : impossible d'ouvrir la caméra.")
        return None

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
        if frame_counter % 5 == 0:
            face_locations = face_recognition.face_locations(small_frame, model="hog")
            face_encodings = face_recognition.face_encodings(small_frame, face_locations)

            for face_encoding in face_encodings:
                best_match_name = None
                best_match_score = float('inf')

                for filename in os.listdir(database_folder):
                    if not filename.lower().endswith(('.png', '.jpg', '.jpeg')):
                        continue

                    image_path = os.path.join(database_folder, filename)
                    known_face = face_recognition.load_image_file(image_path)
                    encodings = face_recognition.face_encodings(known_face)

                    if len(encodings) == 0:
                        continue

                    known_face_encoding = encodings[0]
                    distance = face_recognition.face_distance([known_face_encoding], face_encoding)[0]

                    if distance < best_match_score:
                        best_match_score = distance
                        best_match_name = filename

                if best_match_name and best_match_score < 0.6:
                    recognized_face = best_match_name
                    break

        if time.time() - start_time > 10:
            break

        if recognized_face:
            break

    video_capture.release()
    cv2.destroyAllWindows()

    return recognized_face

# Appel de la fonction sans interface
result = recognize_face()

if result:
    print(f"✅ Visage reconnu : {result}")
else:
    print("❌ Aucun visage reconnu")
