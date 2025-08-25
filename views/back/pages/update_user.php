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

if (!$input || !isset($input['user_id']) || !isset($input['role'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Données manquantes']);
    exit;
}

$userId = intval($input['user_id']);
$newRole = $input['role'];

// Valider le rôle
$allowedRoles = ['participant', 'moderator', 'admin'];
if (!in_array($newRole, $allowedRoles)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Rôle invalide']);
    exit;
}

try {
    // Créer une instance du contrôleur
    $userController = new UserController(config::getConnexion());
    
    // Mettre à jour le rôle de l'utilisateur
    $result = $userController->updateUserRole($userId, $newRole);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Rôle mis à jour avec succès']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour du rôle']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur serveur: ' . $e->getMessage()]);
}
?>
