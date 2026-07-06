<?php

requireLogin();
$userId = getUserId();

$collectionQuery = "SELECT m.title, col.id_users_movies AS id FROM movies m
                    INNER JOIN users_movies col ON m.id_movie = col.id_movie
                    INNER JOIN users u ON col.id_user = u.id_user
                    WHERE u.id_user = :id_user
                    ORDER BY m.title ASC";

$collectionStmt = $conn->prepare($collectionQuery);
$collectionStmt->execute([
    'id_user' => $userId
]);

$collection = $collectionStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container py-5">

    <div class="card">

        <div class="card-header">
            <h3 class="mb-0 text-center">
                <i class="bi bi-person-fill"></i>
                Minha Coleção
            </h3>
        </div>

        <div class="card-body">
            <?php
                $caption = "A minha coleção";
                $items = $collection;

                include("table_collection.php");
            ?>
        </div>

    </div>

</div>