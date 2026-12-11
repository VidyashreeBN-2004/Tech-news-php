<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card border-0 shadow-sm p-4 p-md-5">
                <h1 class="news-heading h2 text-center mb-1">Create Account</h1>
                <p class="text-secondary small text-center mb-4">Register as a visitor or media reporter</p>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger py-2 small">
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('register') ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="username" class="form-label small fw-semibold">Username</label>
                            <input type="text" id="username" name="username" class="form-control" placeholder="User name" value="<?= esc(old('username')) ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label small fw-semibold">Email</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Email" value="<?= esc(old('email')) ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label small fw-semibold">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control" placeholder="Phone Number" value="<?= esc(old('phone')) ?>" required>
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
                            <label for="role" class="form-label small fw-semibold">I am</label>
                            <select id="role" name="role" class="form-select" required>
                                <option value="">Select</option>
                                <option value="visitor" <?= old('role') === 'visitor' ? 'selected' : '' ?>>Visitor</option>
                                <option value="reporter" <?= old('role') === 'reporter' ? 'selected' : '' ?>>Media Reporter</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-check my-3">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
                        <label class="form-check-label small" for="remember">Remember me</label>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">Sign Up</button>
                </form>

                <hr class="my-4">

                <p class="text-center small text-secondary mb-0">
                    Already have an account? <a href="<?= site_url('login') ?>">Login</a>
                </p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
