<?php

namespace App\Controllers\Admin;

use App\Models\ProgramModel;
use App\Services\SlugService;
use App\Services\UploadService;
use Config\Services;

class ProgramController extends BaseAdminController
{
    public function index(): string
    {
        return $this->view('programs/index', [
            'metaTitle' => 'Kelola Program',
            'items' => (new ProgramModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function new(): string
    {
        return $this->view('programs/form', ['metaTitle' => 'Tambah Program', 'item' => null]);
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new ProgramModel();
        $slug = (new SlugService())->uniqueSlug($model, (string) $this->request->getPost('title'));
        $image = (new UploadService())->upload(
            $this->request->getFile('image'),
            'programs',
            ['image/jpeg', 'image/png', 'image/webp'],
            2048
        );

        $model->insert([
            'title' => $this->request->getPost('title'),
            'slug' => $slug,
            'summary' => $this->request->getPost('summary'),
            'description' => $this->request->getPost('description'),
            'image' => $image,
            'card_badge' => $this->request->getPost('card_badge'),
            'is_published' => (int) $this->request->getPost('is_published'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Services::cache()->delete('home_payload_v2');

        return redirect()->to('/admin/programs')->with('success', 'Program berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        return $this->view('programs/form', [
            'metaTitle' => 'Edit Program',
            'item' => (new ProgramModel())->find($id),
        ]);
    }

    public function update(int $id)
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new ProgramModel();
        $item = $model->find($id);
        if (! $item) {
            return redirect()->to('/admin/programs')->with('error', 'Data tidak ditemukan.');
        }

        $slug = (new SlugService())->uniqueSlug($model, (string) $this->request->getPost('title'), 'slug', $id);
        $image = (new UploadService())->upload(
            $this->request->getFile('image'),
            'programs',
            ['image/jpeg', 'image/png', 'image/webp'],
            2048
        );

        $model->update($id, [
            'title' => $this->request->getPost('title'),
            'slug' => $slug,
            'summary' => $this->request->getPost('summary'),
            'description' => $this->request->getPost('description'),
            'image' => $image ?: $item['image'],
            'card_badge' => $this->request->getPost('card_badge'),
            'is_published' => (int) $this->request->getPost('is_published'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Services::cache()->delete('home_payload_v2');

        return redirect()->to('/admin/programs')->with('success', 'Program berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        (new ProgramModel())->delete($id);
        Services::cache()->delete('home_payload_v2');

        return redirect()->to('/admin/programs')->with('success', 'Program dihapus.');
    }

    private function rules(): array
    {
        return [
            'title' => 'required|min_length[3]|max_length[180]',
            'summary' => 'permit_empty|max_length[1000]',
            'card_badge' => 'permit_empty|max_length[80]',
            'description' => 'permit_empty',
            'is_published' => 'required|in_list[0,1]',
        ];
    }
}
