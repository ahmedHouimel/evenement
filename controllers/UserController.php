<?php
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $userModel;

    public function __construct($pdo) {
        $this->userModel = new User($pdo);
    }

    public function getUserByNumber($number) {
        return $this->userModel->findByNumber($number);
    }

    public function signup($data) {
        // Validate required fields
        if (empty($data['nom']) || empty($data['number']) || empty($data['email']) || empty($data['password'])) {
            return false;
        }

        // Validate email format
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        // Handle face descriptor if provided
        $face_descriptor = null;
        if (!empty($data['face_descriptor'])) {
            $face_descriptor = json_decode($data['face_descriptor'], true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return false; // Invalid JSON
            }
        }

        // Hash password for security
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

        try {
            return $this->userModel->create(
                $data['nom'],
                $data['number'],
                $data['email'],
                $hashedPassword,
                $face_descriptor
            );
        } catch (Exception $e) {
            // Log error if needed
            return false;
        }
    }

    public function login($data) {
        // Check if logging in with face recognition
        if (!empty($data['face_descriptor'])) {
            $faceDescriptor = json_decode($data['face_descriptor'], true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return false; // Invalid JSON
            }
            $user = $this->userModel->findByFaceDescriptor($faceDescriptor);
            if ($user) {
                $_SESSION['user'] = $user;
                return true;
            }
            return false;
        }

        // Standard email/password login
        if (empty($data['email']) || empty($data['password'])) {
            throw new Exception("Email and password are required.");
        }

        $user = $this->userModel->findByEmail($data['email']);
        if ($user && password_verify($data['password'], $user['password'])) {
            $_SESSION['user'] = $user;
            return true;
        }
        return false;
    }

    public function loginFace($faceData) {
        // Validate and decode base64 image
        $faceData = str_replace('data:image/png;base64,', '', $faceData);
        $faceData = str_replace(' ', '+', $faceData);
        $faceImage = base64_decode($faceData);

        if ($faceImage === false) {
            return false; // Invalid base64 data
        }

        $usersDir = __DIR__ . "/../../views/front/uploads/";
        $found = false;
        $userNumber = null;

        // Ensure directory exists
        if (!is_dir($usersDir)) {
            return false;
        }

        foreach (glob($usersDir . "*.png") as $file) {
            $img = file_get_contents($file);
            // Note: Simple pixel-by-pixel comparison is not reliable for face recognition.
            // Consider using a proper face recognition library like OpenCV or FaceAPI.
            if ($img === $faceImage) {
                $found = true;
                $userNumber = basename($file, ".png");
                break;
            }
        }

        if ($found && $userNumber) {
            $user = $this->getUserByNumber($userNumber);
            if ($user) {
                $_SESSION['user'] = $user;
                return true;
            }
        }
        return false;
    }

    public function getUserByEmail($email) {
        // This method was using undefined $this->db; replaced with userModel
        try {
            return $this->userModel->findByEmail($email);
        } catch (Exception $e) {
            // Log error if needed
            return false;
        }
    }

    public function updatePassword($email, $newPassword) {
        try {
            return $this->userModel->updatePassword($email, $newPassword);
        } catch (Exception $e) {
            // Log error if needed
            return false;
        }
    }

public function getAllUsers() {
    return $this->userModel->getAll();
}

    public function deleteUser($userId) {
        try {
            return $this->userModel->deleteUser($userId);
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateUserRole($userId, $newRole) {
        try {
            return $this->userModel->updateRole($userId, $newRole);
        } catch (Exception $e) {
            return false;
        }
    }

    public function banUser($userId, $raison) {
        try {
            return $this->userModel->banUser($userId, $raison);
        } catch (Exception $e) {
            return false;
        }
    }

    public function unbanUser($userId) {
        try {
            return $this->userModel->unbanUser($userId);
        } catch (Exception $e) {
            return false;
        }
    }

    public function isUserBanned($userId) {
        try {
            return $this->userModel->isUserBanned($userId);
        } catch (Exception $e) {
            return false;
        }
    }
}