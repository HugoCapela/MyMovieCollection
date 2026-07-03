<?php 
    
    requireAdmin();
    require("db/db_functions.php");
    $errorOnCreateTable = null;
    $errorOnInsertData = null;
    $errorOnDeleteData = null;
    $errorOnDeleteTable = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        $action = $_POST['action'] ?? '';

        switch ($action) {
            case 'create_table':
                $errorOnCreateTable = createTable($conn);
                break;
            case 'insert_data':
                $errorOnInsertData = insertData($conn);
                break;
            case 'delete_data':
                $errorOnDeleteData = deleteData($conn);
                break;
            case 'delete_table':
                $errorOnDeleteTable = deleteTable($conn);
                break;
            default:
                $error = "Acção inválida";
        }
    }
?>

<div class="container py-5">

    <div class="card">

        <div class="card-header">

            <h3 class="mb-0 text-center">
                <i class="bi bi-gear-fill"></i>
                Gestão DB
                <i class="bi bi-database-fill"></i>
            </h3>

        </div>

        <div class="card-body">

            <form method="POST">

                <input type="hidden" name="p" value="management_movies">

                <div class="card mb-4">
                    <div class="card-header text-center">
                        <h5>Tabela <i>movies</i> <i class="bi bi-film"></i></h5>
                    </div>

                    <div class="card-body text-center">

                        <div class="row">

                            <div class="col-md-3">
                                <div>
                                    <button class="btn btn-primary btn-md mb-2" name="action" value="create_table">
                                        Criar tabela
                                    </button>
                                </div>

                                <?php if ($errorOnCreateTable): ?>

                                    <div class="alert alert-danger">
                                        <?php echo $errorOnCreateTable; ?>
                                    </div>

                                <?php endif; ?>
                            </div>

                            <div class="col-md-3">
                                <div>
                                    <button class="btn btn-success btn-md mb-2" name="action" value="insert_data">
                                        Inserir dados
                                    </button>
                                </div>

                                <?php if ($errorOnInsertData): ?>

                                    <div class="alert alert-danger">
                                        <?php echo $errorOnInsertData; ?>
                                    </div>

                                <?php endif; ?>
                            </div>

                            <div class="col-md-3">
                                <div>
                                    <button class="btn btn-danger mb-2" name="action" value="delete_data">
                                        Eliminar dados
                                    </button>
                                </div>

                                <?php if ($errorOnDeleteData): ?>

                                    <div class="alert alert-danger">
                                        <?php echo $errorOnDeleteData; ?>
                                    </div>

                                <?php endif; ?>
                            </div>

                            <div class="col-md-3">
                                <div>
                                    <button class="btn btn-danger mb-2" name="action" value="delete_table">
                                        Eliminar tabela
                                    </button>
                                </div>

                                <?php if ($errorOnDeleteTable): ?>

                                    <div class="alert alert-danger">
                                        <?php echo $errorOnDeleteTable; ?>
                                    </div>

                                <?php endif; ?>
                            </div>

                            <?php if ($error): ?>
                                <div class="alert alert-danger mt-3">
                                    <?php echo $error; ?>
                                </div>
                            <?php endif; ?>

                        </div>

                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header text-center">
                        <h5>Tabela <i>users</i> <i class="bi bi-person-fill"></i></h5>
                    </div>

                    <div class="card-body text-center">

                        <div class="row">

                                <div class="col-md-3">
                                    <a href="index.php?p=admin/list_users" class="btn btn-info btn-md text-white mx-2 mb-2">
                                        <i class="bi bi-person-fill"></i>
                                        Lista Utilizadores
                                    </a>
                                </div>

                                <div class="col-md-3">
                                    <a href="index.php?p=admin/list_admins" class="btn btn-info btn-md text-white mx-2 mb-2">
                                        <i class="bi bi-person-fill-lock"></i>
                                        Lista Admins
                                    </a>
                                </div>

                                <div class="col-md-3">
                                    <button type="button" class="btn btn-primary btn-md mb-2 create-user">
                                        <i class="bi bi-person-fill-add"></i>
                                        Criar Utilizador
                                    </button>
                                </div>

                        </div>

                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header text-center">
                        <h5>Tabela <i>users_movies</i> <i class="bi bi-collection-fill"></i></h5>
                    </div>

                    <div class="card-body text-center">

                        <div class="row">

                            <div class="col-md-3">
                                <button type="button" class="btn btn-primary btn-md mb-2 sql-script"
                                data-script="tabela_users_movies" data-title="Criar Tabela"
                                data-message="Tem a certeza que pretende criar esta tabela?">
                                    <i class="bi bi-database-fill-add"></i>
                                    Criar Tabela
                                </button>
                            </div>

                            <div class="col-md-3">
                                <button type="button" class="btn btn-danger btn-md mb-2 sql-script"
                                data-script="delete_data_users_movies" data-title="Eliminar Dados"
                                data-message="Tem a certeza que pretende eliminar os dados desta tabela?">
                                    <i class="bi bi-database-fill-dash"></i>
                                    Eliminar Dados
                                </button>
                            </div>
                            
                            <div class="col-md-3">
                                <button type="button" class="btn btn-danger btn-md mb-2 sql-script"
                                data-script="drop_users_movies" data-title="Eliminar Tabela"
                                data-message="Tem a certeza que pretende eliminar esta tabela?">
                                    <i class="bi bi-database-fill-x"></i>
                                    Eliminar Tabela
                                </button>
                            </div>

                        </div>

                    </div>
                </div>

            </form>

        </div>

    </div>

</div>