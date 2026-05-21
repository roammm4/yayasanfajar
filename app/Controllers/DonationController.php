<?php

namespace App\Controllers;

use App\Models\DonationModel;
use App\Models\SettingModel;

class DonationController extends BaseController
{
    public function index(): string
    {
        helper('donation');

        return view('pages/donation', [
            'settings' => (new SettingModel())->first() ?? [],
            'metaTitle' => 'Donasi - Yayasan Fajar',
        ]);
    }

    public function store()
    {
        helper('donation');

        $rules = [
            'payment_method' => 'required|in_list[bank,qris]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $method = (string) $this->request->getPost('payment_method');

        (new DonationModel())->insert([
            'name' => 'Donatur',
            'email' => null,
            'phone' => null,
            'amount' => 0,
            'message' => 'Donasi via ' . strtoupper($method),
            'payment_method' => $method,
            'program_slug' => null,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/donasi')->with(
            'success',
            'Terima kasih! Permintaan donasi Anda telah tercatat. Silakan selesaikan pembayaran sesuai metode yang dipilih.'
        );
    }
}
