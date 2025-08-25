<?php
class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($nom, $number, $email, $password, $face_descriptor = null) {
        // Vérifier si l'email existe déjà
        $sql = "SELECT COUNT(*) FROM users WHERE email = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            throw new Exception("Cet email existe déjà.");
        }

        // Vérifier si le number existe déjà
        $sql = "SELECT COUNT(*) FROM users WHERE number = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$number]);
        if ($stmt->fetchColumn() > 0) {
            throw new Exception("Ce numéro existe déjà.");
        }

        // Hasher le mot de passe
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Handle face descriptor (store as JSON)
        $faceDescriptorJson = null;
        if ($face_descriptor) {
            $faceDescriptorJson = json_encode($face_descriptor);
        }

        $sql = "INSERT INTO users (nom, number, email, password, face_descriptor) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$nom, $number, $email, $hashedPassword, $faceDescriptorJson]);
    }

    public function findByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function findByFaceDescriptor($descriptor) {
        // This is a simplified example - in a real implementation, you would need
        // to compare the descriptor with stored ones using face recognition algorithms
        $sql = "SELECT * FROM users WHERE face_descriptor IS NOT NULL";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // In a real implementation, you would compare the face descriptors here
        // For this example, we'll just return the first user
        if (count($users) > 0) {
            return $users[0];
        }
        
        return null;
    }

    public function findByNumber($number) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE number = :number LIMIT 1");
        $stmt->execute(['number' => $number]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updatePassword($email, $newPassword) {
        $sql = "UPDATE users SET password = ? WHERE email = ?";
        $stmt = $this->pdo->prepare($sql);
        $result = $stmt->execute([$newPassword, $email]);
        
        if ($result && $stmt->rowCount() > 0) {
            return true;
        }
        return false;
    }

    public function getAllUsers() {
        $sql = "SELECT id, nom, prenom, email, number, role, created_at, picture, banni, raison_ban, date_ban FROM users ORDER BY created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteUser($userId) {
        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $result = $stmt->execute([$userId]);
        
        if ($result && $stmt->rowCount() > 0) {
            return true;
        }
        return false;
    }

    public function getAll() {
    $stmt = $this->pdo->prepare("SELECT * FROM users");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    public function updateRole($userId, $newRole) {
        $sql = "UPDATE users SET role = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $result = $stmt->execute([$newRole, $userId]);
        
        if ($result && $stmt->rowCount() > 0) {
            return true;
        }
        return false;
    }

    public function banUser($userId, $raison) {
        $sql = "UPDATE users SET banni = 1, raison_ban = ?, date_ban = CURRENT_TIMESTAMP WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $result = $stmt->execute([$raison, $userId]);
        
        if ($result && $stmt->rowCount() > 0) {
            return true;
        }
        return false;
    }

    public function unbanUser($userId) {
        $sql = "UPDATE users SET banni = 0, raison_ban = NULL, date_ban = NULL WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $result = $stmt->execute([$userId]);
        
        if ($result && $stmt->rowCount() > 0) {
            return true;
        }
        return false;
    }

    public function isUserBanned($userId) {
        $sql = "SELECT banni FROM users WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result && $result['banni'] == 1;
    }
}