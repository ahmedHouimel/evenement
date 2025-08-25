<?php
// download-models-corrected.php
$models = [
    'tiny_face_detector_model-weights_manifest.json',
    'tiny_face_detector_model-shard1',
    'face_landmark_68_model-weights_manifest.json',
    'face_landmark_68_model-shard1',
    'face_recognition_model-weights_manifest.json',
    'face_recognition_model-shard1',
    'face_recognition_model-shard2',
    'face_expression_model-weights_manifest.json',
    'face_expression_model-shard1',
    'mtcnn_model-weights_manifest.json',
    'mtcnn_model-shard1',
    'ssd_mobilenetv1_model-weights_manifest.json',
    'ssd_mobilenetv1_model-shard1',
    'ssd_mobilenetv1_model-shard2'
];

$baseUrl = 'https://github.com/justadudewhohacks/face-api.js/raw/master/weights/';
$modelDir = __DIR__ . '/models/';

// Créer le dossier s'il n'existe pas
if (!file_exists($modelDir)) {
    mkdir($modelDir, 0777, true);
    echo "Création du dossier models...\n";
}

foreach ($models as $model) {
    $fileUrl = $baseUrl . $model;
    $savePath = $modelDir . $model;
    
    // Vérifier si le fichier existe déjà
    if (file_exists($savePath)) {
        echo "Le fichier $model existe déjà.\n";
        continue;
    }
    
    echo "Téléchargement de $model... ";
    
    $fileContent = @file_get_contents($fileUrl);
    if ($fileContent !== false) {
        file_put_contents($savePath, $fileContent);
        echo "OK\n";
    } else {
        echo "ÉCHEC\n";
    }
}

echo "Téléchargement terminé.\n";
?>