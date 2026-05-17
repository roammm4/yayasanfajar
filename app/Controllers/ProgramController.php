<?php

namespace App\Controllers;

use App\Models\ProgramModel;
use App\Models\SettingModel;
use App\Models\TestimonialModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProgramController extends BaseController
{
    public function index(): string
    {
        $programs = (new ProgramModel())
            ->where('is_published', 1)
            ->orderBy('id', 'ASC')
            ->findAll();

        return view('pages/programs', [
            'programs' => $programs,
            'testimonials' => (new TestimonialModel())
                ->where('is_published', 1)
                ->orderBy('sort_order', 'ASC')
                ->orderBy('id', 'ASC')
                ->findAll(4),
            'stats' => [
                'program_count' => count($programs),
            ],
            'settings' => (new SettingModel())->first() ?? [],
            'metaTitle' => 'Program & Kegiatan - Yayasan Fajar',
        ]);
    }

    public function show(string $slug): string
    {
        $program = (new ProgramModel())
            ->where('slug', $slug)
            ->where('is_published', 1)
            ->first();

        if (! $program) {
            throw PageNotFoundException::forPageNotFound('Program tidak ditemukan.');
        }

        return view('pages/program_detail', [
            'program' => $program,
            'settings' => (new SettingModel())->first() ?? [],
            'metaTitle' => $program['title'] . ' - Yayasan Fajar',
        ]);
    }
}
