<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="auth-wrapper">
    <div class="row justify-content-center w-100">
        <div class="col-md-6 col-lg-5">
            <div class="card auth-card">
                <div class="auth-header">
                    <div class="auth-logo">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>
                    <h1 class="h4 mb-1">Create account</h1>
                    <p class="mb-0 opacity-75 small">Join your company workspace</p>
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

                    <?= form_open('register') ?>
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold small text-muted">Full name</label>
                            <div class="input-group input-icon-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="name" id="name" class="form-control"
                                       placeholder="Jane Doe"
                                       value="<?= esc(old('name')) ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold small text-muted">Email</label>
                            <div class="input-group input-icon-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" id="email" class="form-control"
                                       placeholder="you@company.com"
                                       value="<?= esc(old('email')) ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small text-muted">Password</label>
                            <div class="input-group input-icon-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" name="password" id="password" class="form-control"
                                       placeholder="Min. 8 characters" minlength="8" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="company_id" class="form-label fw-semibold small text-muted">Company</label>
                            <div class="input-group input-icon-group">
                                <span class="input-group-text"><i class="bi bi-building"></i></span>
                                <select name="company_id" id="company_id" class="form-select" required>
                                    <option value="">Select your company</option>
                                    <?php foreach ($companies as $company) : ?>
                                        <option value="<?= esc($company['id']) ?>"
                                            <?= old('company_id') == $company['id'] ? 'selected' : '' ?>>
                                            <?= esc($company['company_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-app-primary btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-person-check-fill"></i>
                            Register
                        </button>
                    <?= form_close() ?>

                    <p class="mt-4 mb-0 text-center text-muted small">
                        Already registered?
                        <a href="<?= base_url('login') ?>" class="fw-semibold text-decoration-none">
                            Sign in <i class="bi bi-arrow-right-short"></i>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
