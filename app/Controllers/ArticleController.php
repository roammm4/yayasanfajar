<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\SettingModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ArticleController extends BaseController
{
    public function index(): string
    {
        helper('article');

        $activeCategory = trim((string) $this->request->getGet('kategori'));
        $categoryLabel = $activeCategory !== '' ? article_category_label_from_slug($activeCategory) : null;

        if ($activeCategory !== '' && $categoryLabel === null) {
            $activeCategory = '';
            $categoryLabel = null;
        }

        // Instance terpisah: kondisi builder tidak boleh menempel dari query featured.
        $featuredArticle = (new ArticleModel())
            ->where('is_published', 1)
            ->where('is_featured', 1)
            ->orderBy('published_at', 'DESC')
            ->first();

        $listModel = new ArticleModel();
        $listQuery = $listModel->where('is_published', 1);

        if ($featuredArticle) {
            $listQuery->where('id !=', (int) $featuredArticle['id']);
        }
        if ($categoryLabel !== null) {
            $listQuery->where('category', $categoryLabel);
        }

        $articleItems = $listQuery
            ->orderBy('published_at', 'DESC')
            ->paginate(9);

        return view('pages/articles', [
            'featuredArticle' => $featuredArticle,
            'articleItems' => $articleItems,
            'pager' => $listModel->pager,
            'activeCategory' => $activeCategory,
            'categoryFilters' => article_category_filters(),
            'settings' => (new SettingModel())->first() ?? [],
            'metaTitle' => 'Artikel - Yayasan Fajar',
        ]);
    }

    public function show(string $slug): string
    {
        helper('article');

        $article = (new ArticleModel())
            ->where('slug', $slug)
            ->where('is_published', 1)
            ->first();

        if (! $article) {
            throw PageNotFoundException::forPageNotFound('Artikel tidak ditemukan.');
        }

        $relatedArticles = article_fetch_random_related((int) $article['id'], 3);

        return view('pages/article_detail', [
            'article' => $article,
            'relatedArticles' => $relatedArticles,
            'settings' => (new SettingModel())->first() ?? [],
            'metaTitle' => $article['title'] . ' - Yayasan Fajar',
        ]);
    }
}
