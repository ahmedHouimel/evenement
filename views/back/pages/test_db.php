<?php
// Test simple de la base de données
echo "<h2>Test de la base de données</h2>";

try {
    // Inclure la configuration
    require_once __DIR__ . "/../../../config.php";
    
    echo "<p>✅ Configuration chargée</p>";
    
    // Tester la connexion
    $pdo = config::getConnexion();
    echo "<p>✅ Connexion à la base de données réussie</p>";
    
    // Tester la requête simple
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p>✅ Nombre total d'utilisateurs: " . $result['total'] . "</p>";
    
    // Tester la requête complète
    $stmt = $pdo->query("SELECT id, nom, prenom, email, number, role, created_at, picture FROM users LIMIT 3");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<p>✅ Requête exécutée, " . count($users) . " utilisateur(s) récupéré(s)</p>";
    
    if (count($users) > 0) {
        echo "<h3>Premier utilisateur:</h3>";
        echo "<pre>" . print_r($users[0], true) . "</pre>";
        
        echo "<h3>Structure de la table:</h3>";
        $stmt = $pdo->query("DESCRIBE users");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "<table border='1'>";
        echo "<tr><th>Colonne</th><th>Type</th><th>Null</th><th>Clé</th><th>Défaut</th></tr>";
        foreach ($columns as $col) {
            echo "<tr>";
            echo "<td>" . $col['Field'] . "</td>";
            echo "<td>" . $col['Type'] . "</td>";
            echo "<td>" . $col['Null'] . "</td>";
            echo "<td>" . $col['Key'] . "</td>";
            echo "<td>" . $col['Default'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erreur: " . $e->getMessage() . "</p>";
    echo "<p>Fichier: " . $e->getFile() . "</p>";
    echo "<p>Ligne: " . $e->getLine() . "</p>";
}
?>
