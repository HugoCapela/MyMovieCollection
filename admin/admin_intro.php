<?php 
    
    requireAdmin();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        require("data/data_functions.php");
        $action = $_POST['action'] ?? '';

        switch ($action) {
            case 'delete':
                delete($conn);
                break;
            case 'create':
                create($conn);
                break;
            case 'insert':
                insert($conn);
                break;
            default:
                die("Invalid action.");
        }
        header("location: index.php");
        exit;
    }

?>

<div class="container py-5">

    <div class="hero-card text-white mb-5 bg-secondary">

        <div class="row align-items-center">

            <div class="col-lg-8">

                <h1 class="display-4 fw-bold mb-3 text-center">
                    My Movie Collection
                </h1>

                <p class="lead mb-4 text-center">
                    Painel de Controlo ADMIN
                </p>

                <div class="d-flex flex-column flex-md-row">

                    <?php if (isLoggedIn()): ?>

                        <form method="post">

                            <input type="hidden" name="p" value="admin_intro">

                            <button class="btn btn-light btn-lg mx-2 mb-3" name="action" value="delete">
                                Eliminar tabela de filmes
                            </button>

                            <button class="btn btn-light btn-lg mx-2 mb-3" name="action" value="create">
                                Criar tabela de filmes
                            </button>

                            <button class="btn btn-light btn-lg mx-2 mb-3" name="action" value="insert">
                                Inserir dados de filmes
                            </button>

                        </form>

                    <?php else: ?>
                        <div class="d-md-none d-flex flex-column flex-md-row">
                            
                            <a href="index.php?p=register" class="btn btn-primary btn-lg mx-2 mb-3">
                                <i class="bi bi-person-fill-add"></i>
                                Registar
                            </a>
                            
                            <a href="index.php?p=login" class="btn btn-success btn-lg mx-2 mb-3">
                                <i class="bi bi-box-arrow-in-right"></i>
                                Entrar
                            </a>
                            
                        </div>

                    <?php endif; ?>

                </div>

            </div>

            <div class="col-lg-4 text-center d-none d-lg-block">
                <i class="bi bi-gear-fill" style="font-size: 10rem;"></i>
            </div>

        </div>

    </div>

</div>