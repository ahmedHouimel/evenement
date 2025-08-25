# Gestion des Utilisateurs - Système Cinema

## 🎯 Fonctionnalités Ajoutées

Ce système de gestion des utilisateurs permet aux administrateurs de :

- **Voir** tous les utilisateurs du système
- **Modifier** le rôle des utilisateurs (participant, modérateur, administrateur)
- **Bannir** des utilisateurs avec raison et date
- **Débannir** des utilisateurs bannis
- **Supprimer** des utilisateurs du système
- Interface moderne avec des pop-ups modaux dans le même thème

## 🚀 Installation et Configuration

### 1. Base de Données

Exécutez le fichier SQL pour créer/structurer la table `users` :

```sql
-- Exécutez ce fichier dans votre base de données MySQL 'projet'
source database_structure.sql
```

### 2. Structure de la Table

La table `users` doit contenir ces colonnes :

```sql
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- nom (VARCHAR 100)
- prenom (VARCHAR 100)
- email (VARCHAR 255, UNIQUE)
- number (VARCHAR 20, UNIQUE)
- password (VARCHAR 255)
- role (ENUM: 'participant', 'moderator', 'admin')
- picture (VARCHAR 255, NULL)
- face_descriptor (LONGTEXT, NULL)
- banni (TINYINT 1, DEFAULT 0)
- raison_ban (TEXT, NULL)
- date_ban (TIMESTAMP, NULL)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

## 🎨 Interface Utilisateur

### Page Principale
- **URL** : `views/back/pages/user.php`
- **Fonctionnalités** :
  - Liste de tous les utilisateurs
  - Images de profil automatiques
  - Badges colorés pour les rôles
  - Badge de statut banni (🚫 Banni)
  - Boutons d'action (Modifier/Bannir/Débannir/Supprimer)

### Modaux

#### 1. Modal de Modification
- **Déclencheur** : Bouton "Modifier"
- **Fonctionnalités** :
  - Affichage des informations actuelles
  - Sélection du nouveau rôle
  - Validation et sauvegarde

#### 2. Modal de Bannissement
- **Déclencheur** : Bouton "Bannir"
- **Fonctionnalités** :
  - Confirmation avec nom de l'utilisateur
  - Saisie de la raison du bannissement (minimum 5 caractères)
  - Validation et sauvegarde

#### 3. Modal de Débannissement
- **Déclencheur** : Bouton "Débannir"
- **Fonctionnalités** :
  - Confirmation avec nom de l'utilisateur
  - Avertissement sur la réactivation
  - Confirmation de l'action

#### 4. Modal de Consultation de la Raison
- **Déclencheur** : Bouton "Voir la raison"
- **Fonctionnalités** :
  - Affichage du nom de l'utilisateur banni
  - Affichage de la date du bannissement
  - Affichage de la raison du bannissement (lecture seule)
  - Interface d'information sans possibilité de modification

#### 5. Modal de Confirmation de Suppression
- **Déclencheur** : Bouton "Supprimer"
- **Fonctionnalités** :
  - Confirmation avec nom de l'utilisateur
  - Avertissement sur l'irréversibilité
  - Bouton de suppression sécurisé

#### 5. Modaux de Succès
- **Affichage** : Après chaque action réussie
- **Fonctionnalités** :
  - Message de confirmation
  - Rechargement automatique de la page
  - Design cohérent avec le thème

## 🔧 API Endpoints

### 1. Modification d'Utilisateur
- **URL** : `views/back/pages/update_user.php`
- **Méthode** : POST
- **Données** : JSON
```json
{
  "user_id": 123,
  "role": "moderator"
}
```

### 2. Bannissement d'Utilisateur
- **URL** : `views/back/pages/ban_user.php`
- **Méthode** : POST
- **Données** : JSON
```json
{
  "user_id": 123,
  "raison": "Comportement inapproprié - Spam répété"
}
```

### 3. Débannissement d'Utilisateur
- **URL** : `views/back/pages/unban_user.php`
- **Méthode** : POST
- **Données** : JSON
```json
{
  "user_id": 123
}
```

### 4. Suppression d'Utilisateur
- **URL** : `views/back/pages/delete_user.php`
- **Méthode** : POST
- **Données** : JSON
```json
{
  "user_id": 123
}
```

### 5. Consultation des Détails de Bannissement
- **URL** : `views/back/pages/get_ban_reason.php`
- **Méthode** : POST
- **Données** : JSON
```json
{
  "user_id": 123
}
```
- **Réponse** : JSON avec raison et date du bannissement

## 🎭 Rôles et Statuts

### Rôles Disponibles
| Rôle | Description | Couleur Badge |
|------|-------------|---------------|
| `participant` | Utilisateur standard | Vert |
| `moderator` | Modérateur | Orange |
| `admin` | Administrateur | Rouge |

### Statuts de Bannissement
| Statut | Description | Badge | Actions Disponibles |
|--------|-------------|-------|-------------------|
| `Non banni` | Utilisateur actif | Aucun | Modifier, Bannir, Supprimer |
| `Banni` | Utilisateur suspendu | 🚫 Banni | Modifier, Débannir, Supprimer |

## 🧪 Tests

### Fichiers de Test
- **`test_user_management.php`** : Tests des fonctionnalités de base
- **`test_ban_functionality.php`** : Tests spécifiques au bannissement

### Test Manuel
1. Accédez à `views/back/pages/user.php`
2. Cliquez sur "Modifier" pour changer le rôle d'un utilisateur
3. Cliquez sur "Bannir" pour bannir un utilisateur avec une raison
4. Cliquez sur "Débannir" pour réactiver un utilisateur banni
5. Cliquez sur "Supprimer" pour tester la confirmation
6. Vérifiez les modaux de succès et l'affichage des statuts

## 🛡️ Sécurité

### Validation des Données
- Vérification des rôles autorisés
- Validation des IDs utilisateur
- Validation de la raison de bannissement (minimum 5 caractères)
- Protection contre les injections SQL

### Gestion des Erreurs
- Messages d'erreur appropriés
- Codes de statut HTTP corrects
- Logs des erreurs serveur
- Vérification des statuts avant actions

## 📁 Fichiers Modifiés/Créés

```
✅ views/back/pages/user.php          - Interface avec bannissement et consultation
✅ views/back/pages/update_user.php   - API de modification
✅ views/back/pages/ban_user.php      - API de bannissement
✅ views/back/pages/unban_user.php    - API de débannissement
✅ views/back/pages/get_ban_reason.php - API de consultation des détails
✅ views/back/pages/delete_user.php   - API de suppression
✅ controllers/UserController.php      - Méthodes de gestion des utilisateurs
✅ models/User.php                    - Modèle avec bannissement
✅ database_structure.sql             - Structure de base de données
✅ test_user_management.php           - Tests de base
✅ test_ban_functionality.php         - Tests de bannissement
✅ README_USER_MANAGEMENT.md          - Documentation complète
```

## 🔄 Workflow Utilisateur

1. **Accès** : Navigation vers la page utilisateurs
2. **Visualisation** : Liste des utilisateurs avec statuts et informations
3. **Modification** : 
   - Clic sur "Modifier"
   - Sélection du nouveau rôle
   - Sauvegarde
   - Confirmation de succès
4. **Bannissement** :
   - Clic sur "Bannir"
   - Saisie de la raison
   - Confirmation de l'action
   - Bannissement avec date
   - Confirmation de succès
5. **Débannissement** :
   - Clic sur "Débannir"
   - Confirmation de l'action
   - Réactivation de l'utilisateur
   - Confirmation de succès
6. **Consultation des détails** :
   - Clic sur "Voir la raison"
   - Affichage des informations de bannissement
   - Lecture de la raison et de la date
   - Fermeture du modal d'information
7. **Suppression** :
   - Clic sur "Supprimer"
   - Confirmation de l'action
   - Suppression définitive
   - Confirmation de succès

## 🎨 Thème et Design

- **Framework** : Bootstrap 5
- **Composants** : Modaux, badges, boutons, formulaires
- **Couleurs** : Cohérentes avec Argon Dashboard
- **Icônes** : Font Awesome
- **Responsive** : Compatible mobile et desktop
- **Badges** : Statuts visuels clairs (rôles et bannissement)

## 🚨 Dépannage

### Problèmes Courants

1. **Erreur de connexion à la base de données**
   - Vérifiez `config.php`
   - Testez avec `test_db.php`

2. **Modaux ne s'affichent pas**
   - Vérifiez Bootstrap JS
   - Console JavaScript pour erreurs

3. **Erreurs de permissions**
   - Vérifiez les droits de la base de données
   - Testez avec `test_user_management.php`

4. **Problèmes de bannissement**
   - Vérifiez la structure de la table
   - Testez avec `test_ban_functionality.php`

### Logs
- Vérifiez la console du navigateur
- Consultez les logs PHP/MySQL
- Utilisez les fichiers de test appropriés

## 📞 Support

Pour toute question ou problème :
1. Vérifiez ce README
2. Exécutez les fichiers de test appropriés
3. Consultez la console du navigateur
4. Vérifiez les logs serveur
5. Testez les fonctionnalités une par une

---

**Développé avec ❤️ pour le système Cinema**
