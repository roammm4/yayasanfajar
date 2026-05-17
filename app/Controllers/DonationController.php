<?php

namespace App\Controllers;

use App\Models\DonationModel;
use App\Models\SettingModel;

class DonationController extends BaseController
{
    public function index(): string
    {
        helper('donation');

        $selectedProgram = trim((string) $this->request->getGet('program'));

        return view('pages/donation', [
            'settings' => (new SettingModel())->first() ?? [],
            'donationCampaigns' => donation_active_campaigns(),
            'selectedProgram' => $selectedProgram,
            'metaTitle' => 'Donasi - Yayasan Fajar',
        ]);
    }

    public function store()
    {
        helper('donation');

        $rules = [
            'amount' => 'required|decimal|greater_than_equal_to[10000]',
            'payment_method' => 'required|in_list[bank,ewallet,qris]',
            'program_slug' => 'permit_empty|max_length[120]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $amount = (float) $this->request->getPost('amount');
        $programSlug = trim((string) $this->request->getPost('program_slug'));

        (new DonationModel())->insert([
            'name' => 'Donatur',
            'email' => null,
            'phone' => null,
            'amount' => $amount,
            'message' => $programSlug !== '' ? 'Program: ' . $programSlug : null,
            'payment_method' => $this->request->getPost('payment_method'),
            'program_slug' => $programSlug !== '' ? $programSlug : null,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/donasi')->with(
            'success',
            'Terima kasih! Donasi ' . format_rupiah($amount) . ' telah tercatat. Silakan selesaikan pembayaran sesuai metode yang dipilih.'
        );
    }
}
