<?php

namespace App\Controllers\Admin;

use App\Models\ArticleModel;
use App\Services\SlugService;
use App\Services\UploadService;

class ArticleController extends BaseAdminController
{
    public function index(): string
    {
        return $this->view('articles/index', [
            'metaTitle' => 'Kelola Artikel',
            'items' => (new ArticleModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function new(): string
    {
        return $this->view('articles/form', ['metaTitle' => 'Tambah Artikel', 'item' => null]);
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new ArticleModel();
        $slug = (new SlugService())->uniqueSlug($model, (string) $this->request->getPost('title'));
        $thumbnail = (new UploadService())->upload(
            $this->request->getFile('thumbnail'),
            'articles',
            ['image/jpeg', 'image/png', 'image/webp'],
            2048
        );

        $isFeatured = $this->request->getPost('is_featured') ? 1 : 0;
        if ($isFeatured) {
            $model->set('is_featured', 0)->update();
        }

        $model->insert([
            'title' => $this->request->getPost('title'),
            'slug' => $slug,
            'excerpt' => $this->request->getPost('excerpt'),
            'content' => $this->request->getPost('content'),
            'thumbnail' => $thumbnail,
            'category' => $this->request->getPost('category'),
            'author' => $this->request->getPost('author'),
            'is_featured' => $isFeatured,
            'is_published' => (int) $this->request->getPost('is_published'),
            'published_at' => $this->request->getPost('is_published') ? date('Y-m-d H:i:s') : null,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->redirectBack('/admin/articles')->with('success', 'Artikel ditambahkan.');
    }

    public function featured(): string
    {
        $model = new ArticleModel();
        $current = $model->where('is_published', 1)->where('is_featured', 1)->first();

        return $this->view('articles/featured', [
            'metaTitle' => 'Pilih Artikel Featured',
            'currentId' => $current ? (int) $current['id'] : 0,
            'items' => $model->where('is_published', 1)->orderBy('published_at', 'DESC')->findAll(),
        ]);
    }

    public function setFeatured()
    {
        $articleId = (int) $this->request->getPost('article_id');
        $model = new ArticleModel();
        $article = $model->where('id', $articleId)->where('is_published', 1)->first();

        if (! $article) {
            return $this->redirectBack('/artikel')->with('error', 'Artikel tidak ditemukan atau belum dipublish.');
        }

        $model->set(['is_featured' => 0])->update();
        $model->update($articleId, ['is_featured' => 1, 'updated_at' => date('Y-m-d H:i:s')]);

        return $this->redirectBack('/artikel')->with('success', 'Artikel featured diperbarui.');
    }

    public function edit(int $id): string
    {
        return $this->view('articles/form', [
            'metaTitle' => 'Edit Artikel',
            'item' => (new ArticleModel())->find($id),
        ]);
    }

    public function update(int $id)
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new ArticleModel();
        $item = $model->find($id);
        if (! $item) {
            return $this->redirectBack('/admin/articles')->with('error', 'Data tidak ditemukan.');
        }

        $slug = (new SlugService())->uniqueSlug($model, (string) $this->request->getPost('title'), 'slug', $id);
        $thumbnail = (new UploadService())->upload(
            $this->request->getFile('thumbnail'),
            'articles',
            ['image/jpeg', 'image/png', 'image/webp'],
            2048
        );

        $isPublished = (int) $this->request->getPost('is_published');
        $isFeatured = $this->request->getPost('is_featured') ? 1 : 0;
        if ($isFeatured) {
            $model->where('id !=', $id)->set(['is_featured' => 0])->update();
        }

        $model->update($id, [
            'title' => $this->request->getPost('title'),
            'slug' => $slug,
            'excerpt' => $this->request->getPost('excerpt'),
            'content' => $this->request->getPost('content'),
            'thumbnail' => $thumbnail ?: $item['thumbnail'],
            'category' => $this->request->getPost('category'),
            'author' => $this->request->getPost('author'),
            'is_featured' => $isFeatured,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($item['published_at'] ?: date('Y-m-d H:i:s')) : null,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->redirectBack('/admin/articles')->with('success', 'Artikel diperbarui.');
    }

    public function delete(int $id)
    {
        (new ArticleModel())->delete($id);
        return $this->redirectBack('/admin/articles')->with('success', 'Artikel dihapus.');
    }

    private function rules(): array
    {
        return [
            'title' => 'required|min_length[3]|max_length[180]',
            'excerpt' => 'permit_empty|max_length[1000]',
            'content' => 'required',
            'is_published' => 'required|in_list[0,1]',
            'category' => 'permit_empty|max_length[80]',
            'author' => 'permit_empty|max_length[120]',
            'is_featured' => 'permit_empty|in_list[0,1]',
        ];
    }
}
