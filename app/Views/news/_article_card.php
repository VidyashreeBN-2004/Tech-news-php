<?php
$img      = article_image_url($article['image'] ?? null);
$catSlug  = strtolower(trim((string) ($article['category'] ?? '')));
$catClass = 'cat-' . preg_replace('/[^a-z]/', '', $catSlug);
?>
<div class="<?= esc($colClass ?? 'col-md-6 col-lg-4') ?>">
    <article class="pw-card h-100 d-flex flex-column">
        <?php if ($img !== ''): ?>
            <a href="<?= site_url('article/' . (int) $article['id']) ?>">
                <img src="<?= esc($img) ?>"
                     alt="<?= esc($article['title']) ?>"
                     class="pw-card-img">
            </a>
        <?php endif; ?>
        <div class="p-4 d-flex flex-column flex-grow-1">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <a href="<?= site_url('category/' . urlencode($catSlug)) ?>" class="pw-cat-pill <?= esc($catClass) ?>">
                    <?= esc(ucfirst($catSlug)) ?>
                </a>
                <span class="pw-mono text-muted">
                    <?= esc(date('M j, Y', strtotime($article['created_at']))) ?>
                </span>
            </div>

            <h3 class="pw-serif h5 fw-bold mb-2">
                <a href="<?= site_url('article/' . (int) $article['id']) ?>" class="text-decoration-none text-dark">
                    <?= esc($article['title']) ?>
                </a>
            </h3>

            <p class="text-secondary small flex-grow-1 mb-3">
                <?= esc($article['summary']) ?>
            </p>

            <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                <a href="<?= site_url('article/' . (int) $article['id']) ?>" class="fw-semibold small text-decoration-none" style="color: var(--pw-accent-dark);">
                    Read Dispatch <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </article>
</div>
