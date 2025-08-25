# 🔧 Configuration SMTP XAMPP pour l'envoi d'emails

## 🎯 **Objectif**
Configurer XAMPP pour envoyer de vrais emails au lieu d'afficher le code à l'écran.

## 📝 **Étape 1 : Modifier php.ini**

1. **Ouvrir** le fichier : `C:\xampp\php\php.ini`
2. **Chercher** et **modifier** ces lignes :
   ```ini
   [mail function]
   SMTP = localhost
   smtp_port = 25
   sendmail_path = "C:\xampp\sendmail\sendmail.exe -t"
   sendmail_from = noreply@cinema.com
   ```

## 📝 **Étape 2 : Configurer sendmail.ini**

1. **Ouvrir** le fichier : `C:\xampp\sendmail\sendmail.ini`
2. **Remplacer** tout le contenu par :
   ```ini
   [sendmail]
   smtp_server=smtp.gmail.com
   smtp_port=587
   error_logfile=error.log
   debug_logfile=debug.log
   auth_username=VOTRE_EMAIL_GMAIL@gmail.com
   auth_password=VOTRE_MOT_DE_PASSE_APP
   force_sender=VOTRE_EMAIL_GMAIL@gmail.com
   hostname=localhost
   ```

## 🔐 **Étape 3 : Obtenir un mot de passe d'application Gmail**

1. **Aller sur** : https://myaccount.google.com/
2. **Cliquer sur** "Sécurité"
3. **Activer** "L'authentification à 2 facteurs" si nécessaire
4. **Cliquer sur** "Mots de passe d'application"
5. **Sélectionner** "Autre (nom personnalisé)" et taper "Cinema"
6. **Cliquer sur** "Générer"
7. **Copier** le mot de passe de 16 caractères

## 📝 **Étape 4 : Remplacer dans sendmail.ini**

Dans `sendmail.ini`, remplacer :
- `VOTRE_EMAIL_GMAIL@gmail.com` par votre vrai email Gmail
- `VOTRE_MOT_DE_PASSE_APP` par le mot de passe d'application généré

## 🔄 **Étape 5 : Redémarrer XAMPP**

1. **Arrêter** Apache dans XAMPP Control Panel
2. **Arrêter** MySQL si nécessaire
3. **Redémarrer** Apache
4. **Redémarrer** MySQL si arrêté

## 🧪 **Étape 6 : Tester**

1. **Aller sur** `test_simple_mail.php`
2. **Remplacer** `test@example.com` par votre email
3. **Exécuter** le fichier
4. **Vérifier** votre boîte de réception

## ⚠️ **Points importants**

- **N'utilisez JAMAIS** votre mot de passe Gmail normal
- **Utilisez TOUJOURS** un mot de passe d'application
- **Gardez** ces informations sécurisées
- **Vérifiez** les spams si l'email n'arrive pas

## 🔍 **Dépannage**

### **Erreur "Authentication failed"**
- Vérifiez le mot de passe d'application
- Assurez-vous que l'authentification à 2 facteurs est activée

### **Erreur "Connection refused"**
- Vérifiez que le pare-feu n'empêche pas la connexion
- Vérifiez que le port 587 n'est pas bloqué

### **Email non reçu**
- Vérifiez les spams
- Vérifiez que l'email de destination est correct
- Vérifiez les logs d'erreur dans `C:\xampp\sendmail\`

## 📁 **Fichiers modifiés**

- `C:\xampp\php\php.ini`
- `C:\xampp\sendmail\sendmail.ini`

## 🎯 **Résultat attendu**

Après configuration, vous devriez recevoir de vrais emails au lieu du message :
```
⚠️ Code généré : 070813 (email non envoyé, problème de configuration SMTP)
```

Vous devriez voir :
```
✅ Code envoyé avec succès à votre email ! Le code expire dans 15 minutes.
```
