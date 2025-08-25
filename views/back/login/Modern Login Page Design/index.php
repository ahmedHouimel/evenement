<?php
session_start();
require_once __DIR__ . "/../../../../config.php";
require_once __DIR__ . "/../../../../controllers/UserController.php";

$controller = new UserController(config::getConnexion());
$page = $_GET['page'] ?? 'login';

// ---------------- SIGN UP ----------------
if ($page === 'signup' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (empty($_POST['nom']) || empty($_POST['number']) || empty($_POST['email']) || empty($_POST['password'])) {
            throw new Exception("Tous les champs sont obligatoires !");
        }

        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Format d'email invalide !");
        }

        if (!preg_match('/^[0-9]{10,15}$/', $_POST['number'])) {
            throw new Exception("Le numéro de téléphone doit contenir entre 10 et 15 chiffres !");
        }

        if (strlen($_POST['password']) < 6) {
            throw new Exception("Le mot de passe doit contenir au moins 6 caractères !");
        }

        // Sauvegarde image avec le numéro comme nom (si fournie)
        if (!empty($_POST['face_image'])) {
            $img = $_POST['face_image'];
            $img = str_replace('data:image/png;base64,', '', $img);
            $img = str_replace(' ', '+', $img);
            $data = base64_decode($img);

            if (!is_dir("uploads")) {
                mkdir("uploads", 0777, true);
            }

            $fileName = "uploads/" . $_POST['number'] . ".png";
            file_put_contents($fileName, $data);
        }

        $controller->signup([
            'nom' => htmlspecialchars($_POST['nom']),
            'number' => htmlspecialchars($_POST['number']),
            'email' => htmlspecialchars($_POST['email']),
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT)
        ]);

        $registerMessage = !empty($_POST['face_image']) ? "Inscription réussie et photo sauvegardée ✅" : "Inscription réussie ✅";
        $registerSuccess = true;
    } catch (Exception $e) {
        $registerMessage = $e->getMessage();
        $registerSuccess = false;
    }
}

// ---------------- LOGIN ----------------
if ($page === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (empty($_POST['email']) || empty($_POST['password'])) {
            throw new Exception("Tous les champs sont obligatoires !");
        }

        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Format d'email invalide !");
        }

        $user = $controller->getUserByEmail($_POST['email']);

        if ($user && password_verify($_POST['password'], $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_email'] = $user['email'];

            header("Location: /cinema/views/front/index.php");
            exit;
        } else {
            $error = "Email ou mot de passe incorrect";
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// ---------------- FACE LOGIN ----------------
if ($page === 'face_login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $python = "C:/Users/Mega-PC/AppData/Local/Programs/Python/Python312/python.exe"; 
        $pythonScript = __DIR__ . "/face_login.py";

        if (!file_exists($pythonScript)) {
            echo "Erreur : Script Python introuvable ($pythonScript)";
            exit;
        }

        // Exécution du script Python et récupération du code de sortie
        exec(escapeshellcmd("$python \"$pythonScript\" 2>&1"), $output, $return_var);

        // DEBUG complet (optionnel)
        echo "<pre>=== DEBUG FACE LOGIN ===\n" . htmlspecialchars(implode("\n", $output)) . "\nCode de sortie : $return_var\n=======================</pre>";

        // Gestion selon le code de sortie Python
        if ($return_var === 0) {
            // Visage reconnu
            echo "<span style='color:green;font-weight:bold;'>Visage détecté ✅</span>";
            header("Location: /cinema/views/front/index.php");
            exit;
        } elseif ($return_var === 1) {
            // Aucun visage reconnu
            echo "<span style='color:red;font-weight:bold;'>Aucun visage reconnu ❌</span>";
        } else {
            // Erreur critique dans Python
            echo "<span style='color:orange;font-weight:bold;'>Erreur critique ⚠️</span>";
        }

        exit;
    } catch (Exception $e) {
        echo "Exception PHP : " . htmlspecialchars($e->getMessage());
        exit;
    }
}


// ---------------- LOGOUT ----------------
if ($page === 'logout') {
    $_SESSION = array();

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();
    header("Location: index.php?page=login");
    exit;
}
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <link rel="stylesheet" href="style.css" />
    <title>Connexion | Inscription avec reconnaissance faciale</title>
    <style>
        .error-message {
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }

        .success-message {
            color: green;
            font-size: 14px;
            margin-top: 5px;
        }

        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .loading {
            display: none;
            text-align: center;
            margin: 10px 0;
        }

        .camera-container {
            display: none;
            margin: 15px 0;
            text-align: center;
        }

        .camera-container.active {
            display: block;
        }

        .face-login-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
            margin: 10px 0;
            width: 100%;
            transition: all 0.3s ease;
        }

        .face-login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .camera-controls {
            margin: 10px 0;
        }

        .camera-controls button {
            margin: 5px;
            padding: 8px 16px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 12px;
        }

        #activateCamBtn {
            background: #4CAF50;
            color: white;
        }

        #closeCamBtn {
            background: #f44336;
            color: white;
        }
    </style>
</head>

<body>
    <div class="container" id="container">
        <!-- SIGN UP -->
        <div class="form-container sign-up">
            <form id="signupForm" method="POST" action="index.php?page=signup">
                <h1>Créer un compte</h1>
                <input type="text" name="nom" placeholder="Nom complet" required />
                <input type="text" name="number" placeholder="Numéro de téléphone" required />
                <input type="email" name="email" placeholder="Email" required />
                <div class="password-container">
                    <input type="password" name="password" id="signupPassword" placeholder="Mot de passe" required />
                    <span class="toggle-password" onclick="togglePassword('signupPassword')">
                        <i class="far fa-eye"></i>
                    </span>
                </div>

                <!-- Bouton pour activer la caméra -->
                <button type="button" id="activateCamBtn" class="face-login-btn">
                    📷 Activer la caméra (optionnel)
                </button>

                <!-- Webcam (caché par défaut) -->
                <div id="webcam-container" class="camera-container">
                    <video id="video" width="320" height="240" autoplay></video>
                    <canvas id="canvas" width="320" height="240" style="display:none;"></canvas>
                    <img id="preview" width="320" height="240" style="display:none; border:2px solid #ccc; border-radius:10px;" />
                    
                    <div class="camera-controls">
                        <button type="button" id="captureBtn">📸 Prendre une photo</button>
                        <button type="button" id="retryBtn" style="display:none;">🔄 Reprendre</button>
                        <button type="button" id="keepBtn" style="display:none;">✅ Garder cette photo</button>
                        <button type="button" id="closeCamBtn">❌ Fermer la caméra</button>
                    </div>
                </div>

                <input type="hidden" name="face_image" id="face_image" />

                <div class="loading" id="signupLoading">
                    <i class="fas fa-spinner fa-spin"></i> Traitement en cours...
                </div>

                <button type="submit" id="signupSubmit">S'inscrire</button>

                <?php if (isset($registerMessage) && $page === 'signup'): ?>
                    <p class="<?php echo $registerSuccess ? 'success-message' : 'error-message'; ?>">
                        <?= $registerMessage ?>
                    </p>
                <?php endif; ?>
            </form>
        </div>

        <!-- SIGN IN -->
        <div class="form-container sign-in">
            <form method="POST" action="index.php?page=login" id="loginForm">
                <h1>Se connecter</h1>
                <input type="email" name="email" placeholder="Email" required />
                <div class="password-container">
                    <input type="password" name="password" id="loginPassword" placeholder="Mot de passe" required />
                    <span class="toggle-password" onclick="togglePassword('loginPassword')">
                        <i class="far fa-eye"></i>
                    </span>
                </div>

                <div class="loading" id="loginLoading">
                    <i class="fas fa-spinner fa-spin"></i> Connexion en cours...
                </div>

                <button type="submit" id="loginSubmit">Se connecter</button>

                <!-- Bouton Face ID -->
                <button type="button" id="faceLoginBtn" class="face-login-btn">
                    🎭 Se connecter avec Face ID
                </button>

                <!-- Container pour la caméra Face ID -->
                <div id="faceLoginCamera" class="camera-container">
                    <video id="faceVideo" width="320" height="240" autoplay></video>
                    <div class="camera-controls">
                        <button type="button" id="startFaceRecognition">🔍 Démarrer la reconnaissance</button>
                        <button type="button" id="closeFaceCam">❌ Fermer</button>
                    </div>
                </div>

                <?php if (!empty($error) && $page === 'login'): ?>
                    <p class="error-message"><?= $error ?></p>
                <?php endif; ?>

                <?php if (isset($faceLoginMessage) && $page === 'face_login'): ?>
                    <p class="<?php echo $faceLoginSuccess ? 'success-message' : 'error-message'; ?>">
                        <?= $faceLoginMessage ?>
                    </p>
                <?php endif; ?>

                <p style="margin-top: 15px;">
                    <a href="forgot-password.php" style="color: #555; text-decoration: none;">
                        Mot de passe oublié ?
                    </a>
                </p>
            </form>
        </div>

        <!-- TOGGLE -->
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Content de vous revoir !</h1>
                    <p>Entrez vos informations personnelles pour utiliser toutes les fonctionnalités du site</p>
                    <button class="hidden" id="login">Se connecter</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Bonjour !</h1>
                    <p>Inscrivez-vous avec vos informations personnelles pour utiliser toutes les fonctionnalités du site</p>
                    <button class="hidden" id="register">S'inscrire</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Variables globales
        let videoStream = null;
        let faceVideoStream = null;

        // Éléments du DOM
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const preview = document.getElementById('preview');
        const captureBtn = document.getElementById('captureBtn');
        const retryBtn = document.getElementById('retryBtn');
        const keepBtn = document.getElementById('keepBtn');
        const faceInput = document.getElementById('face_image');
        const signupForm = document.getElementById('signupForm');
        const loginForm = document.getElementById('loginForm');
        const signupLoading = document.getElementById('signupLoading');
        const loginLoading = document.getElementById('loginLoading');
        const signupSubmit = document.getElementById('signupSubmit');
        const loginSubmit = document.getElementById('loginSubmit');
        const activateCamBtn = document.getElementById('activateCamBtn');
        const webcamContainer = document.getElementById('webcam-container');
        const closeCamBtn = document.getElementById('closeCamBtn');
        const faceLoginBtn = document.getElementById('faceLoginBtn');
        const faceLoginCamera = document.getElementById('faceLoginCamera');
        const faceVideo = document.getElementById('faceVideo');
        const startFaceRecognition = document.getElementById('startFaceRecognition');
        const closeFaceCam = document.getElementById('closeFaceCam');

        // ========== GESTION DE LA CAMÉRA D'INSCRIPTION ==========
        
        // Activer la caméra d'inscription
        activateCamBtn.addEventListener('click', async () => {
            try {
                videoStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        width: { ideal: 320 },
                        height: { ideal: 240 }
                    }
                });
                video.srcObject = videoStream;
                webcamContainer.classList.add('active');
                activateCamBtn.style.display = 'none';
            } catch (err) {
                console.error("Erreur caméra: ", err);
                alert("Impossible d'accéder à la caméra. Veuillez vérifier les permissions.");
            }
        });

        // Fermer la caméra d'inscription
        closeCamBtn.addEventListener('click', () => {
            if (videoStream) {
                videoStream.getTracks().forEach(track => track.stop());
                videoStream = null;
            }
            webcamContainer.classList.remove('active');
            activateCamBtn.style.display = 'inline-block';
            preview.style.display = 'none';
            video.style.display = 'block';
            captureBtn.style.display = 'inline-block';
            retryBtn.style.display = 'none';
            keepBtn.style.display = 'none';
            faceInput.value = '';
        });

        // Capture photo
        captureBtn.addEventListener('click', () => {
            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            const dataUrl = canvas.toDataURL('image/png');

            preview.src = dataUrl;
            preview.style.display = "block";
            video.style.display = "none";

            captureBtn.style.display = "none";
            retryBtn.style.display = "inline-block";
            keepBtn.style.display = "inline-block";
        });

        // Reprendre
        retryBtn.addEventListener('click', () => {
            preview.style.display = "none";
            video.style.display = "block";

            captureBtn.style.display = "inline-block";
            retryBtn.style.display = "none";
            keepBtn.style.display = "none";

            faceInput.value = "";
        });

        // Garder
        keepBtn.addEventListener('click', () => {
            faceInput.value = preview.src;
            retryBtn.style.display = "none";
            keepBtn.style.display = "none";

            // Afficher un message de confirmation
            alert("Photo enregistrée avec succès !");
        });

        // ========== GESTION DE LA CAMÉRA FACE ID ==========
        
        // Activer la caméra Face ID
        faceLoginBtn.addEventListener('click', async () => {
            try {
                faceVideoStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        width: { ideal: 320 },
                        height: { ideal: 240 }
                    }
                });
                faceVideo.srcObject = faceVideoStream;
                faceLoginCamera.classList.add('active');
                faceLoginBtn.style.display = 'none';
            } catch (err) {
                console.error("Erreur caméra Face ID: ", err);
                alert("Impossible d'accéder à la caméra. Veuillez vérifier les permissions.");
            }
        });

        // Fermer la caméra Face ID
        closeFaceCam.addEventListener('click', () => {
            if (faceVideoStream) {
                faceVideoStream.getTracks().forEach(track => track.stop());
                faceVideoStream = null;
            }
            faceLoginCamera.classList.remove('active');
            faceLoginBtn.style.display = 'inline-block';
        });

        // Démarrer la reconnaissance faciale
// Démarrer la reconnaissance faciale
startFaceRecognition.addEventListener('click', async () => {
    try {
        const formData = new FormData();
        formData.append('face_image', "test"); // pas utile ici, juste pour POST

        const response = await fetch('index.php?page=face_login', {
            method: 'POST',
            body: formData
        });

        const result = await response.text();
        console.log('Résultat brut du PHP:', result);
        alert(result); // 👉 tu vois tout ce que script python retourne

        // 👉 Quand tu confirmes que tout marche, tu peux remettre la redirection ici
        if (result.includes('✅ Visage')) {
            window.location.href = '/cinema/views/front/index.php';
        }

        closeFaceCam.click();
    } catch (error) {
        console.error('Erreur lors de la reconnaissance:', error);
        alert('Erreur lors de la reconnaissance faciale.');
    }
});


        // ========== GESTION DES FORMULAIRES ==========

        // Vérification avant soumission du formulaire d'inscription
        signupForm.addEventListener('submit', (e) => {
            // Afficher l'indicateur de chargement
            signupLoading.style.display = "block";
            signupSubmit.disabled = true;
        });

        // Gestion de la soumission du formulaire de connexion
        loginForm.addEventListener('submit', (e) => {
            loginLoading.style.display = "block";
            loginSubmit.disabled = true;
        });

        // Fonction pour afficher/masquer le mot de passe
        function togglePassword(inputId) {
            const passwordInput = document.getElementById(inputId);
            const eyeIcon = passwordInput.nextElementSibling.querySelector('i');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        // Animation de bascule entre connexion et inscription
        const container = document.getElementById("container");
        const registerBtn = document.getElementById("register");
        const loginBtn = document.getElementById("login");

        registerBtn.addEventListener("click", () => {
            container.classList.add("active");
        });

        loginBtn.addEventListener("click", () => {
            container.classList.remove("active");
        });

        // Nettoyage des streams lors de la fermeture de la page
        window.addEventListener('beforeunload', () => {
            if (videoStream) {
                videoStream.getTracks().forEach(track => track.stop());
            }
            if (faceVideoStream) {
                faceVideoStream.getTracks().forEach(track => track.stop());
            }
        });
    </script>
</body>

</html>