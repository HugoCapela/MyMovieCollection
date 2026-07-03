<div class="card h-100">
    <div class="row g-0 h-100">
        <div class="col-md-4 d-flex justify-content-center align-items-center">
            <img
                src="<?= htmlspecialchars($movie['image_url']) ?>"
                class="img-fluid rounded-start p-1"
                alt="<?= htmlspecialchars($movie['title']) ?>">
        </div>

        <div class="col-md-8">
            <div class="card-body">
                <h5 class="card-title">
                    <?= htmlspecialchars($movie['title']) ?>
                </h5>

                <h6 class="card-subtitle mb-2 text-muted">
                    <?= htmlspecialchars($movie['original_title']) ?>
                    (<?= htmlspecialchars(strtoupper($movie['lang'])) ?>)
                </h6>

                <p class="card-text">
                    <?= htmlspecialchars($movie['overview']) ?>
                </p>

                <p class="card-text">
                    <small class="text-body-secondary">
                        <?= htmlspecialchars($movie['release_date']) ?>
                    </small>
                </p>
                <?php if(isLoggedIn()): ?>
                    
                    <div class="mt-auto text-center text-md-end">

                        <?php if ($isAdded): ?>

                            <button class="btn btn-success" disabled>
                                <i class="bi bi-check-lg"></i>
                                Adicionado
                            </button>

                        <?php else: ?>
                            <form action="add_to_collection.php" method="POST">
                                <input type="hidden" name="id_movie" value="<?= $movie['id_movie'] ?>">
                                <input type="hidden" name="redirect" value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-plus-circle-fill"></i>
                                    Adicionar à coleção
                                </button>
                            </form>

                        <?php endif; ?>
                    
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>