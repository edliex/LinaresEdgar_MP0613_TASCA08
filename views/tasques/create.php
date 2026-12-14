<?php require __DIR__ . '/../layouts/header.php'; ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= BASE_PATH ?>/">Inici</a></li>
        <li class="breadcrumb-item"><a href="<?= BASE_PATH ?>/tasques">Tasques</a></li>
        <li class="breadcrumb-item active" aria-current="page">Nova Tasca</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm bg-white">
            <div class="card-header bg-white py-3">
                <h1 class="h4 fw-bold mb-0">
                    <i class="bi bi-plus-circle text-primary me-2"></i>Nova Tasca
                </h1>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-circle-fill me-2"></i>
                        <div><?= htmlspecialchars($error) ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= BASE_PATH ?>/tasques" novalidate>
                    <div class="mb-3">
                        <label for="nom" class="form-label fw-semibold">Nom de la tasca</label>
                        <input type="text"
                               class="form-control <?= !empty($error) ? 'is-invalid' : '' ?>"
                               id="nom"
                               name="nom"
                               placeholder="Ex: Preparar la presentació de PHP"
                               value="<?= htmlspecialchars($nom ?? '') ?>"
                               autofocus>
                        <div class="form-text">Obligatori. Màxim 255 caràcters.</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="<?= BASE_PATH ?>/tasques" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Cancel·lar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Guardar Tasca
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>