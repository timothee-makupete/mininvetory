<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Welcome banner -->
<div class="welcome-banner p-4 p-md-5 mb-4">
    <div class="row align-items-center position-relative" style="z-index: 1">
        <div class="col">
            <p class="mb-1 opacity-75 small text-uppercase fw-semibold letter-spacing">
                <i class="bi bi-stars me-1"></i> Dashboard
            </p>
            <h1 class="h3 mb-2 fw-bold">Welcome, <?= $userName ?></h1>
            <p class="mb-0 opacity-90 d-flex align-items-center gap-2 flex-wrap">
                <i class="bi bi-building"></i>
                <span><?= esc($companyName) ?></span>
            </p>
        </div>
        <div class="col-auto d-none d-md-block">
            <i class="bi bi-boxes banner-icon"></i>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon primary">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <p class="text-muted small mb-0">Total items</p>
                    <h3 class="mb-0 fw-bold"><?= esc((string) $itemCount) ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon success">
                    <i class="bi bi-stack"></i>
                </div>
                <div>
                    <p class="text-muted small mb-0">Total quantity</p>
                    <h3 class="mb-0 fw-bold"><?= esc((string) $totalQuantity) ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon info">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div>
                    <p class="text-muted small mb-0">Low stock (≤10)</p>
                    <h3 class="mb-0 fw-bold"><?= esc((string) $lowStockCount) ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Add item -->
    <div class="col-lg-4">
        <div class="card app-card app-card-accent h-100">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-plus-circle text-primary"></i>
                <span>Add item</span>
            </div>
            <div class="card-body">
                <?= form_open('items') ?>
                    <div class="mb-3">
                        <label for="item_name" class="form-label fw-semibold small text-muted">Item name</label>
                        <div class="input-group input-icon-group">
                            <span class="input-group-text"><i class="bi bi-tag"></i></span>
                            <input type="text" name="item_name" id="item_name" class="form-control"
                                   placeholder="e.g. Widget A" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="quantity" class="form-label fw-semibold small text-muted">Quantity</label>
                        <div class="input-group input-icon-group">
                            <span class="input-group-text"><i class="bi bi-123"></i></span>
                            <input type="number" name="quantity" id="quantity" class="form-control"
                                   min="0" value="0" required>
                        </div>
                    </div>
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-app-primary btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-plus-lg"></i>
                        Add to inventory
                    </button>
                <?= form_close() ?>
            </div>
        </div>
    </div>

    <!-- Inventory table -->
    <div class="col-lg-8">
        <div class="card app-card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-list-ul text-primary"></i>
                    Inventory
                </span>
                <span class="badge rounded-pill text-bg-primary">
                    <i class="bi bi-box me-1"></i><?= esc((string) $itemCount) ?> items
                </span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($items)) : ?>
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="bi bi-inbox"></i>
                        </div>
                        <h5 class="fw-semibold">No items yet</h5>
                        <p class="text-muted mb-0">Add your first product using the form on the left.</p>
                    </div>
                <?php else : ?>
                    <div class="table-responsive">
                        <table class="table inventory-table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th><i class="bi bi-tag me-1"></i> Item</th>
                                    <th><i class="bi bi-stack me-1"></i> Qty</th>
                                    <th><i class="bi bi-calendar3 me-1"></i> Created</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item) : ?>
                                    <?php
                                    $qty = (int) $item['quantity'];
                                    $qtyClass = $qty === 0 ? 'out' : ($qty <= 10 ? 'low' : '');
                                    ?>
                                    <tr>
                                        <td class="item-name-cell">
                                            <i class="bi bi-box text-muted me-1"></i>
                                            <?= esc($item['item_name']) ?>
                                        </td>
                                        <td>
                                            <span class="badge qty-badge rounded-pill <?= esc($qtyClass) ?>">
                                                <?= esc((string) $qty) ?>
                                            </span>
                                        </td>
                                        <td class="text-muted small">
                                            <i class="bi bi-clock me-1"></i>
                                            <?= esc($item['created_at']) ?>
                                        </td>
                                        <td class="text-end">
                                            <div class="action-btn-group d-inline-flex gap-1">
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-primary"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editModal<?= esc($item['id']) ?>"
                                                        title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                    <span class="d-none d-md-inline ms-1">Edit</span>
                                                </button>
                                                <?= form_open('items/' . $item['id'] . '/delete', ['class' => 'd-inline']) ?>
                                                    <?= csrf_field() ?>
                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger"
                                                            title="Delete"
                                                            onclick="return confirm('Delete this item?')">
                                                        <i class="bi bi-trash"></i>
                                                        <span class="d-none d-md-inline ms-1">Delete</span>
                                                    </button>
                                                <?= form_close() ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Edit modals (outside table for valid HTML) -->
<?php foreach ($items as $item) : ?>
    <div class="modal fade" id="editModal<?= esc($item['id']) ?>" tabindex="-1"
         aria-labelledby="editModalLabel<?= esc($item['id']) ?>" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <?= form_open('items/' . $item['id']) ?>
                    <div class="modal-header">
                        <h5 class="modal-title d-flex align-items-center gap-2" id="editModalLabel<?= esc($item['id']) ?>">
                            <i class="bi bi-pencil-square text-primary"></i>
                            Edit item
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted">Item name</label>
                            <div class="input-group input-icon-group">
                                <span class="input-group-text"><i class="bi bi-tag"></i></span>
                                <input type="text" name="item_name" class="form-control"
                                       value="<?= esc($item['item_name']) ?>" required>
                            </div>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-semibold small text-muted">Quantity</label>
                            <div class="input-group input-icon-group">
                                <span class="input-group-text"><i class="bi bi-123"></i></span>
                                <input type="number" name="quantity" class="form-control"
                                       min="0" value="<?= esc((string) $item['quantity']) ?>" required>
                            </div>
                        </div>
                        <?= csrf_field() ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg me-1"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-app-primary btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Save changes
                        </button>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<?= $this->endSection() ?>
