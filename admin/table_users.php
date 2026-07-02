<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <caption><?= htmlspecialchars($caption) ?></caption>
        <thead>
            <tr>
                <th scope="col" class="text-start small-column">ID</th>
                <th scope="col">Username</th>
                <th scope="col" class="text-center border-right small-column">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$items): ?>
                <th scope="row" class="text-center"></th>
                <td class="text-center">Não existem utilizadores</td>
                <td class="text-end text-nowrap"></td>

            <?php else: ?>
                <?php foreach($items as $item): ?>
                <tr>
                    <th scope="row" class="text-center"><?= htmlspecialchars($item['id']) ?></th>
                    <td><?= htmlspecialchars($item['username']) ?></td>
                    <td class="text-end text-nowrap">
                        <button type="button" class="btn btn-primary btn-md edit-user"
                        data-id="<?= htmlspecialchars($item['id']) ?>" data-username="<?= htmlspecialchars($item['username']) ?>">
                            <i class="bi bi-person-fill-gear"></i>
                            <span class="d-none d-lg-inline ms-1">Editar</span>
                        </button>
                        <button type="button" class="btn btn-warning btn-md text-white <?= htmlspecialchars($buttonClassToAdd) ?>"
                        data-id="<?= htmlspecialchars($item['id']) ?>" data-username="<?= htmlspecialchars($item['username']) ?>">
                            <i class="bi bi-person-fill-up"></i>
                            <span class="d-none d-lg-inline ms-1"><?= htmlspecialchars($buttonNameToAdd) ?></span>
                        </button>
                        <button type="button" class="btn btn-danger btn-md delete-user"
                        data-id="<?= htmlspecialchars($item['id']) ?>" data-username="<?= htmlspecialchars($item['username']) ?>">
                            <i class="bi bi-person-fill-x"></i>
                            <span class="d-none d-lg-inline ms-1">Eliminar</span>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>