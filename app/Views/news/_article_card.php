<?php $img = article_image_url($article['image'] ?? null); ?>
<div class="<?= esc($colClass ?? 'col-md-6 col-lg-4') ?>">
    <div class="card news-card h-100 shadow-sm">
        <?php if ($img !== ''): ?>
            <img src="<?= esc($img) ?>"
                 alt="<?= esc($article['title']) ?>"
                 class="news-card-img">
        <?php endif; ?>
        <div class="card-body d-flex flex-column p-4">
            <div class="mb-2">
                <a href="<?= site_url('category/' . urlencode(strtolower($article['category']))) ?>" class="badge bg-primary text-decoration-none">
                    <?= esc(ucfirst($article['category'])) ?>
                </a>
            </div>
            <h3 class="news-heading h5 mb-2">
                <?= esc($article['title']) ?>
            </h3>
            <p class="text-secondary small flex-grow-1">
                <?= esc($article['summary']) ?>
            </p>
            <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-2">
                <small class="text-muted">
                    <?= esc(date('M j, Y', strtotime($article['created_at']))) ?>
                </small>
                <a href="<?= site_url('article/' . (int) $article['id']) ?>" class="btn btn-sm btn-outline-dark">
                    Read More
                </a>
            </div>
        </div>
    </div>
</div>
