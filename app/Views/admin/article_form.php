<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$currentCategory = strtolower(trim((string) old('category', $article['category'] ?? '')));
$currentStatus   = old('status', $article['status'] ?? 'draft');
$existingImg     = $isEdit ? article_image_url($article['image'] ?? null) : '';
?>
<div class="container py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <span class="pw-mono text-uppercase" style="color: var(--pw-accent-dark);">Story Composer</span>
            <h1 class="pw-serif h2 fw-bold mb-0">
                <?= $isEdit ? 'Edit Dispatch' : 'Compose New Dispatch' ?>
            </h1>
        </div>
        <a href="<?= site_url('admin/articles') ?>" class="btn btn-sm btn-outline-dark">
            <i class="bi bi-arrow-left me-1"></i>Back to Desk
        </a>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger py-2 small">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('admin/articles/save') ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="article_id" value="<?= $isEdit ? (int) $article['id'] : '' ?>">

        <div class="row g-4">
            <!-- Main Story Editor -->
            <div class="col-lg-8">
                <div class="pw-article-shell p-4 p-md-5">
                    <div class="mb-3">
                        <label for="title" class="form-label small fw-semibold">Headline</label>
                        <input type="text" id="title" name="title" class="form-control form-control-lg" maxlength="255" placeholder="Enter a compelling headline..." value="<?= esc(old('title', $article['title'] ?? '')) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="summary" class="form-label small fw-semibold">Summary / Standfirst</label>
                        <textarea id="summary" name="summary" class="form-control" rows="3" placeholder="Concise overview shown on cards and takeaway box..." required><?= esc(old('summary', $article['summary'] ?? '')) ?></textarea>
                    </div>

                    <div class="mb-0">
                        <label for="content" class="form-label small fw-semibold">Story Body</label>
                        <textarea id="content" name="content" class="form-control" rows="11" placeholder="Write the full article content..." required><?= esc(old('content', $article['content'] ?? '')) ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Publishing Controls Sidebar -->
            <div class="col-lg-4">
                <div class="pw-article-shell p-4 mb-4">
                    <h2 class="pw-serif h5 fw-bold mb-3">Publishing Settings</h2>

                    <div class="mb-3">
                        <label for="category" class="form-label small fw-semibold">Section</label>
                        <select id="category" name="category" class="form-select" required>
                            <option value="">Select section</option>
                            <?php foreach (\App\Models\ArticleModel::CATEGORIES as $cat): ?>
                                <option value="<?= esc($cat) ?>" <?= $currentCategory === $cat ? 'selected' : '' ?>>
                                    <?= esc(ucfirst($cat)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label small fw-semibold">Visibility Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="draft" <?= $currentStatus === 'draft' ? 'selected' : '' ?>>Draft (Private)</option>
                            <option value="published" <?= $currentStatus === 'published' ? 'selected' : '' ?>>Published (Live)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="image" class="form-label small fw-semibold">Cover Image (JPG, PNG, WEBP)</label>
                        <input type="file" id="image" name="image" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp">
                        <?php if ($existingImg !== ''): ?>
                            <div class="mt-3">
                                <div class="pw-mono text-muted mb-1">CURRENT COVER</div>
                                <img src="<?= esc($existingImg) ?>" alt="Current cover" class="img-fluid rounded border" style="max-height: 150px; width: 100%; object-fit: cover;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn pw-btn-accent py-2">
                            <i class="bi bi-check2-circle me-1"></i><?= $isEdit ? 'Update Dispatch' : 'Publish / Save Dispatch' ?>
                        </button>
                        <a href="<?= site_url('admin/articles') ?>" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
