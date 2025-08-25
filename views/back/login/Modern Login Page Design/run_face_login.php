<?php
// Chemin vers ton script Python
$pythonScript = '"C:\\xampp\\htdocs\\cinema\\views\\back\\login\\Modern Login Page Design\\face_login.py"';

// Exécuter le script et récupérer la sortie dans $output
exec("python $pythonScript 2>&1", $output, $return_var);

// Affichage du résultat sur la page
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat Face Login</title>
</head>
<body>
    <h1>Résultat du script Python :</h1>
    <pre>
<?php 
foreach ($output as $line) {
    echo htmlspecialchars($line) . "\n";
}
?>
    </pre>

    <p>Code de sortie : <?php echo $return_var; ?></p>
</body>
</html>
