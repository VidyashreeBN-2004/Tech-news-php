<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$tickerItems = array_slice($latest, 0, 3);
if (!empty($featured)) {
    array_unshift($tickerItems, $featured);
}
?>

<?php if (!empty($tickerItems)): ?>
    <div class="pw-ticker py-2">
        <div class="container d-flex flex-wrap align-items-center gap-3">
            <span class="pw-ticker-label">LIVE WIRE</span>
            <div class="d-flex flex-wrap align-items-center gap-3 small">
                <?php foreach ($tickerItems as $idx => $item): ?>
                    <a href="<?= site_url('article/' . (int) $item['id']) ?>" class="text-dark text-decoration-none fw-medium">
                        <span class="text-muted pw-mono me-1">[<?= esc(strtoupper($item['category'])) ?>]</span>
                        <?= esc($item['title']) ?>
                    </a>
                    <?php if ($idx < count($tickerItems) - 1): ?>
                        <span class="text-muted">&bull;</span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="container py-4 py-md-5">
    <?php if (!empty($featured)): ?>
        <?php
        $featImg  = article_image_url($featured['image'] ?? null);
        $featCat  = strtolower(trim((string) $featured['category']));
        ?>
        <section class="pw-hero shadow-sm mb-5">
            <div class="row g-0 align-items-stretch">
                <div class="<?= $featImg !== '' ? 'col-lg-6' : 'col-12' ?> p-4 p-md-5 d-flex flex-column justify-content-center">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="badge bg-warning text-dark fw-bold">COVER STORY</span>
                        <a href="<?= site_url('category/' . urlencode($featCat)) ?>" class="pw-cat-pill cat-<?= esc(preg_replace('/[^a-z]/', '', $featCat)) ?>">
                            <?= esc(ucfirst($featCat)) ?>
                        </a>
                    </div>

                    <h1 class="pw-serif display-5 fw-bold text-white mb-3">
                        <?= esc($featured['title']) ?>
                    </h1>

                    <p class="text-light opacity-75 mb-4">
                        <?= esc($featured['summary']) ?>
                    </p>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-2">
                        <span class="pw-mono text-light opacity-75">
                            <i class="bi bi-calendar3 me-1"></i><?= esc(date('M j, Y', strtotime($featured['created_at']))) ?>
                        </span>
                        <a href="<?= site_url('article/' . (int) $featured['id']) ?>" class="btn pw-btn-accent px-4">
                            Read Full Dispatch <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                <?php if ($featImg !== ''): ?>
                    <div class="col-lg-6">
                        <img src="<?= esc($featImg) ?>"
                             alt="<?= esc($featured['title']) ?>"
                             class="pw-hero-img">
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php else: ?>
        <div class="pw-article-shell text-center p-5 mb-4">
            <h2 class="pw-serif h4">No published dispatches yet</h2>
            <p class="text-secondary mb-0">Sign in as a reporter to publish the first story on TechSphere.</p>
        </div>
    <?php endif; ?>

    <div class="pw-section-head d-flex flex-wrap justify-content-between align-items-end gap-2">
        <div>
            <span class="pw-mono text-uppercase" style="color: var(--pw-accent-dark);">Editorial Feed</span>
            <h2 class="pw-serif h3 fw-bold mb-0">Latest Dispatches</h2>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= site_url('category/world') ?>" class="btn btn-sm btn-outline-secondary">World</a>
            <a href="<?= site_url('category/tech') ?>" class="btn btn-sm btn-outline-secondary">Tech</a>
            <a href="<?= site_url('category/sports') ?>" class="btn btn-sm btn-outline-secondary">Sports</a>
            <a href="<?= site_url('category/environment') ?>" class="btn btn-sm btn-outline-secondary">Environment</a>
            <a href="<?= site_url('search') ?>" class="btn btn-sm btn-dark">Browse Archive</a>
        </div>
    </div>

    <?php if (!empty($latest)): ?>
        <div class="row g-4">
            <?php foreach ($latest as $row): ?>
                <?= view('news/_article_card', ['article' => $row, 'colClass' => 'col-md-6 col-lg-4']) ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
