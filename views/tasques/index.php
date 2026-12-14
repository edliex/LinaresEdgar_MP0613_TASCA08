<?php require __DIR__ . '/../layouts/header.php'; ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= BASE_PATH ?>/">Inici</a></li>
        <li class="breadcrumb-item active" aria-current="page">Tasques</li>
    </ol>
</nav>

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">
            <i class="bi bi-list-task text-primary me-2"></i>Llistat de Tasques
        </h1>
        <p class="text-muted mb-0">
            Total de tasques registrades: <span class="badge bg-primary"><?= count($tasques) ?></span>
        </p>
    </div>
    <a href="<?= BASE_PATH ?>/tasques/create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Nova Tasca
    </a>
</div>

<?php if (empty($tasques)): ?>
    <div class="card shadow-sm text-center p-5 bg-white">
        <div class="text-muted mb-3">
            <i class="bi bi-inbox display-3"></i>
        </div>
        <h3 class="h5 fw-bold">No hi ha cap tasca registrada</h3>
        <p class="text-muted mb-4">Comença creant la teva primera tasca per organitzar-te millor.</p>
        <div>
            <a href="<?= BASE_PATH ?>/tasques/create" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Crear primera tasca
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="card shadow-sm bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>Nom de la tasca</th>
                        <th class="text-end" style="width: 210px;">Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasques as $tasca): ?>
                        <tr>
                            <td><span class="badge bg-secondary">#<?= $tasca['id'] ?></span></td>
                            <td class="fw-medium"><?= htmlspecialchars($tasca['nom']) ?></td>
                            <td class="text-end">
                                <a href="<?= BASE_PATH ?>/tasques/<?= $tasca['id'] ?>/edit" class="btn btn-sm btn-warning me-1">
                                    <i class="bi bi-pencil-square me-1"></i>Editar
                                </a>
                                <form method="POST"
                                      action="<?= BASE_PATH ?>/tasques/<?= $tasca['id'] ?>/delete"
                                      class="d-inline"
                                      onsubmit="return confirm('Estàs segur que vols eliminar aquesta tasca?');">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash me-1"></i>Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>