<?php
// Configuration Gmail pour l'envoi d'emails
// REMPLACEZ CES VALEURS PAR VOS PROPRES INFORMATIONS

// Votre email Gmail
$GMAIL_USERNAME = "votreemail@gmail.com";

// Votre mot de passe d'application Gmail (PAS votre mot de passe normal !)
$GMAIL_PASSWORD = "votre_mot_de_passe_app";

// ====================================
// COMMENT OBTENIR UN MOT DE PASSE D'APPLICATION GMAIL
// ====================================

/*
ÉTAPES :
1. Allez sur https://myaccount.google.com/
2. Cliquez sur "Sécurité"
3. Activez "L'authentification à 2 facteurs" si ce n'est pas déjà fait
4. Cliquez sur "Mots de passe d'application"
5. Sélectionnez "Autre (nom personnalisé)" et tapez "Cinema"
6. Cliquez sur "Générer"
7. Copiez le mot de passe de 16 caractères généré
8. Collez-le dans $GMAIL_PASSWORD ci-dessus

IMPORTANT : 
- N'utilisez JAMAIS votre mot de passe Gmail normal
- Utilisez TOUJOURS un mot de passe d'application
- Gardez ce fichier sécurisé et ne le partagez pas
*/

// ====================================
// TEST DE LA CONFIGURATION
// ====================================

if ($GMAIL_USERNAME === "votreemail@gmail.com" || $GMAIL_PASSWORD === "votre_mot_de_passe_app") {
    echo "<div style='background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; margin: 20px; border-radius: 5px;'>";
    echo "<h3>⚠️ Configuration Gmail non terminée</h3>";
    echo "<p>Vous devez configurer vos identifiants Gmail dans ce fichier :</p>";
    echo "<ol>";
    echo "<li>Remplacez <code>votreemail@gmail.com</code> par votre vrai email Gmail</li>";
    echo "<li>Remplacez <code>votre_mot_de_passe_app</code> par votre mot de passe d'application Gmail</li>";
    echo "<li>Sauvegardez le fichier</li>";
    echo "<li>Testez le système de mot de passe oublié</li>";
    echo "</ol>";
    echo "</div>";
} else {
    echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; padding: 15px; margin: 20px; border-radius: 5px;'>";
    echo "<h3>✅ Configuration Gmail terminée</h3>";
    echo "<p>Vos identifiants Gmail sont configurés. Vous pouvez maintenant tester l'envoi d'emails.</p>";
    echo "</div>";
}

// ====================================
// INCLUSION DANS FORGOT-PASSWORD.PHP
// ====================================

/*
Pour utiliser cette configuration dans forgot-password.php :

1. Remplacez les lignes dans forgot-password.php :
   $smtpUsername = "votreemail@gmail.com";
   $smtpPassword = "votre_mot_de_passe_app";

2. Par :
   require_once __DIR__ . "/gmail_config.php";
   $smtpUsername = $GMAIL_USERNAME;
   $smtpPassword = $GMAIL_PASSWORD;

3. Ou modifiez directement les valeurs dans forgot-password.php
*/
?>
