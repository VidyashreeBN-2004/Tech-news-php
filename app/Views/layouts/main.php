<?php
$session     = session();
$pageTitle   = $pageTitle ?? 'TECH NEWS';
$activePage  = $activePage ?? '';
$searchQuery = $searchQuery ?? (service('request')->getGet('q') ?? '');
$isLoggedIn  = (bool) $session->get('logged_in');
$isReporter  = $isLoggedIn && ($session->get('role') === 'reporter');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= base_url('bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('bootstrap/icons/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="<?= site_url('/') ?>">
                TECH <span class="text-danger">NEWS</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'home' ? 'active fw-semibold' : '' ?>" href="<?= site_url('/') ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'world' ? 'active fw-semibold' : '' ?>" href="<?= site_url('category/world') ?>">World</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'tech' ? 'active fw-semibold' : '' ?>" href="<?= site_url('category/tech') ?>">Tech</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'sports' ? 'active fw-semibold' : '' ?>" href="<?= site_url('category/sports') ?>">Sports</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'environment' ? 'active fw-semibold' : '' ?>" href="<?= site_url('category/environment') ?>">Environment</a>
                    </li>
                </ul>

                <form class="d-flex me-lg-3 mb-2 mb-lg-0" action="<?= site_url('search') ?>" method="GET">
                    <div class="input-group input-group-sm">
                        <input type="search"
                               name="q"
                               class="form-control"
                               placeholder="Search news..."
                               value="<?= esc($searchQuery) ?>"
                               aria-label="Search news">
                        <button class="btn btn-danger" type="submit" aria-label="Search">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>

                <div class="d-flex align-items-center gap-2">
                    <?php if ($isLoggedIn): ?>
                        <?php if ($isReporter): ?>
                            <a href="<?= site_url('admin/articles') ?>" class="btn btn-sm btn-warning fw-semibold">Manage Articles</a>
                        <?php endif; ?>
                        <a href="<?= site_url('logout') ?>" class="btn btn-sm btn-outline-light">Logout</a>
                    <?php else: ?>
                        <a href="<?= site_url('login') ?>" class="btn btn-sm btn-outline-light">Login</a>
                        <a href="<?= site_url('register') ?>" class="btn btn-sm btn-danger">Sign Up</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="bg-dark text-secondary py-4 mt-5">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small">
            <div>
                <strong class="text-white">TECH NEWS</strong> &mdash; Online News Portal
            </div>
            <div>
                <a href="<?= site_url('/') ?>" class="text-secondary text-decoration-none me-3">Home</a>
                <a href="<?= site_url('category/tech') ?>" class="text-secondary text-decoration-none me-3">Tech</a>
                <a href="<?= site_url('category/sports') ?>" class="text-secondary text-decoration-none me-3">Sports</a>
                <a href="<?= site_url('search') ?>" class="text-secondary text-decoration-none">Search</a>
            </div>
        </div>
    </footer>

    <script src="<?= base_url('bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
