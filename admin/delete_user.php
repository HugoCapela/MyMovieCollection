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

if (!$id) {
    echo json_encode([
        'success' => false,
        'message' => 'Dados inválidos.'
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Não permitir a eliminação do próprio utilizador
|--------------------------------------------------------------------------
*/
if ($id == $_SESSION['id_user']) {
    echo json_encode([
        'success' => false,
        'message' => 'Não é permitido eliminar a si próprio.'
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Verificar se o utilizador a eliminar é admin
|--------------------------------------------------------------------------
*/
$verificarAdminQuery = "SELECT role FROM users WHERE id_user = :id";
$verificarStmt = $conn->prepare($verificarAdminQuery);
$verificarStmt->execute([
    'id' => $id
]);

$user = $verificarStmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    echo json_encode([
        'success' => false,
        'message' => 'Não foi possível encontrar o utilizador.'
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Previnir a eliminação do último admin
|--------------------------------------------------------------------------
*/

if ($user['role'] === 'admin') {

    $adminCountQuery = "SELECT COUNT(*) FROM users WHERE role = 'admin'";
    $adminCountStmt = $conn->query($adminCountQuery);

    $adminCount = (int)$adminCountStmt->fetchColumn();

    if ($adminCount <= 1) {
        echo json_encode([
            'success' => false,
            'message' => 'Não é permitido eliminar o último administrador.'
        ]);
        exit;
    }

}

/*
|--------------------------------------------------------------------------
| Eliminar utilizador
|--------------------------------------------------------------------------
*/
try {
    $deleteQuery = "DELETE FROM users WHERE id_user = :id";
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