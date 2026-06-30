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
            </div>
        </div>
    </div>
</div>