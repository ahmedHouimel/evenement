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
    
    // Récupérer les informations de bannissement
    $users = $userController->getAllUsers();
    $banInfo = null;
    
    foreach ($users as $user) {
        if ($user['id'] == $userId) {
            $banInfo = [
                'raison_ban' => $user['raison_ban'] ?? 'Aucune raison spécifiée',
                'date_ban' => isset($user['date_ban']) ? date('d/m/Y à H:i', strtotime($user['date_ban'])) : 'Date non disponible'
            ];
            break;
        }
    }
    
    if ($banInfo) {
        echo json_encode([
            'success' => true, 
            'raison_ban' => $banInfo['raison_ban'],
            'date_ban' => $banInfo['date_ban']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Informations de bannissement non trouvées']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur serveur: ' . $e->getMessage()]);
}
?>
