<?php
require_once __DIR__ . '/../../../config.php';

// Connexion
$pdo = config::getConnexion();

// Récupération de l'événement par ID
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute([$id]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$event) {
        die("Événement introuvable");
    }
}

// Update Event
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE events 
            SET name=?, category=?, description=?, price=?, duration=?, place_name=?, date=?, capacity=? 
            WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['name'],
        $_POST['category'],
        $_POST['description'],
        $_POST['price'],
        $_POST['duration'],
        $_POST['place_name'],
        $_POST['date'],
        $_POST['capacity'],
        $id
    ]);

    header("Location: eventsList.php?msg=updated");
    exit;
}
?>

<!-- Formulaire d'édition -->
<form method="post">
  <label>Nom :</label>
  <input type="text" name="name" value="<?= htmlspecialchars($event['name']) ?>" required><br>

  <label>Catégorie :</label>
  <input type="text" name="category" value="<?= htmlspecialchars($event['category']) ?>" required><br>

  <label>Description :</label>
  <textarea name="description"><?= htmlspecialchars($event['description']) ?></textarea><br>

  <label>Prix :</label>
  <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($event['price']) ?>"><br>

  <label>Durée (heures) :</label>
  <input type="text" name="duration" value="<?= htmlspecialchars($event['duration']) ?>"><br>

  <label>Lieu :</label>
  <input type="text" name="place_name" value="<?= htmlspecialchars($event['place_name']) ?>"><br>

  <label>Date :</label>
  <input type="datetime-local" name="date" value="<?= date('Y-m-d\TH:i', strtotime($event['date'])) ?>"><br>

  <label>Capacité :</label>
  <input type="number" name="capacity" value="<?= htmlspecialchars($event['capacity']) ?>"><br>

  <button type="submit">Enregistrer</button>
</form>
