<?php

    $error = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $username = trim($_POST['username']);
        $password = $_POST['password'];

        $loginQuery = "
        SELECT *
        FROM users
        WHERE username = :username
        ";

        $loginStmt = $conn->prepare($loginQuery);
        $loginStmt->execute([
            'username' => $username
        ]);

        $user = $loginStmt->fetch(PDO::FETCH_ASSOC);
        

        /*
        |--------------------------------------------------------------------------
        | VERIFY PASSWORD
        |--------------------------------------------------------------------------
        */
        if ($user && password_verify($password, $user['password_hash'])) {

            /*
            |--------------------------------------------------------------------------
            | LOGIN SUCCESS
            |--------------------------------------------------------------------------
            */
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            session_regenerate_id(true);

            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid credentials';
        }
    }
?>

<div class="container py-5" style="max-width: 500px;">

    <div class="card fixture-card">

        <div class="card-body p-4">

            <h2 class="mb-4">
                <i class="bi bi-box-arrow-in-right text-success"></i>
                Entrar
            </h2>

            <?php if ($error): ?>

                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>

                </div>

                <div class="mb-4">

                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>

                </div>
                
                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Entrar
                </button>

            </form>

        </div>

    </div>

</div>