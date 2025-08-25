<?php
// Inclure la configuration et le contrôleur
require_once __DIR__ . "/../../../config.php";
require_once __DIR__ . "/../../../controllers/UserController.php";

// Vérifier que la requête est en POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

// Récupérer les données JSON
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['user_id']) || !isset($input['raison'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Données manquantes']);
    exit;
}

$userId = intval($input['user_id']);
$raison = trim($input['raison']);

// Validation basique
if ($userId <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID utilisateur invalide']);
    exit;
}

if (empty($raison) || strlen($raison) < 5) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'La raison du bannissement doit contenir au moins 5 caractères']);
    exit;
}

try {
    // Créer une instance du contrôleur
    $userController = new UserController(config::getConnexion());
    
    // Vérifier si l'utilisateur n'est pas déjà banni
    if ($userController->isUserBanned($userId)) {
        echo json_encode(['success' => false, 'message' => 'Cet utilisateur est déjà banni']);
        exit;
    }
    
    // Bannir l'utilisateur
    $result = $userController->banUser($userId, $raison);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Utilisateur banni avec succès']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors du bannissement de l\'utilisateur']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur serveur: ' . $e->getMessage()]);
}
?>
