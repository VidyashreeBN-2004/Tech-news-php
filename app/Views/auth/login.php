<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="pw-auth-shell shadow-sm">
                <div class="row g-0">
                    <div class="col-md-5 pw-auth-aside p-4 p-md-5 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-warning text-dark fw-bold mb-3">NEWSROOM ACCESS</span>
                            <h2 class="pw-serif h3 fw-bold text-white mb-3">Welcome back to TechSphere</h2>
                            <p class="small text-light opacity-75 mb-0">
                                Sign in to follow breaking tech &amp; world dispatches, or access your reporter publishing desk.
                            </p>
                        </div>
                        <div class="pt-4 border-top border-secondary small text-light opacity-75">
                            <i class="bi bi-shield-check me-1 text-warning"></i> Protected by CSRF &amp; session security
                        </div>
                    </div>

                    <div class="col-md-7 p-4 p-md-5 bg-white">
                        <h1 class="pw-serif h3 fw-bold mb-1">Sign In</h1>
                        <p class="text-secondary small mb-4">Enter your registered email and password</p>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger py-2 small">
                                <?= esc(session()->getFlashdata('error')) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success py-2 small">
                                <?= esc(session()->getFlashdata('success')) ?>
                            </div>
                        <?php endif; ?>

                        <form action="<?= site_url('login') ?>" method="POST">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="email" class="form-label small fw-semibold">Email Address</label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" value="<?= esc(old('email')) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label small fw-semibold">Password</label>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
                            </div>

                            <div class="form-check mb-4">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
                                <label class="form-check-label small" for="remember">Keep me signed in</label>
                            </div>

                            <button type="submit" class="btn pw-btn-accent w-100 py-2">Sign In to TechSphere</button>
                        </form>

                        <hr class="my-4">

                        <p class="text-center small text-secondary mb-0">
                            New to TechSphere? <a href="<?= site_url('register') ?>" class="fw-semibold text-decoration-none" style="color: var(--pw-accent-dark);">Create an account</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
