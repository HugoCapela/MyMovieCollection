<?php
    /*
    |--------------------------------------------------------------------------
    | CALCULAR NÚMERO DE FILMES TOTAIS E OS ÍNDICES DAS PÁGINAS
    |--------------------------------------------------------------------------
    */
    $moviesQuery = "SELECT COUNT(*) FROM movies";
    $moviesStmt = $conn->query($moviesQuery);
    $totalMovies = $moviesStmt->fetch(PDO::FETCH_COLUMN);

    $moviesPerPage = 10;
    $totalPages = ceil($totalMovies / $moviesPerPage);
    $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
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
?>

<div class="container py-5">

    <?php include("pagination_nav.php"); ?>

    <div class="row g-4 mb-4">

        <?php foreach ($movies as $movie): ?>

            <div class="col-12 col-lg-6 d-flex">
                <?php include 'movie_card.php'; ?>
            </div>

        <?php endforeach; ?>

    </div>

    <?php include("pagination_nav.php"); ?>

</div>