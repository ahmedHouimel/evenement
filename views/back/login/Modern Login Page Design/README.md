# Système de Connexion avec Reconnaissance Faciale

Ce système permet aux utilisateurs de se connecter en utilisant la reconnaissance faciale en plus de la méthode traditionnelle email/mot de passe.

## Fonctionnalités

### 🔐 Inscription
- Formulaire d'inscription classique (nom, téléphone, email, mot de passe)
- **Caméra optionnelle** : L'utilisateur peut choisir d'activer la caméra pour capturer sa photo
- La photo est sauvegardée avec le numéro de téléphone comme nom de fichier
- Bouton pour activer/désactiver la caméra à la demande

### 🎭 Connexion
- **Connexion classique** : Email + mot de passe
- **Connexion Face ID** : Bouton dédié qui ouvre la caméra pour la reconnaissance faciale
- Exécution automatique du script Python `face_login.py`
- Affichage du message "Bonjour [Nom] !" en cas de succès

## Structure des Fichiers

```
Modern Login Page Design/
├── index.php              # Interface principale avec formulaires
├── face_login.py          # Script Python de reconnaissance faciale
├── test_face_recognition.php  # Fichier de test pour vérifier l'installation
├── uploads/               # Dossier des photos des utilisateurs
├── style.css              # Styles CSS
└── README.md              # Ce fichier
```

## Prérequis

### 🐍 Python
- Python 3.6+ installé et accessible via `python` ou `python3`
- Modules Python requis :
  ```bash
  pip install face_recognition opencv-python
  ```

### 🌐 Serveur Web
- Serveur web avec support PHP (XAMPP, WAMP, etc.)
- Permissions d'exécution pour les scripts Python
- Accès à la caméra via HTTPS (ou localhost)

## Installation

1. **Vérifier Python** :
   ```bash
   python --version
   ```

2. **Installer les modules** :
   ```bash
   pip install face_recognition opencv-python
   ```

3. **Tester l'installation** :
   - Ouvrir `test_face_recognition.php` dans le navigateur
   - Vérifier que tous les modules sont disponibles

4. **Créer le dossier uploads** :
   ```bash
   mkdir uploads
   chmod 755 uploads  # Sur Linux/Mac
   ```

## Utilisation

### Pour l'Utilisateur

#### 📝 Inscription
1. Remplir le formulaire d'inscription
2. Cliquer sur "📷 Activer la caméra (optionnel)"
3. Prendre une photo avec "📸 Prendre une photo"
4. Valider avec "✅ Garder cette photo"
5. Fermer la caméra avec "❌ Fermer la caméra"
6. Soumettre le formulaire

#### 🔑 Connexion
1. **Méthode classique** : Email + mot de passe
2. **Méthode Face ID** :
   - Cliquer sur "🎭 Se connecter avec Face ID"
   - La caméra s'ouvre
   - Cliquer sur "🔍 Démarrer la reconnaissance"
   - Le système exécute la reconnaissance
   - Affichage du message de bienvenue

### Pour le Développeur

#### 🔧 Personnalisation
- **Seuil de reconnaissance** : Modifier la valeur `0.6` dans `face_login.py`
- **Temps de reconnaissance** : Modifier la limite de 10 secondes
- **Modèle de détection** : Changer `"hog"` par `"cnn"` pour plus de précision

#### 🐛 Dépannage
- Vérifier les permissions des dossiers
- Tester avec `test_face_recognition.php`
- Vérifier les logs d'erreur PHP et Python
- S'assurer que la caméra est accessible

## Sécurité

- Les photos sont sauvegardées localement
- Hashage des mots de passe avec `password_hash()`
- Validation des entrées utilisateur
- Gestion des erreurs et exceptions

## Limitations

- Nécessite une bonne luminosité pour la reconnaissance
- Performance dépendante de la qualité de la caméra
- Temps de reconnaissance limité à 10 secondes
- Fonctionne uniquement avec des visages frontaux

## Support

En cas de problème :
1. Vérifier le fichier de test
2. Contrôler les permissions
3. Vérifier l'installation Python
4. Consulter les logs d'erreur
