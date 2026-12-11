<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$currentCategory = strtolower(trim((string) old('category', $article['category'] ?? '')));
$currentStatus   = old('status', $article['status'] ?? 'draft');
?>
<div class="container py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 p-md-5">
                <h1 class="news-heading h2 mb-1">
                    <?= $isEdit ? 'Edit Article' : 'Add New Article' ?>
                </h1>
                <p class="text-secondary small mb-4">
                    <a href="<?= site_url('admin/articles') ?>">Manage Articles</a> &gt; <?= $isEdit ? 'Edit' : 'Add' ?>
                </p>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger py-2 small">
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('admin/articles/save') ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="article_id" value="<?= $isEdit ? (int) $article['id'] : '' ?>">

                    <div class="mb-3">
                        <label for="title" class="form-label small fw-semibold">Article Title</label>
                        <input type="text" id="title" name="title" class="form-control" maxlength="255" value="<?= esc(old('title', $article['title'] ?? '')) ?>" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category" class="form-label small fw-semibold">Category</label>
                            <select id="category" name="category" class="form-select" required>
                                <option value="">Select category</option>
                                <?php foreach (\App\Models\ArticleModel::CATEGORIES as $cat): ?>
                                    <option value="<?= esc($cat) ?>" <?= $currentCategory === $cat ? 'selected' : '' ?>>
                                        <?= esc(ucfirst($cat)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="status" class="form-label small fw-semibold">Status</label>
                            <select id="status" name="status" class="form-select">
                                <option value="draft" <?= $currentStatus === 'draft' ? 'selected' : '' ?>>Draft</option>
                                <option value="published" <?= $currentStatus === 'published' ? 'selected' : '' ?>>Published</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="summary" class="form-label small fw-semibold">Summary</label>
                        <textarea id="summary" name="summary" class="form-control" rows="3" required><?= esc(old('summary', $article['summary'] ?? '')) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label small fw-semibold">Article Content</label>
                        <textarea id="content" name="content" class="form-control" rows="8" required><?= esc(old('content', $article['content'] ?? '')) ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="image" class="form-label small fw-semibold">Featured Image (JPG, PNG, WEBP)</label>
                        <input type="file" id="image" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
                        <?php if ($isEdit && !empty($article['image'])): ?>
                            <div class="form-text">Current image: <?= esc($article['image']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= site_url('admin/articles') ?>" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-dark">
                            <?= $isEdit ? 'Update Article' : 'Save Article' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
