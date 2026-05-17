<?php

if (! function_exists('format_rupiah')) {
    function format_rupiah(float|int|string $amount, bool $short = false): string
    {
        $value = (float) $amount;

        if ($short) {
            if ($value >= 1_000_000_000) {
                return 'Rp ' . rtrim(rtrim(number_format($value / 1_000_000_000, 1, ',', '.'), '0'), ',') . 'M';
            }
            if ($value >= 1_000_000) {
                return 'Rp ' . rtrim(rtrim(number_format($value / 1_000_000, 1, ',', '.'), '0'), ',') . 'jt';
            }
            if ($value >= 1_000) {
                return 'Rp ' . rtrim(rtrim(number_format($value / 1_000, 0, ',', '.'), '0'), ',') . 'rb';
            }
        }

        return 'Rp ' . number_format($value, 0, ',', '.');
    }
}

if (! function_exists('donation_preset_amounts')) {
    /**
     * @return array<int, array{value: int, label: string}>
     */
    function donation_preset_amounts(): array
    {
        return [
            ['value' => 50_000, 'label' => '50rb'],
            ['value' => 100_000, 'label' => '100rb'],
            ['value' => 250_000, 'label' => '250rb'],
            ['value' => 500_000, 'label' => '500rb'],
            ['value' => 1_000_000, 'label' => '1jt'],
        ];
    }
}

if (! function_exists('donation_active_campaigns')) {
    /**
     * @return list<array<string, mixed>>
     */
    function donation_active_campaigns(): array
    {
        return [
            [
                'title' => 'Beasiswa Fajar 2026',
                'slug' => 'beasiswa-fajar-2026',
                'raised' => 312_500_000,
                'goal' => 500_000_000,
                'donors' => 842,
                'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'title' => 'Renovasi Masjid Pelosok',
                'slug' => 'renovasi-masjid-pelosok',
                'raised' => 178_000_000,
                'goal' => 250_000_000,
                'donors' => 421,
                'image' => 'https://images.unsplash.com/photo-1564760055775-d63b17a55c44?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'title' => 'Tanggap Bencana Sumatera',
                'slug' => 'tanggap-bencana-sumatera',
                'raised' => 240_000_000,
                'goal' => 300_000_000,
                'donors' => 1208,
                'image' => 'https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?auto=format&fit=crop&w=600&q=80',
            ],
        ];
    }
}

if (! function_exists('donation_progress_percent')) {
    function donation_progress_percent(float|int $raised, float|int $goal): float
    {
        if ($goal <= 0) {
            return 0.0;
        }

        return min(100.0, round(((float) $raised / (float) $goal) * 100, 1));
    }
}
