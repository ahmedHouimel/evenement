<?php
require_once __DIR__ . '/../config.php';
$pdo = config::getConnexion();

function ajouterParticipation($utilisateur_id, $evenement_id) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO participation (utilisateur_id, evenement_id) VALUES (?, ?)");
    $stmt->execute([$utilisateur_id, $evenement_id]);
}

function listerParticipations() {
    global $pdo;
    $stmt = $pdo->query("SELECT p.*, u.nom AS participant, e.titre AS evenement
                         FROM participation p
                         JOIN utilisateur u ON p.utilisateur_id = u.id
                         JOIN evenement e ON p.evenement_id = e.id");
    return $stmt->fetchAll();
}

// Supprimer participation
function supprimerParticipation($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM participation WHERE id=?");
    $stmt->execute([$id]);
}
?>
