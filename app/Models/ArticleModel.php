<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    public const CATEGORIES = ['world', 'tech', 'sports', 'environment'];
    public const STATUSES   = ['draft', 'published'];

    protected $table         = 'articles';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'title',
        'category',
        'summary',
        'content',
        'image',
        'status',
        'author_id',
    ];
    protected $useTimestamps = false;

    public function getPublished(?string $category = null): array
    {
        $builder = $this->where('status', 'published');

        if ($category !== null && $category !== '') {
            $builder->where('LOWER(category)', strtolower($category));
        }

        return $builder->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    public function getPublishedById(int $id): ?array
    {
        return $this->select('articles.*, users.username AS author_name')
            ->join('users', 'users.id = articles.author_id', 'left')
            ->where('articles.id', $id)
            ->where('articles.status', 'published')
            ->first();
    }

    public function searchPublished(string $keyword, array $categories = [], string $sort = 'latest'): array
    {
        $builder = $this->where('status', 'published');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('title', $keyword)
                ->orLike('summary', $keyword)
                ->orLike('content', $keyword)
                ->groupEnd();
        }

        $cleanCategories = array_values(array_filter(array_map(
            static fn ($cat) => strtolower(trim((string) $cat)),
            $categories
        )));

        if (!empty($cleanCategories)) {
            $builder->whereIn('LOWER(category)', $cleanCategories);
        }

        if ($sort === 'title') {
            $builder->orderBy('title', 'ASC');
        } else {
            $builder->orderBy('created_at', 'DESC')->orderBy('id', 'DESC');
        }

        return $builder->findAll();
    }

    public function getByAuthor(int $authorId): array
    {
        return $this->where('author_id', $authorId)
            ->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    public function findOwned(int $id, int $authorId): ?array
    {
        return $this->where('id', $id)
            ->where('author_id', $authorId)
            ->first();
    }
}
