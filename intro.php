<div class="container py-5">

    <div class="hero-card text-white mb-5 bg-secondary">

        <div class="row align-items-center">

            <div class="col-lg-8">

                <h1 class="display-4 fw-bold mb-3 text-center">
                    My Movie Collection
                </h1>

                <p class="lead mb-4 text-center">
                    Começa já a criar a tua coleção!
                </p>

                <div class="d-flex flex-column flex-md-row">

                    <?php if (isLoggedIn()): ?>

                        <a href="index.php?p=my_collection" class="btn btn-light btn-lg mx-2 mb-3">
                            <i class="bi bi-film"></i>
                            Minha Coleção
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
                <i class="bi bi-film" style="font-size: 10rem;"></i>
            </div>

        </div>

    </div>

</div>