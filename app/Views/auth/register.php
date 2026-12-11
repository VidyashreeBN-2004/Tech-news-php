<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <div class="pw-auth-shell shadow-sm">
                <div class="row g-0">
                    <div class="col-md-4 pw-auth-aside p-4 p-md-5 d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge bg-warning text-dark fw-bold mb-3">MEMBERSHIP</span>
                            <h2 class="pw-serif h3 fw-bold text-white mb-3">Join TechSphere</h2>
                            <p class="small text-light opacity-75">
                                Register as a <strong>Visitor</strong> for immediate access, or apply as a <strong>Media Reporter</strong> to publish stories once approved.
                            </p>
                        </div>
                        <div class="pt-4 border-top border-secondary small text-light opacity-75">
                            Already registered? <a href="<?= site_url('login') ?>" class="text-warning fw-semibold text-decoration-none">Sign In &rarr;</a>
                        </div>
                    </div>

                    <div class="col-md-8 p-4 p-md-5 bg-white">
                        <h1 class="pw-serif h3 fw-bold mb-1">Create Account</h1>
                        <p class="text-secondary small mb-4">Fill in your details below</p>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger py-2 small">
                                <?= esc(session()->getFlashdata('error')) ?>
                            </div>
                        <?php endif; ?>

                        <form action="<?= site_url('register') ?>" method="POST">
                            <?= csrf_field() ?>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="username" class="form-label small fw-semibold">Full Name / Username</label>
                                    <input type="text" id="username" name="username" class="form-control" placeholder="Your name" value="<?= esc(old('username')) ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label small fw-semibold">Email</label>
                                    <input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" value="<?= esc(old('email')) ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="phone" class="form-label small fw-semibold">Phone Number</label>
                                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="Phone number" value="<?= esc(old('phone')) ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="city" class="form-label small fw-semibold">City</label>
                                    <input type="text" id="city" name="city" class="form-control" placeholder="City" value="<?= esc(old('city')) ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="password" class="form-label small fw-semibold">Password</label>
                                    <input type="password" id="password" name="password" class="form-control" placeholder="Min 8 characters" minlength="8" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="role" class="form-label small fw-semibold">Account Type</label>
                                    <select id="role" name="role" class="form-select" required>
                                        <option value="">Select role</option>
                                        <option value="visitor" <?= old('role') === 'visitor' ? 'selected' : '' ?>>Visitor</option>
                                        <option value="reporter" <?= old('role') === 'reporter' ? 'selected' : '' ?>>Media Reporter</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-check my-3">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
                                <label class="form-check-label small" for="remember">Remember me</label>
                            </div>

                            <button type="submit" class="btn pw-btn-accent w-100 py-2">Create Account</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
