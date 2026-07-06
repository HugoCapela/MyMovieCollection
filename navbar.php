<!-- Bootstrap navbar that is collapsable at medium screens with dark theme -->
<nav class="navbar navbar-expand-md navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-film"></i>
            MMC
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="collapsibleNavbar">
            <ul class="navbar-nav gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        <i class="bi bi-house-fill"></i>
                        Início
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="index.php?p=movies">
                        <i class="bi bi-film"></i>
                        Filmes
                    </a>
                </li>

                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?p=admin/management_db">
                                <i class="bi bi-gear-fill"></i>
                                Gestão DB
                            </a>
                        </li>
                    <?php endif; ?>
                
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?p=my_collection">
                            <i class="bi bi-collection-fill"></i>
                            Minha Coleção
                        </a>
                    </li>
                <?php endif; ?>

            </ul>

            <ul class="navbar-nav ms-md-auto gap-2">
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="btn btn-danger" href="logout.php">
                            <i class="bi bi-box-arrow-right"></i>
                            Sair
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-primary" href="index.php?p=register">
                            <i class="bi bi-person-fill-add"></i>
                            Registar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-success" href="index.php?p=login">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Entrar
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>