<?php
require_once __DIR__ . '/../../../config.php'; // connexion PDO

// Get the PDO connection from config
$pdo = config::getConnexion();

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    try {
        $stmt = $pdo->prepare("DELETE FROM events WHERE id = :id");
        $stmt->execute([':id' => $id]);

        if ($stmt->rowCount() > 0) {
            // Redirect back to events page with success message
            header("Location: event.php?success=1");
            exit();
        } else {
            // Redirect back with error message
            header("Location: event.php?error=no_event");
            exit();
        }
    } catch (PDOException $e) {
        // Redirect back with error message
        header("Location: event.php?error=delete_failed");
        exit();
    }
} else {
    // Redirect back with error message
    header("Location: event.php?error=missing_id");
    exit();
}
