<div class="d-flex flex-column flex-md-row justify-content-center align-items-center">

    <nav aria-label="Movies page navigation">
        <ul class="pagination">
            <!-- Botão para página anterior -->
            <li class="page-item <?= $currentPage == 1 ? 'disabled' : '' ?>">
                <a class="page-link"
                href="?p=movies&page=<?= $currentPage - 1 ?>">
                    &laquo;
                </a>
            </li>

            <!-- Botões numerados -->
            <?php for ($i = $start; $i <= $end; $i++): ?>
                <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                    <a class="page-link"
                    href="?p=movies&page=<?= $i ?>">
                        <?= $i ?>
                    </a>
                </li>
            <?php endfor; ?>

            <!-- Botão para página seguinte -->
            <li class="page-item <?= $currentPage == $totalPages ? 'disabled' : '' ?>">
                <a class="page-link"
                href="?p=movies&page=<?= $currentPage + 1 ?>">
                    &raquo;
                </a>
            </li>
        </ul>
    </nav>
    
</div>