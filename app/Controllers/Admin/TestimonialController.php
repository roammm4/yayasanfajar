<?php

namespace App\Controllers\Admin;

use App\Models\TestimonialModel;
use App\Services\UploadService;
use Config\Services;

class TestimonialController extends BaseAdminController
{
    public function index(): string
    {
        return $this->view('testimonials/index', [
            'metaTitle' => 'Kelola Testimoni',
            'items' => (new TestimonialModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function new(): string
    {
        return $this->view('testimonials/form', ['metaTitle' => 'Tambah Testimoni', 'item' => null]);
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $photo = (new UploadService())->upload(
            $this->request->getFile('photo'),
            'testimonials',
            ['image/jpeg', 'image/png', 'image/webp'],
            1024
        );

        (new TestimonialModel())->insert([
            'name' => $this->request->getPost('name'),
            'photo' => $photo,
            'role' => $this->request->getPost('role'),
            'slide_image' => $this->request->getPost('slide_image'),
            'avatar_color' => $this->request->getPost('avatar_color'),
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'content' => $this->request->getPost('content'),
            'is_published' => (int) $this->request->getPost('is_published'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Services::cache()->delete('home_payload_v3');

        return redirect()->to('/admin/testimonials')->with('success', 'Testimoni ditambahkan.');
    }

    public function edit(int $id): string
    {
        return $this->view('testimonials/form', [
            'metaTitle' => 'Edit Testimoni',
            'item' => (new TestimonialModel())->find($id),
        ]);
    }

    public function update(int $id)
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new TestimonialModel();
        $item = $model->find($id);
        if (! $item) {
            return redirect()->to('/admin/testimonials')->with('error', 'Data tidak ditemukan.');
        }

        $photo = (new UploadService())->upload(
            $this->request->getFile('photo'),
            'testimonials',
            ['image/jpeg', 'image/png', 'image/webp'],
            1024
        );

        $model->update($id, [
            'name' => $this->request->getPost('name'),
            'photo' => $photo ?: $item['photo'],
            'role' => $this->request->getPost('role'),
            'slide_image' => $this->request->getPost('slide_image'),
            'avatar_color' => $this->request->getPost('avatar_color'),
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'content' => $this->request->getPost('content'),
            'is_published' => (int) $this->request->getPost('is_published'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        Services::cache()->delete('home_payload_v3');

        return redirect()->to('/admin/testimonials')->with('success', 'Testimoni diperbarui.');
    }

    public function delete(int $id)
    {
        (new TestimonialModel())->delete($id);
        Services::cache()->delete('home_payload_v3');

        return redirect()->to('/admin/testimonials')->with('success', 'Testimoni dihapus.');
    }

    private function rules(): array
    {
        return [
            'name' => 'required|min_length[3]|max_length[120]',
            'role' => 'permit_empty|max_length[200]',
            'slide_image' => 'permit_empty|max_length[500]',
            'avatar_color' => 'permit_empty|in_list[emerald,red,orange,amber]',
            'sort_order' => 'permit_empty|integer',
            'content' => 'required|max_length[2000]',
            'is_published' => 'required|in_list[0,1]',
        ];
    }
}
