<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <h1 class="news-heading h2 mb-1"><?= esc($heading) ?></h1>
            <p class="text-secondary small mb-0"><?= count($articles) ?> published article(s)</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= site_url('category') ?>" class="btn btn-sm <?= $category === '' ? 'btn-dark' : 'btn-outline-secondary' ?>">All</a>
            <a href="<?= site_url('category/world') ?>" class="btn btn-sm <?= $category === 'world' ? 'btn-dark' : 'btn-outline-secondary' ?>">World</a>
            <a href="<?= site_url('category/tech') ?>" class="btn btn-sm <?= $category === 'tech' ? 'btn-dark' : 'btn-outline-secondary' ?>">Tech</a>
            <a href="<?= site_url('category/sports') ?>" class="btn btn-sm <?= $category === 'sports' ? 'btn-dark' : 'btn-outline-secondary' ?>">Sports</a>
            <a href="<?= site_url('category/environment') ?>" class="btn btn-sm <?= $category === 'environment' ? 'btn-dark' : 'btn-outline-secondary' ?>">Environment</a>
        </div>
    </div>

    <?php if (!empty($articles)): ?>
        <div class="row g-4">
            <?php foreach ($articles as $row): ?>
                <?= view('news/_article_card', ['article' => $row, 'colClass' => 'col-md-6 col-lg-4']) ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-light border text-center p-5">
            <h2 class="h5">No articles found in this category</h2>
            <a href="<?= site_url('/') ?>" class="btn btn-dark btn-sm mt-2">Back to Home</a>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
