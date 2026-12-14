<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center py-4">
    <div class="col-lg-8">
        <div class="card shadow-sm p-4 p-md-5 text-center bg-white">
            <div class="mb-3 text-primary">
                <i class="bi bi-kanban display-3"></i>
            </div>
            <h1 class="fw-bold mb-3">Gestió de Tasques</h1>
            <p class="lead text-muted mb-4">
                Aplicació web desenvolupada amb el patró arquitectònic <strong>Mini MVC</strong> en PHP 8, PDO i Bootstrap 5.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="<?= BASE_PATH ?>/tasques" class="btn btn-primary btn-lg px-4">
                    <i class="bi bi-list-check me-2"></i>Veure Tasques
                </a>
                <a href="<?= BASE_PATH ?>/tasques/create" class="btn btn-outline-primary btn-lg px-4">
                    <i class="bi bi-plus-lg me-2"></i>Nova Tasca
                </a>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>