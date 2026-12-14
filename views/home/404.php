<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center py-5">
    <div class="col-md-7 text-center">
        <div class="card shadow-sm p-4 p-md-5 bg-white">
            <div class="text-danger mb-3">
                <i class="bi bi-exclamation-triangle display-2"></i>
            </div>
            <h1 class="display-5 fw-bold text-dark">404 - Pàgina no trobada</h1>
            <p class="lead text-muted mb-4">
                Ups! Aquesta pàgina o tasca no existeix.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="<?= BASE_PATH ?>/" class="btn btn-primary">
                    <i class="bi bi-house-door me-1"></i>Tornar a l'inici
                </a>
                <a href="<?= BASE_PATH ?>/tasques" class="btn btn-outline-secondary">
                    <i class="bi bi-list-task me-1"></i>Veure Tasques
                </a>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>