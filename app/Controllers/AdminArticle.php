<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class AdminArticle extends BaseController
{
    public function index(): string
    {
        $model    = new ArticleModel();
        $authorId = (int) session()->get('user_id');

        return view('admin/article_list', [
            'pageTitle'  => 'Newsroom Desk - TECHSPHERE',
            'activePage' => 'admin',
            'articles'   => $model->getByAuthor($authorId),
        ]);
    }

    public function create(): string
    {
        return view('admin/article_form', [
            'pageTitle'  => 'Compose Dispatch - TECHSPHERE',
            'activePage' => 'admin',
            'isEdit'     => false,
            'article'    => [
                'id'       => '',
                'title'    => '',
                'category' => '',
                'summary'  => '',
                'content'  => '',
                'image'    => '',
                'status'   => 'draft',
            ],
        ]);
    }

    public function edit(int $id): string
    {
        $model    = new ArticleModel();
        $authorId = (int) session()->get('user_id');
        $article  = $model->findOwned($id, $authorId);

        if ($article === null) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }

        return view('admin/article_form', [
            'pageTitle'  => 'Edit Dispatch - TECHSPHERE',
            'activePage' => 'admin',
            'isEdit'     => true,
            'article'    => $article,
        ]);
    }

    public function save(): RedirectResponse
    {
        $articleId = trim((string) $this->request->getPost('article_id'));
        $isEdit    = $articleId !== '';
        $authorId  = (int) session()->get('user_id');

        $rules = [
            'title'    => 'required|max_length[255]',
            'category' => 'required|in_list[world,sports,tech,environment]',
            'status'   => 'required|in_list[draft,published]',
            'summary'  => 'required',
            'content'  => 'required',
        ];

        $file = $this->request->getFile('image');
        if ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['image'] = 'uploaded[image]|max_size[image,5120]|mime_in[image,image/jpeg,image/png,image/webp]|ext_in[image,jpg,jpeg,png,webp]';
        }

        if (!$this->validate($rules)) {
            $target = $isEdit ? site_url('admin/articles/edit/' . (int) $articleId) : site_url('admin/articles/new');
            return redirect()->to($target)
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model    = new ArticleModel();
        $existing = null;

        if ($isEdit) {
            $id       = (int) $articleId;
            $existing = $model->findOwned($id, $authorId);
            if ($existing === null) {
                return redirect()->to(site_url('admin/articles'))
                    ->with('error', 'Article not found or access denied.');
            }
        }

        $imageName = $existing['image'] ?? null;
        if ($file !== null && $file->isValid() && !$file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $newName = $file->getRandomName();
            $file->move($uploadDir, $newName);

            if ($isEdit && !empty($existing['image'])) {
                $oldPath = $uploadDir . DIRECTORY_SEPARATOR . basename($existing['image']);
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $imageName = $newName;
        }

        $data = [
            'title'     => trim((string) $this->request->getPost('title')),
            'category'  => strtolower(trim((string) $this->request->getPost('category'))),
            'summary'   => trim((string) $this->request->getPost('summary')),
            'content'   => trim((string) $this->request->getPost('content')),
            'status'    => (string) $this->request->getPost('status'),
            'image'     => $imageName,
            'author_id' => $authorId,
        ];

        if ($isEdit) {
            $model->update((int) $articleId, $data);
            $msg = 'Article updated successfully.';
        } else {
            $model->insert($data);
            $msg = 'Article created successfully.';
        }

        return redirect()->to(site_url('admin/articles'))->with('success', $msg);
    }

    public function delete(int $id): RedirectResponse
    {
        $model    = new ArticleModel();
        $authorId = (int) session()->get('user_id');
        $article  = $model->findOwned($id, $authorId);

        if ($article === null) {
            return redirect()->to(site_url('admin/articles'))
                ->with('error', 'Article not found or access denied.');
        }

        if ($model->delete($id)) {
            if (!empty($article['image'])) {
                $imagePath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . basename($article['image']);
                if (is_file($imagePath)) {
                    @unlink($imagePath);
                }
            }
            return redirect()->to(site_url('admin/articles'))
                ->with('success', 'Article deleted.');
        }

        return redirect()->to(site_url('admin/articles'))
            ->with('error', 'Unable to delete article.');
    }
}
