<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="auth-wrapper">
    <div class="row justify-content-center w-100">
        <div class="col-md-5 col-lg-4">
            <div class="card auth-card">
                <div class="auth-header">
                    <div class="auth-logo">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                    <h1 class="h4 mb-1">Welcome back</h1>
                    <p class="mb-0 opacity-75 small">Sign in to manage your inventory</p>
                </div>
                <div class="card-body p-4">
                    <?php if (session()->getFlashdata('errors')) : ?>
                        <div class="alert alert-danger alert-app d-flex gap-2" role="alert">
                            <i class="bi bi-exclamation-circle-fill alert-icon mt-1"></i>
                            <ul class="mb-0 ps-0 list-unstyled small">
                                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?= form_open('login') ?>
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold small text-muted">Email</label>
                            <div class="input-group input-icon-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" id="email" class="form-control"
                                       placeholder="you@company.com"
                                       value="<?= esc(old('email')) ?>" required autofocus>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold small text-muted">Password</label>
                            <div class="input-group input-icon-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" name="password" id="password" class="form-control"
                                       placeholder="••••••••" required>
                            </div>
                        </div>
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-app-primary btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Sign in
                        </button>
                    <?= form_close() ?>

                    <p class="mt-4 mb-0 text-center text-muted small">
                        Don't have an account?
                        <a href="<?= base_url('register') ?>" class="fw-semibold text-decoration-none">
                            Create one <i class="bi bi-arrow-right-short"></i>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
