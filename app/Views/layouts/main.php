<?php
$session     = session();
$pageTitle   = $pageTitle ?? 'TECHSPHERE';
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
    <!-- Top Edition Strip -->
    <div class="pw-topbar py-1">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="pw-mono">
                <i class="bi bi-broadcast-pin text-warning me-1"></i>
                <?= esc(date('l, M j, Y')) ?> &middot; TECH, WORLD &amp; CULTURE DISPATCH
            </div>
            <div class="d-flex align-items-center gap-3">
                <?php if ($isLoggedIn): ?>
                    <span class="text-light">
                        <i class="bi bi-person-circle me-1"></i><?= esc($session->get('username')) ?>
                    </span>
                    <?php if ($isReporter): ?>
                        <a href="<?= site_url('admin/articles') ?>" class="text-warning fw-semibold">
                            <i class="bi bi-pencil-square me-1"></i>Newsroom Desk
                        </a>
                    <?php endif; ?>
                    <a href="<?= site_url('logout') ?>">Sign Out</a>
                <?php else: ?>
                    <a href="<?= site_url('login') ?>"><i class="bi bi-box-arrow-in-right me-1"></i>Sign In</a>
                    <a href="<?= site_url('register') ?>" class="text-warning fw-semibold">Join TechSphere</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Masthead + Search -->
    <header class="pw-masthead py-3">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
            <a class="pw-brand" href="<?= site_url('/') ?>">
                TECH<span class="pw-brand-dot">SPHERE</span>
                <span class="pw-brand-sub">Digital Newsroom &amp; Tech Chronicle</span>
            </a>

            <form class="pw-search-pill d-flex" action="<?= site_url('search') ?>" method="GET" style="min-width: 260px; max-width: 360px; width: 100%;">
                <div class="input-group input-group-sm">
                    <input type="search"
                           name="q"
                           class="form-control"
                           placeholder="Search stories, topics..."
                           value="<?= esc($searchQuery) ?>"
                           aria-label="Search stories">
                    <button class="btn px-3" type="submit" aria-label="Search">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </header>

    <!-- Category Navigation Strip -->
    <nav class="navbar navbar-expand-lg pw-nav-strip py-0 sticky-top shadow-sm">
        <div class="container">
            <button class="navbar-toggler my-2 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#pwNav" aria-controls="pwNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="pwNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link pw-nav-link <?= $activePage === 'home' ? 'active' : '' ?>" href="<?= site_url('/') ?>">Front Page</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link pw-nav-link <?= $activePage === 'world' ? 'active' : '' ?>" href="<?= site_url('category/world') ?>">World</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link pw-nav-link <?= $activePage === 'tech' ? 'active' : '' ?>" href="<?= site_url('category/tech') ?>">Tech</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link pw-nav-link <?= $activePage === 'sports' ? 'active' : '' ?>" href="<?= site_url('category/sports') ?>">Sports</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link pw-nav-link <?= $activePage === 'environment' ? 'active' : '' ?>" href="<?= site_url('category/environment') ?>">Environment</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link pw-nav-link <?= $activePage === 'search' ? 'active' : '' ?>" href="<?= site_url('search') ?>">Archive</a>
                    </li>
                </ul>

                <?php if ($isReporter): ?>
                    <a href="<?= site_url('admin/articles/new') ?>" class="btn btn-sm pw-btn-accent my-2 my-lg-0">
                        <i class="bi bi-plus-circle me-1"></i>Write Story
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="pw-footer py-4 mt-5">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-md-6">
                    <div class="pw-serif fs-5 fw-bold text-white">
                        TECH<span style="color:#f97316;">SPHERE</span>
                    </div>
                    <div class="small">Independent Tech, World, Sports &amp; Environment Journalism.</div>
                </div>
                <div class="col-md-6 text-md-end small">
                    <a href="<?= site_url('/') ?>" class="text-light text-decoration-none me-3">Front Page</a>
                    <a href="<?= site_url('category/tech') ?>" class="text-light text-decoration-none me-3">Tech</a>
                    <a href="<?= site_url('category/world') ?>" class="text-light text-decoration-none me-3">World</a>
                    <a href="<?= site_url('category/environment') ?>" class="text-light text-decoration-none me-3">Environment</a>
                    <a href="<?= site_url('search') ?>" class="text-light text-decoration-none">Archive</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="<?= base_url('bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
