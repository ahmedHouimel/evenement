<?php
// Debug de la reconnaissance faciale
echo "<h2>🔍 Debug de la reconnaissance faciale</h2>";

// Simuler l'exécution du script Python
$pythonScript = __DIR__ . "/face_login.py";

if (file_exists($pythonScript)) {
    echo "<p><strong>Script Python trouvé:</strong> ✅</p>";
    
    // Exécuter le script Python
    echo "<h3>Exécution du script Python:</h3>";
    $output = shell_exec("python \"$pythonScript\" 2>&1");
    
    echo "<pre style='background: #f5f5f5; padding: 10px; border: 1px solid #ccc;'>";
    echo htmlspecialchars($output);
    echo "</pre>";
    
    // Analyser l'output
    echo "<h3>Analyse de l'output:</h3>";
    
    if (strpos($output, "✅ Visage reconnu :") !== false) {
        echo "<p style='color: green; font-weight: bold;'>✅ VISAGE RECONNU - Redirection autorisée</p>";
        
        // Extraire le numéro de téléphone
        preg_match('/✅ Visage reconnu : (.+)/', $output, $matches);
        $phoneNumber = str_replace('.png', '', $matches[1]);
        echo "<p>Numéro de téléphone: <strong>" . htmlspecialchars($phoneNumber) . "</strong></p>";
        
    } elseif (strpos($output, "❌ Aucun visage reconnu") !== false) {
        echo "<p style='color: red; font-weight: bold;'>❌ AUCUN VISAGE RECONNU - PAS de redirection</p>";
        echo "<p>Message: Ton visage n'est pas trouvé dans notre base de données</p>";
        
    } elseif (strpos($output, "⏰ Temps écoulé") !== false) {
        echo "<p style='color: red; font-weight: bold;'>⏰ TEMPS ÉCOULÉ - PAS de redirection</p>";
        echo "<p>Message: Ton visage n'est pas trouvé dans notre base de données</p>";
        
    } else {
        echo "<p style='color: orange; font-weight: bold;'>⚠️ AUTRE CAS - PAS de redirection</p>";
        echo "<p>Message: Erreur lors de la reconnaissance faciale</p>";
    }
    
    // Vérifier la logique PHP
    echo "<h3>Test de la logique PHP:</h3>";
    
    if (strpos($output, "✅ Visage reconnu :") !== false) {
        echo "<p style='color: green;'>✅ PHP détecte: Visage reconnu</p>";
        echo "<p>Action: Redirection vers /cinema/views/front/index.php</p>";
    } elseif (strpos($output, "❌ Aucun visage reconnu") !== false || strpos($output, "⏰ Temps écoulé") !== false) {
        echo "<p style='color: red;'>❌ PHP détecte: Aucun visage reconnu</p>";
        echo "<p>Action: Message d'erreur + PAS de redirection</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ PHP détecte: Autre cas</p>";
        echo "<p>Action: Message d'erreur + PAS de redirection</p>";
    }
    
} else {
    echo "<p style='color: red;'><strong>Script Python non trouvé:</strong> ❌</p>";
}

// Test des messages JavaScript
echo "<h3>Test des messages JavaScript:</h3>";
echo "<p>Le JavaScript doit détecter:</p>";
echo "<ul>";
echo "<li><strong>Si 'Bonjour' trouvé:</strong> Redirection ✅</li>";
echo "<li><strong>Si 'Ton visage n\'est pas trouvé' trouvé:</strong> PAS de redirection ❌</li>";
echo "<li><strong>Si 'Aucun visage reconnu' trouvé:</strong> PAS de redirection ❌</li>";
echo "<li><strong>Si 'Temps écoulé' trouvé:</strong> PAS de redirection ❌</li>";
echo "<li><strong>Si '❌ Aucun visage reconnu' trouvé:</strong> PAS de redirection ❌</li>";
echo "</ul>";

echo "<h3>Résumé:</h3>";
echo "<p><strong>Redirection UNIQUEMENT si:</strong></p>";
echo "<ul>";
echo "<li>✅ Visage reconnu : [numéro].png</li>";
echo "</ul>";

echo "<p><strong>PAS de redirection si:</strong></p>";
echo "<ul>";
echo "<li>❌ Aucun visage reconnu</li>";
echo "<li>⏰ Temps écoulé, aucun visage reconnu</li>";
echo "<li>Toute autre erreur</li>";
echo "</ul>";
?>
