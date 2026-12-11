<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $img = article_image_url($article['image'] ?? null); ?>
<div class="container py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm p-4 p-md-5">
                <div class="mb-2">
                    <a href="<?= site_url('category/' . urlencode(strtolower($article['category']))) ?>" class="badge bg-primary text-decoration-none">
                        <?= esc(ucfirst($article['category'])) ?>
                    </a>
                </div>

                <h1 class="news-heading display-5 fw-bold mb-3">
                    <?= esc($article['title']) ?>
                </h1>

                <p class="text-muted small pb-3 border-bottom mb-4">
                    <i class="bi bi-calendar3 me-1"></i>Published on <?= esc(date('F j, Y', strtotime($article['created_at']))) ?>
                    <?php if (!empty($article['author_name'])): ?>
                        <span class="ms-3"><i class="bi bi-person me-1"></i><?= esc($article['author_name']) ?></span>
                    <?php endif; ?>
                </p>

                <?php if ($img !== ''): ?>
                    <img src="<?= esc($img) ?>"
                         alt="<?= esc($article['title']) ?>"
                         class="img-fluid rounded mb-4 w-100"
                         style="max-height: 440px; object-fit: cover;">
                <?php endif; ?>

                <?php if (!empty($article['summary'])): ?>
                    <div class="bg-light border-start border-4 border-danger p-3 rounded mb-4">
                        <strong>Summary:</strong> <?= esc($article['summary']) ?>
                    </div>
                <?php endif; ?>

                <div class="article-body mb-4">
                    <?= nl2br(esc($article['content'])) ?>
                </div>

                <div class="pt-3 border-top">
                    <a href="<?= site_url('/') ?>" class="btn btn-outline-dark btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
