<?php
session_start();
header('Content-Type: application/json');

// 1. Vérification de la session
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_photo_path'])) {
    echo json_encode(['success' => false, 'message' => 'Session invalide']);
    exit();
}

// 2. Vérification des données reçues
$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['image'])) {
    echo json_encode(['success' => false, 'message' => 'Aucune image reçue']);
    exit();
}

// 3. Configuration des chemins
$base_dir = '/opt/lampp/htdocs/projet-auth-facial/';
$reference_image_path = $base_dir . $_SESSION['user_photo_path'];
$temp_dir = $base_dir . 'temp/';
$python_script = $base_dir . 'facial_recognition.py';
$python_binary = $base_dir . 'venv/bin/python';

// 4. Vérification des fichiers
if (!file_exists($reference_image_path)) {
    echo json_encode(['success' => false, 'message' => 'Image de référence introuvable: ' . $reference_image_path]);
    exit();
}

// 5. Préparation de l'image temporaire
if (!file_exists($temp_dir)) {
    mkdir($temp_dir, 0755, true);
}

$temp_image_path = $temp_dir . uniqid() . '.png';
file_put_contents($temp_image_path, base64_decode($data['image']));

// 6. Exécution du script Python
$command = escapeshellcmd("$python_binary $python_script " . 
           escapeshellarg($reference_image_path) . " " . 
           escapeshellarg($temp_image_path));

exec($command, $output, $return_var);

// 7. Nettoyage
unlink($temp_image_path);

// 8. Analyse du résultat
$json_response = implode("\n", $output);
$result = json_decode($json_response, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    error_log("Erreur JSON: " . json_last_error_msg());
    error_log("Sortie Python: " . $json_response);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur technique (analyse JSON)',
        'debug' => [
            'output' => $output,
            'command' => $command,
            'return_var' => $return_var
        ]
    ]);
    exit();
}

// 9. Réponse finale
if ($result['match'] ?? false) {
    $_SESSION['authenticated'] = true;
    echo json_encode(['success' => true]);
} else {
    echo json_encode([
        'success' => false,
        'message' => $result['error'] ?? 'Visage non reconnu',
        'distance' => $result['distance'] ?? null
    ]);
}
?>