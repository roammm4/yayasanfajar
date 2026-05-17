<?php

namespace App\Controllers\Admin;

use App\Models\LegalDocModel;
use App\Services\UploadService;

class LegalDocController extends BaseAdminController
{
    public function index(): string
    {
        return $this->view('legal_docs/index', [
            'metaTitle' => 'Legalitas',
            'items' => (new LegalDocModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function new(): string
    {
        return $this->view('legal_docs/form', ['metaTitle' => 'Tambah Dokumen Legal']);
    }

    public function create()
    {
        $rules = [
            'title' => 'required|min_length[3]|max_length[180]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $filePath = (new UploadService())->upload(
            $this->request->getFile('file'),
            'legal_docs',
            ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'],
            4096
        );

        if (! $filePath) {
            return redirect()->back()->withInput()->with('error', 'File tidak valid atau terlalu besar.');
        }

        (new LegalDocModel())->insert([
            'title' => $this->request->getPost('title'),
            'file_path' => $filePath,
            'file_type' => $this->request->getFile('file')->getMimeType(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/legal-docs')->with('success', 'Dokumen legal berhasil diunggah.');
    }

    public function delete(int $id)
    {
        (new LegalDocModel())->delete($id);
        return redirect()->to('/admin/legal-docs')->with('success', 'Dokumen dihapus.');
    }
}
