<?php

namespace App\Controllers;

use App\Models\ContactMessageModel;
use App\Models\SettingModel;

class ContactController extends BaseController
{
    public function index(): string
    {
        return view('pages/contact', [
            'settings' => (new SettingModel())->first() ?? [],
            'metaTitle' => 'Hubungi Kami - Yayasan Fajar',
        ]);
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[120]',
            'email' => 'required|valid_email|max_length[120]',
            'subject' => 'required|min_length[3]|max_length[200]',
            'message' => 'required|min_length[10]|max_length[5000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new ContactMessageModel())->insert([
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'subject' => $this->request->getPost('subject'),
            'message' => $this->request->getPost('message'),
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/kontak')->with('success', 'Pesan Anda telah terkirim. Tim kami akan menghubungi Anda kembali.');
    }
}
