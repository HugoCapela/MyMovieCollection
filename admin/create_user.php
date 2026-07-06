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

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'];

/*
|--------------------------------------------------------------------------
| Validar os campos
|--------------------------------------------------------------------------
*/
if (empty($username)) {
    echo json_encode([
        'success' => false,
        'message' => 'Username é obrigatório.'
    ]);
    exit;
}
if (empty($password)) {
    echo json_encode([
        'success' => false,
        'message' => 'Password é obrigatório.'
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Verificar se o utilizador já existe
|--------------------------------------------------------------------------
*/
$checkQuery = "SELECT id_user FROM users WHERE username = :username";
$checkStmt = $conn->prepare($checkQuery);
$checkStmt->execute([
    'username' => $username
]);

if ($checkStmt->fetch()) {
    echo json_encode([
        'success' => false,
        'message' => 'Utilizador já existe.'
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Criar Utilizador
|--------------------------------------------------------------------------
*/
$passwordHash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$conn->beginTransaction();
try {
    $insertQuery = "INSERT INTO users (username, password_hash) VALUES (:username, :password_hash)";
    
    $insertStmt = $conn->prepare($insertQuery);
    $insertStmt->execute([
        'username' => $username,
        'password_hash' => $passwordHash
    ]);

    $conn->commit();

    echo json_encode([
        'success' => true
    ]);  
} catch (PDOException $exc) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => '! ERRO DB !'
    ]);
}
?>