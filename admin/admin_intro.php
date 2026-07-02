<?php requireAdmin(); ?>

<div class="container py-5">

    <div class="hero-card text-dark mb-5 bg-warning">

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

                        <a href="index.php?p=admin/management_db" class="btn btn-light btn-lg mx-2 mb-3">
                            <i class="bi bi-gear-fill"></i>
                            Gestão DB
                        </a>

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