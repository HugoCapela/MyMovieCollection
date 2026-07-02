<?php

requireAdmin();

$usersQuery = "SELECT id_user AS id, username FROM users WHERE role = 'admin' ORDER BY id_user ASC";
$usersStmt = $conn->query($usersQuery);
$users = $usersStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container py-5">

    <div class="card">

        <div class="card-header">
            <h3 class="mb-0 text-center">
                <i class="bi bi-person-fill-lock"></i>
                Lista Administradores
            </h3>
        </div>

        <div class="card-body">
            <?php
                $caption = "Lista de administradores";
                $buttonClassToAdd = "unpromote-admin";
                $buttonNameToAdd = "Despromover";
                $items = $users;

                include("admin/table_users.php");
            ?>
        </div>

    </div>

</div>