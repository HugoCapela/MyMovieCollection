<?php
include_once(__DIR__ . '/../db/config.php');
include_once(__DIR__ . '/../db/auth.php');
requireAdmin();

header('Content-Type: application/json');

$script = $_POST['script'] ?? '';

$allowed = [
    'tabela_users_movies',
    'delete_data_users_movies',
    'drop_users_movies'
];

if (!in_array($script, $allowed, true)) {
    http_response_code(400);
    echo json_encode([
        'success' => false
    ]);
    exit;
}

$file = __DIR__ . "/../db/{$script}.sql";
if (!file_exists($file)) {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => 'Ficheiro SQL não encontrado.'
    ]);
    exit;
}
$sql = file_get_contents($file);

try {
    $conn->exec($sql);

    echo json_encode([
        'success' => true
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => "! ERRO DB !"
    ]);
}