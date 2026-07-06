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

if ($id == $_SESSION['id_user']) {
    echo json_encode([
        'success' => false,
        'message' => 'Não é possível despromover a si próprio.'
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Despromover administrador a utilizador: role admin -> role user
|--------------------------------------------------------------------------
*/
$conn->beginTransaction();
try {
    $unpromoteQuery = "UPDATE users SET role = 'user' WHERE id_user = :id AND role <> 'user'";
    $unpromoteQuery = $conn->prepare($unpromoteQuery);
    $unpromoteQuery->execute([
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
}
?>