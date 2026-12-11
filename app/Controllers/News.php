<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class News extends BaseController
{
    public function index(): string
    {
        $model    = new ArticleModel();
        $articles = $model->getPublished();

        return view('news/home', [
            'pageTitle'  => 'TECHSPHERE - Digital Newsroom & Tech Chronicle',
            'activePage' => 'home',
            'featured'   => $articles[0] ?? null,
            'latest'     => array_slice($articles, 1),
        ]);
    }

    public function article(int $id): string
    {
        if ($id <= 0) {
            throw PageNotFoundException::forPageNotFound('Invalid article ID.');
        }

        $model   = new ArticleModel();
        $article = $model->getPublishedById($id);

        if ($article === null) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }

        return view('news/article', [
            'pageTitle'  => $article['title'] . ' - TECHSPHERE',
            'activePage' => strtolower($article['category']),
            'article'    => $article,
        ]);
    }

    public function category(string $category = ''): string
    {
        $selected = strtolower(trim($category !== '' ? $category : (string) $this->request->getGet('category')));
        $model    = new ArticleModel();
        $articles = $model->getPublished($selected !== '' ? $selected : null);
        $heading  = $selected !== '' ? ucfirst($selected) . ' News' : 'All Categories';

        return view('news/category', [
            'pageTitle'  => $heading . ' - TECHSPHERE',
            'activePage' => $selected,
            'category'   => $selected,
            'heading'    => $heading,
            'articles'   => $articles,
        ]);
    }

    public function search(): string
    {
        $q                  = trim((string) $this->request->getGet('q'));
        $rawCategories      = $this->request->getGet('category');
        $selectedCategories = is_array($rawCategories) ? $rawCategories : ($rawCategories ? [$rawCategories] : []);
        $selectedCategories = array_values(array_filter(array_map(
            static fn ($cat) => strtolower(trim((string) $cat)),
            $selectedCategories
        )));
        $sort = $this->request->getGet('sort') === 'title' ? 'title' : 'latest';

        $model    = new ArticleModel();
        $articles = $model->searchPublished($q, $selectedCategories, $sort);

        return view('news/search', [
            'pageTitle'          => 'Archive & Search - TECHSPHERE',
            'activePage'         => 'search',
            'searchQuery'        => $q,
            'q'                  => $q,
            'selectedCategories' => $selectedCategories,
            'sort'               => $sort,
            'articles'           => $articles,
        ]);
    }
}
