<?php

include_once('db/config.php');
include_once('db/auth.php');
requireLogin();
$userId = getUserId();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("location: index.php");
    exit;
}

$movieId = filter_input(INPUT_POST, 'id_movie', FILTER_VALIDATE_INT);

if (!$movieId) {
    header("location: index.php");
    exit;
}

$redirect = $_POST['redirect'] ?? 'movies.php';

/*
|--------------------------------------------------------------------------
| Adicionar filme à coleção do utilizador
|--------------------------------------------------------------------------
*/
$conn->beginTransaction();
try {
    $insertQuery = "INSERT INTO users_movies (id_user, id_movie) VALUES (:id_user, :id_movie)";
    $insertStmt = $conn->prepare($insertQuery);
    $insertStmt->execute([
        'id_user' => $userId,
        'id_movie' => $movieId
    ]);

    $conn->commit();

    header("location: $redirect");
    exit;
} catch (PDOException $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    die($e->getMessage());
}
?>