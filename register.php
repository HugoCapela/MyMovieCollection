<?php

    $errors = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $username = trim($_POST['username']);
        $password = $_POST['password'];
        
        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */
        if (empty($username)) {
            $errors[] = 'Username is required';
        }
        if (empty($password)) {
            $errors[] = 'Password is required';
        }

        /*
        |--------------------------------------------------------------------------
        | CHECK EXISTING USER
        |--------------------------------------------------------------------------
        */
        $checkQuery = "
        SELECT id_user
        FROM users
        WHERE username = :username
        ";

        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->execute([
            'username' => $username
        ]);

        if ($checkStmt->fetch()) {
            $errors[] = 'User already exists';
        }

        /*
        |--------------------------------------------------------------------------
        | CREATE USER
        |--------------------------------------------------------------------------
        */
        if (empty($errors)) {

            $passwordHash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $conn->beginTransaction();
            try {
                $insertQuery = "
                INSERT INTO users (
                    username,
                    password_hash
                )
                VALUES (
                    :username,
                    :password_hash
                )
                ";
                
                $insertStmt = $conn->prepare($insertQuery);
                $insertStmt->execute([
                    'username' => $username,
                    'password_hash' => $passwordHash
                ]);

                $conn->commit();

                header('Location: index.php?p=login');
                exit;   
            } catch (Exception $exc) {
                $conn->rollBack();
                die($exc->getMessage());
            }
        }
    }
?>

<div class="container py-5" style="max-width: 500px;">

    <div class="card fixture-card">

        <div class="card-body p-4">

            <h2 class="mb-4">
                <i class="bi bi-person-plus-fill text-success"></i>
                Registar
            </h2>
            

            <?php foreach ($errors as $error): ?>

                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>

            <?php endforeach; ?>

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>

                </div>

                <div class="mb-4">

                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>

                </div>

                <button class="btn btn-primary w-100">
                    <i class="bi bi-check-circle-fill"></i>
                    Criar Conta
                </button>

            </form>

        </div>

    </div>

</div>