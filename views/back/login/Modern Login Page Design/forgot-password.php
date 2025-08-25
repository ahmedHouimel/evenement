<?php
session_start();
require_once __DIR__ . "/../../../../config.php";
require_once __DIR__ . "/../../../../controllers/UserController.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . "/../../../../vendor/autoload.php";

$controller = new UserController(config::getConnexion());
$step = $_GET['step'] ?? 'email';
$message = '';
$error = '';

// ---------------- FONCTION D'ENVOI EMAIL ----------------
function sendEmailPHPMailer($to, $subject, $messageBody) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // SMTP du provider
        $mail->SMTPAuth   = true; // Authentification SMTP
        $mail->Username   = 'houimelahmed1@gmail.com'; // ton email
        $mail->Password   = 'oqov fvip xnlq uezf'; // mot de passe ou app password
        $mail->SMTPSecure = 'tls'; // Protocolle de sécurité
        $mail->Port       = 587; // Port

        $mail->setFrom('tonmail@gmail.com', 'Cinema'); // Expéditeur
        $mail->addAddress($to); // Destinataire

        $mail->isHTML(true); // Format HTML
        $mail->Subject = $subject; // Sujet
        $mail->Body    = $messageBody; // Corps du message

        $mail->send();
        return true; // Envoi réussi
    } catch (Exception $e) {
        return "Erreur PHPMailer: {$mail->ErrorInfo}"; // Erreur
    }
} // Fin de la fonction sendEmailPHPMailer

// ---------------- ÉTAPE 1: EMAIL ---------------- //
if ($step === 'email' && $_SERVER['REQUEST_METHOD'] === 'POST') { // Si l'étape est email et la méthode est POST
    $email = trim($_POST['email'] ?? '');
    if (empty($email)) { // Si l'email est vide
        $error = "Veuillez saisir votre email"; // Erreur
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format d'email invalide";
    } else {
        $user = $controller->getUserByEmail($email);
        if ($user) {
            $code = sprintf("%06d", mt_rand(0, 999999));
            $_SESSION['reset_code'] = $code;
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_expires'] = time() + (15 * 60);

            $subject = "Code de réinitialisation - Cinema";
            $messageBody = "
                <html>
                <body>
                    <h2>🔐 Code de réinitialisation de mot de passe</h2>
                    <p>Bonjour,</p>
                    <p>Votre code est : <b style='font-size:20px;color:#667eea'>$code</b></p>
                    <p>⚠️ Il expire dans 15 minutes.</p>
                    <p>Cordialement,<br>L'équipe Cinema</p>
                </body>
                </html>
            ";

            $emailSent = sendEmailPHPMailer($email, $subject, $messageBody);
            if ($emailSent === true) {
                $message = "✅ Code envoyé à votre email.";
            } else {
                $message = "⚠️ Code généré : <b>$code</b> (email non envoyé : $emailSent)";
            }
            $step = 'code';
        } else {
            $error = "Aucun compte trouvé avec cet email";
        }
    }
}

// ---------------- ÉTAPE 2: CODE ----------------
if ($step === 'code' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputCode = trim($_POST['code'] ?? '');
    if (empty($inputCode)) {
        $error = "Veuillez saisir le code";
    } elseif (strlen($inputCode) !== 6 || !is_numeric($inputCode)) {
        $error = "Le code doit contenir exactement 6 chiffres";
    } elseif (isset($_SESSION['reset_code'], $_SESSION['reset_expires']) && time() <= $_SESSION['reset_expires']) {
        if ($_SESSION['reset_code'] === $inputCode) {
            $step = 'password';
            $message = "Code vérifié ✅ Vous pouvez maintenant définir votre nouveau mot de passe.";
        } else {
            $error = "Code incorrect, veuillez réessayer";
        }
    } else {
        $error = "Code expiré, veuillez demander un nouveau code";
        $step = 'email';
        unset($_SESSION['reset_code'], $_SESSION['reset_email'], $_SESSION['reset_expires']);
    }
}

// ---------------- ÉTAPE 3: NOUVEAU MOT DE PASSE ----------------
if ($step === 'password' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($password) || empty($confirmPassword)) {
        $error = "Tous les champs sont obligatoires";
    } elseif (strlen($password) < 6) {
        $error = "Le mot de passe doit contenir au moins 6 caractères";
    } elseif ($password !== $confirmPassword) {
        $error = "Les mots de passe ne correspondent pas";
    } else {
        if (isset($_SESSION['reset_email'], $_SESSION['reset_expires']) && time() <= $_SESSION['reset_expires']) {
            try {
                $controller->updatePassword($_SESSION['reset_email'], password_hash($password, PASSWORD_DEFAULT));
                unset($_SESSION['reset_code'], $_SESSION['reset_email'], $_SESSION['reset_expires']);
                $message = "Mot de passe modifié avec succès ! Vous pouvez maintenant vous connecter.";
                $step = 'success';
            } catch (Exception $e) {
                $error = "Erreur lors de la modification du mot de passe : " . $e->getMessage();
            }
        } else {
            $error = "Session expirée, veuillez recommencer";
            $step = 'email';
            unset($_SESSION['reset_code'], $_SESSION['reset_email'], $_SESSION['reset_expires']);
        }
    }
}

// Nettoyer les sessions expirées
if (isset($_SESSION['reset_expires']) && time() > $_SESSION['reset_expires']) {
    unset($_SESSION['reset_code'], $_SESSION['reset_email'], $_SESSION['reset_expires']);
    if ($step !== 'email') {
        $step = 'email';
        $error = "Session expirée, veuillez recommencer";
    }
}
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .logo {
            font-size: 2.5em;
            margin-bottom: 20px;
            color: #667eea;
        }

        h1 {
            color: #333;
            margin-bottom: 30px;
            font-size: 1.8em;
        }

        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }

        .step {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e0e0e0;
            color: #666;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 10px;
            font-weight: bold;
            font-size: 14px;
        }

        .step.active {
            background: #667eea;
            color: white;
        }

        .step.completed {
            background: #4CAF50;
            color: white;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
        }

        .code-input {
            text-align: center;
            font-size: 20px;
            letter-spacing: 5px;
            font-weight: bold;
        }

        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 25px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            transition: transform 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .btn-secondary {
            background: #6c757d;
            margin-top: 10px;
        }

        .message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .back-link {
            margin-top: 20px;
        }

        .back-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        .timer {
            color: #666;
            font-size: 14px;
            margin-top: 10px;
        }

        .resend-link {
            margin-top: 15px;
        }

        .resend-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }

        .resend-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">🔐</div>
        
        <!-- Indicateur d'étapes -->
        <div class="step-indicator">
            <div class="step <?php echo $step === 'email' ? 'active' : ($step === 'code' || $step === 'password' || $step === 'success' ? 'completed' : ''); ?>">1</div>
            <div class="step <?php echo $step === 'code' ? 'active' : ($step === 'password' || $step === 'success' ? 'completed' : ''); ?>">2</div>
            <div class="step <?php echo $step === 'password' ? 'active' : ($step === 'success' ? 'completed' : ''); ?>">3</div>
        </div>

        <?php if ($message): ?>
            <div class="message success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- ÉTAPE 1: SAISIE EMAIL -->
        <?php if ($step === 'email'): ?>
            <h1>Mot de passe oublié</h1>
            <p style="color: #666; margin-bottom: 30px;">
                Entrez votre email pour recevoir un code de vérification
            </p>
            
            <form method="POST" action="?step=email">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="votre@email.com" 
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
                
                <button type="submit" class="btn">
                    <i class="fas fa-paper-plane"></i> Envoyer le code
                </button>
            </form>

        <!-- ÉTAPE 2: SAISIE DU CODE -->
        <?php elseif ($step === 'code'): ?>
            <h1>Code de vérification</h1>
            <p style="color: #666; margin-bottom: 30px;">
                Entrez le code à 6 chiffres envoyé à votre email
            </p>
            
            <form method="POST" action="?step=code">
                <div class="form-group">
                    <label for="code">Code de vérification</label>
                    <input type="text" id="code" name="code" class="code-input" 
                           placeholder="000000" maxlength="6" pattern="[0-9]{6}" required>
                </div>
                
                <button type="submit" class="btn">
                    <i class="fas fa-check"></i> Vérifier le code
                </button>
                
                <div class="timer">
                    ⏰ Code valide pendant 15 minutes
                </div>
                
                <div class="resend-link">
                    <a href="?step=email">Demander un nouveau code</a>
                </div>
            </form>

        <!-- ÉTAPE 3: NOUVEAU MOT DE PASSE -->
        <?php elseif ($step === 'password'): ?>
            <h1>Nouveau mot de passe</h1>
            <p style="color: #666; margin-bottom: 30px;">
                Définissez votre nouveau mot de passe
            </p>
            
            <form method="POST" action="?step=password">
                <div class="form-group">
                    <label for="password">Nouveau mot de passe</label>
                    <input type="password" id="password" name="password" 
                           placeholder="Nouveau mot de passe" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirmer le mot de passe</label>
                    <input type="password" id="confirm_password" name="confirm_password" 
                           placeholder="Confirmer le mot de passe" required>
                </div>
                
                <button type="submit" class="btn">
                    <i class="fas fa-save"></i> Modifier le mot de passe
                </button>
            </form>

        <!-- ÉTAPE 4: SUCCÈS -->
        <?php elseif ($step === 'success'): ?>
            <h1>Mot de passe modifié !</h1>
            <div style="color: #4CAF50; font-size: 4em; margin: 20px 0;">✅</div>
            <p style="color: #666; margin-bottom: 30px;">
                Votre mot de passe a été modifié avec succès. Vous pouvez maintenant vous connecter.
            </p>
            
            <a href="index.php?page=login" class="btn">
                <i class="fas fa-sign-in-alt"></i> Aller à la connexion
            </a>
        <?php endif; ?>

        <div class="back-link">
            <a href="index.php?page=login">
                <i class="fas fa-arrow-left"></i> Retour à la connexion
            </a>
        </div>
    </div>

    <script>
        // Auto-focus sur le premier champ
        document.addEventListener('DOMContentLoaded', function() {
            const firstInput = document.querySelector('input');
            if (firstInput) {
                firstInput.focus();
            }
        });

        // Gestion du code à 6 chiffres
        const codeInput = document.getElementById('code');
        if (codeInput) {
            codeInput.addEventListener('input', function(e) {
                // Supprimer tout ce qui n'est pas un chiffre
                this.value = this.value.replace(/[^0-9]/g, '');
                
                // Limiter à 6 chiffres
                if (this.value.length > 6) {
                    this.value = this.value.slice(0, 6);
                }
            });
        }
    </script>
</body>
</html>
