<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4 py-md-5">
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm p-4">
                <h2 class="h5 fw-bold mb-3">Filter Search</h2>
                <form action="<?= site_url('search') ?>" method="GET">
                    <div class="mb-3">
                        <label for="q" class="form-label small fw-semibold">Keyword</label>
                        <input type="search" id="q" name="q" class="form-control" placeholder="Search..." value="<?= esc($q) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold d-block">Categories</label>
                        <?php foreach (\App\Models\ArticleModel::CATEGORIES as $cat): ?>
                            <div class="form-check">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="category[]"
                                       value="<?= esc($cat) ?>"
                                       id="cat-<?= esc($cat) ?>"
                                       <?= in_array($cat, $selectedCategories, true) ? 'checked' : '' ?>>
                                <label class="form-check-label small" for="cat-<?= esc($cat) ?>">
                                    <?= esc(ucfirst($cat)) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold d-block">Sort By</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="sort" id="sort-latest" value="latest" <?= $sort === 'latest' ? 'checked' : '' ?>>
                            <label class="form-check-label small" for="sort-latest">Latest</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="sort" id="sort-title" value="title" <?= $sort === 'title' ? 'checked' : '' ?>>
                            <label class="form-check-label small" for="sort-title">Title (A&ndash;Z)</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 btn-sm mb-2">Apply</button>
                    <a href="<?= site_url('search') ?>" class="btn btn-outline-secondary w-100 btn-sm">Reset</a>
                </form>
            </div>
        </div>

        <div class="col-lg-9">
            <h1 class="news-heading h3 mb-1">
                <?= $q !== '' ? 'Search Results for "' . esc($q) . '"' : 'All Published Articles' ?>
            </h1>
            <p class="text-secondary small mb-4"><?= count($articles) ?> article(s) found</p>

            <?php if (!empty($articles)): ?>
                <div class="row g-4">
                    <?php foreach ($articles as $row): ?>
                        <?= view('news/_article_card', ['article' => $row, 'colClass' => 'col-md-6']) ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-light border text-center p-5">
                    <h2 class="h5">No matching articles found</h2>
                    <p class="text-secondary small mb-0">Try searching with a different keyword.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
