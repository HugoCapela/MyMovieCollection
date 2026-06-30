<?php
    include_once('db/config.php');
    include_once('db/auth.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyMovieCollection</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootsrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex flex-column min-vh-100 bg-dark">

    <?php include_once('navbar.php'); ?>

    <?php

        if(isAdmin()) {
            $default = 'admin/admin_intro.php';
        } else {
            $default = 'intro.php';
        }

        if (isset($_GET['p']) && trim($_GET['p']) != '') {

            $page = $_GET['p'] . '.php';

            if (!file_exists($page)) {
                $page = '404.php';
            }

            $default = $page;
        }

        include_once($default);

    ?>

    <?php include_once('footer.php'); ?>

    <script src="script.js"></script>
</body>
</html>