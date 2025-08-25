@echo off
echo ========================================
echo    Installation automatique de PHPMailer
echo ========================================
echo.

echo 1. Verification de Composer...
composer --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ Composer n'est pas installe ou pas dans le PATH
    echo.
    echo Veuillez installer Composer depuis : https://getcomposer.org/
    echo Ou telecharger composer.phar et le placer dans ce dossier
    echo.
    pause
    exit /b 1
)

echo ✅ Composer detecte
echo.

echo 2. Installation de PHPMailer...
composer install

if %errorlevel% neq 0 (
    echo ❌ Erreur lors de l'installation
    echo.
    echo Verifiez que vous avez une connexion internet
    echo et que Composer est correctement configure
    echo.
    pause
    exit /b 1
)

echo ✅ PHPMailer installe avec succes !
echo.

echo 3. Verification de l'installation...
if exist "vendor\autoload.php" (
    echo ✅ Fichier vendor\autoload.php trouve
) else (
    echo ❌ Fichier vendor\autoload.php manquant
    pause
    exit /b 1
)

echo.
echo ========================================
echo    Installation terminee avec succes !
echo ========================================
echo.
echo Prochaines etapes :
echo 1. Configurez vos identifiants Gmail dans forgot-password.php
echo 2. Testez avec test_phpmailer.php
echo 3. Testez le systeme de mot de passe oublie
echo.
echo Appuyez sur une touche pour fermer...
pause >nul
