<?php

$movies = null;
$error = null;
$empty = null;
$userMovies = [];

if (isLoggedIn()) {
    $userCollectionQuery = "SELECT id_movie FROM users_movies WHERE id_user = :id_user";
    $userCollectionStmt = $conn->prepare($userCollectionQuery);
    $userCollectionStmt->execute([
        'id_user' => getUserId()
    ]);

    $userMovies = array_flip($userCollectionStmt->fetchAll(PDO::FETCH_COLUMN));
}

/*
|--------------------------------------------------------------------------
| Calcular número de filmes totais e os índices das páginas
|--------------------------------------------------------------------------
*/
try {
    $moviesQuery = "SELECT COUNT(*) FROM movies";
    $moviesStmt = $conn->query($moviesQuery);
    $totalMovies = $moviesStmt->fetch(PDO::FETCH_COLUMN);

    $moviesPerPage = 10;
    $totalPages = ceil($totalMovies / $moviesPerPage);
    $currentPage = isset($_GET['page']) ? (int) $_GET['page'] : 1;
    // Verificar se a página passada no URL é válida
    $currentPage = max(1, min($currentPage, $totalPages));

    $maxLinks = 5;
    $start = max(1, $currentPage - floor($maxLinks / 2));
    $end = $start + $maxLinks - 1;

    if ($end > $totalPages) {
        $end = $totalPages;
        $start = max(1, $end - $maxLinks + 1);
    }

    $offset = ($currentPage - 1) * $moviesPerPage;

    if ($totalMovies) {
        $pageMoviesQuery = "SELECT * FROM movies ORDER BY title LIMIT :offset, :moviesPerPage";
        $pageMoviesStmt = $conn->prepare($pageMoviesQuery);
        $pageMoviesStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $pageMoviesStmt->bindValue(':moviesPerPage', $moviesPerPage, PDO::PARAM_INT);
        $pageMoviesStmt->execute();

        $movies = $pageMoviesStmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $totalPages = 1;
    }

    if (!$movies) {
        $empty = "Não foram encontrados filmes na base de dados.";
    }

} catch (PDOException $e) {
    $error = "ERRO : Tabela movies não encontrada.";
}
?>

<div class="container py-5">

    <?php if ($error): ?>
        <div class="alert alert-danger text-center">
            <?= $error; ?>
        </div>
    <?php else: ?>

        <?php include("pagination_nav.php"); ?>

        <?php if (!$movies): ?>

            <div class="card mb-3">
                <div class="card-body p-0">
                    <div class="p-4 text-center">
                        <p class="mb-0"><?= $empty ?></p>
                    </div>
                </div>
            </div>

        <?php else: ?>

            <div class="row g-4 mb-4">
                <?php foreach ($movies as $movie): ?>

                    <?php $isAdded = isset($userMovies[$movie['id_movie']]); ?>

                    <div class="col-12 col-lg-6 d-flex">
                        <?php include 'movie_card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>

        <?php include("pagination_nav.php"); ?>

    <?php endif; ?>
</div>