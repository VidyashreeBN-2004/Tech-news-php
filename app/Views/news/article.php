<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$img      = article_image_url($article['image'] ?? null);
$catSlug  = strtolower(trim((string) $article['category']));
$catClass = 'cat-' . preg_replace('/[^a-z]/', '', $catSlug);
$words    = str_word_count(strip_tags((string) ($article['content'] ?? '')));
$readMins = max(1, (int) ceil($words / 180));
$author   = $article['author_name'] ?? 'TechSphere Staff';
$initial  = strtoupper(substr($author, 0, 1));
?>
<div class="container py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb small pw-mono mb-0">
                    <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-decoration-none text-secondary">Front Page</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url('category/' . urlencode($catSlug)) ?>" class="text-decoration-none text-secondary"><?= esc(ucfirst($catSlug)) ?></a></li>
                    <li class="breadcrumb-item active text-dark" aria-current="page">Dispatch #<?= (int) $article['id'] ?></li>
                </ol>
            </nav>

            <article class="pw-article-shell p-4 p-md-5">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <a href="<?= site_url('category/' . urlencode($catSlug)) ?>" class="pw-cat-pill <?= esc($catClass) ?>">
                        <?= esc(ucfirst($catSlug)) ?>
                    </a>
                    <span class="pw-mono text-muted">
                        <i class="bi bi-clock me-1"></i><?= $readMins ?> min read
                    </span>
                </div>

                <h1 class="pw-serif display-5 fw-bold mb-3">
                    <?= esc($article['title']) ?>
                </h1>

                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-3 border-bottom mb-4">
                    <div class="d-flex align-items-center gap-2">
                        <span class="pw-avatar-dot"><?= esc($initial) ?></span>
                        <div>
                            <div class="fw-semibold small"><?= esc($author) ?></div>
                            <div class="pw-mono text-muted">
                                Published <?= esc(date('F j, Y', strtotime($article['created_at']))) ?>
                            </div>
                        </div>
                    </div>
                    <a href="<?= site_url('category/' . urlencode($catSlug)) ?>" class="btn btn-sm btn-outline-secondary">
                        More <?= esc(ucfirst($catSlug)) ?> <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <?php if ($img !== ''): ?>
                    <figure class="mb-4">
                        <img src="<?= esc($img) ?>"
                             alt="<?= esc($article['title']) ?>"
                             class="img-fluid rounded w-100"
                             style="max-height: 460px; object-fit: cover;">
                    </figure>
                <?php endif; ?>

                <?php if (!empty($article['summary'])): ?>
                    <blockquote class="pw-summary-quote mb-4">
                        <span class="pw-mono text-uppercase d-block mb-1" style="color: var(--pw-accent-dark);">Key Takeaway</span>
                        <?= esc($article['summary']) ?>
                    </blockquote>
                <?php endif; ?>

                <div class="pw-article-body mb-5">
                    <?= nl2br(esc($article['content'])) ?>
                </div>

                <div class="pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <a href="<?= site_url('/') ?>" class="btn btn-dark btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Back to Front Page
                    </a>
                    <a href="<?= site_url('search') ?>" class="btn btn-outline-secondary btn-sm">
                        Explore Archive
                    </a>
                </div>
            </article>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
