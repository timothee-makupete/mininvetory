<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Mini Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body class="app-body d-flex align-items-center">
    <div class="container text-center py-5">
        <i class="bi bi-compass display-1 text-primary opacity-50"></i>
        <h1 class="display-4 fw-bold mt-3">404</h1>
        <p class="lead text-muted"><?= esc($message ?? 'Page not found') ?></p>
        <a href="<?= base_url('/') ?>" class="btn btn-app-primary btn-primary mt-2">
            <i class="bi bi-house me-1"></i> Go home
        </a>
    </div>
</body>
</html>
