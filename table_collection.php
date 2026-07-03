<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <caption><?= htmlspecialchars($caption) ?></caption>
        <thead>
            <tr>
                <th scope="col">Filme</th>
                <th scope="col" class="text-center small-column">Ação</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$items): ?>
                <td class="text-center">A sua colecção está vazia.</td>
                <td class="text-end text-nowrap"></td>

            <?php else: ?>
                <?php foreach($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['title']) ?></td>
                    <td class="text-end text-nowrap">
                        <button type="button" class="btn btn-danger btn-md remove"
                        data-id="<?= htmlspecialchars($item['id']) ?>" data-movie="<?= htmlspecialchars($item['title']) ?>">
                            <i class="bi bi-x-circle-fill"></i>
                            <span class="d-none d-lg-inline ms-1">Remover</span>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>