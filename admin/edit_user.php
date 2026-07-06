<?php

include_once(__DIR__ . '/../db/config.php');
include_once(__DIR__ . '/../db/auth.php');
requireAdmin();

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
$username = trim($_POST['username'] ?? '');

if (!$id || $username === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Dados inválidos.'
    ]);
    exit;
}

$usernameQuery = "SELECT id_user FROM users WHERE username = :username AND id_user <> :id";
$usernameStmt = $conn->prepare($usernameQuery);
$usernameStmt->execute([
    'username' => $username,
    'id' => $id
]);

if ($usernameStmt->fetch()) {
    echo json_encode([
        'success' => false,
        'message' => 'Username já está ocupado.'
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Actualizar username do utilizador
|--------------------------------------------------------------------------
*/
$conn->beginTransaction();
try {
    $updateQuery = "UPDATE users SET username = :username WHERE id_user = :id";
    $updateStmt = $conn->prepare( $updateQuery);
    $updateStmt->execute([
        'username' => $username,
        'id' => $id
    ]);

    $conn->commit();

    echo json_encode([
        'success' => true
    ]);

} catch (PDOException $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => '! ERRO DB !'
    ]);
    exit;
}

?>