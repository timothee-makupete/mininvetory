<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success alert-app alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-check-circle-fill alert-icon"></i>
        <div class="flex-grow-1"><?= esc(session()->getFlashdata('success')) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger alert-app alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-exclamation-triangle-fill alert-icon"></i>
        <div class="flex-grow-1"><?= esc(session()->getFlashdata('error')) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
