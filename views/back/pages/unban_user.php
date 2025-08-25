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

if (!$input || !isset($input['user_id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID utilisateur manquant']);
    exit;
}

$userId = intval($input['user_id']);

// Validation basique
if ($userId <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID utilisateur invalide']);
    exit;
}

try {
    // Créer une instance du contrôleur
    $userController = new UserController(config::getConnexion());
    
    // Vérifier si l'utilisateur est bien banni
    if (!$userController->isUserBanned($userId)) {
        echo json_encode(['success' => false, 'message' => 'Cet utilisateur n\'est pas banni']);
        exit;
    }
    
    // Débannir l'utilisateur
    $result = $userController->unbanUser($userId);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Utilisateur débanni avec succès']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors du débannissement de l\'utilisateur']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur serveur: ' . $e->getMessage()]);
}
?>
