<?php

include_once(__DIR__ . '/db/config.php');
include_once(__DIR__ . '/db/auth.php');
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Método não permitido.'
    ]);
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Dados inválidos.'
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Remover filme da coleção do utilizador
|--------------------------------------------------------------------------
*/
try {
    $deleteQuery = "DELETE FROM users_movies WHERE id_users_movies = :id";
    $deleteStmt = $conn->prepare($deleteQuery);
    $deleteStmt->execute([
        'id' => $id
    ]);

    echo json_encode([
        'success' => true
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => '! ERRO DB !'
    ]);
}
?>