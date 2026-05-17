<?php
helper('donation');

$s = $settings ?? [];
$campaigns = $donationCampaigns ?? donation_active_campaigns();
$presets = donation_preset_amounts();
$selectedProgram = old('program_slug', $selectedProgram ?? '');
$defaultAmount = (int) old('amount', 50_000);
if ($defaultAmount <= 0) {
    $defaultAmount = 50_000;
}
$defaultMethod = old('payment_method', 'qris');

$sidebarImage = trim((string) ($s['donation_sidebar_image_url'] ?? ''));
if ($sidebarImage === '') {
    $sidebarImage = 'https://images.unsplash.com/photo-1416879595882-3373a0480b28?auto=format&fit=crop&w=900&q=85';
}
$sidebarPercent = trim((string) ($s['donation_sidebar_percent'] ?? '')) !== '' ? trim((string) $s['donation_sidebar_percent']) : '100%';
$sidebarText = trim((string) ($s['donation_sidebar_text'] ?? '')) !== '' ? trim((string) $s['donation_sidebar_text']) : '95% dana tersalurkan langsung ke program.';

$qrisImage = trim((string) ($s['donation_qris_image_url'] ?? ''));
$qrisPayload = rawurlencode('00020101021126580014ID.CO.QRIS.WWW011893600914081234567890152040000530336054031005802ID5913YAYASAN FAJAR6007JAKARTA61051234562070703A036304');
if ($qrisImage === '') {
    $qrisImage = 'https://api.qrserver.com/v1/create-qr-code/?size=240x240&data=' . $qrisPayload;
}
?>
<section class="yf-donation-main pb-16 md:pb-20 lg:pb-24">
    <div class="mx-auto w-full max-w-[90rem] px-5 sm:px-8 lg:px-10 xl:px-14">
        <?php if (session('success')): ?>
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800" role="alert">
                <?= esc(session('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session('errors')): ?>
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700" role="alert">
                <ul class="list-inside list-disc space-y-1">
                    <?php foreach ((array) session('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="grid gap-8 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)] lg:gap-10 xl:gap-12">
            <div class="min-w-0">
                <form
                    id="yf-donation-form"
                    action="<?= site_url('/donasi') ?>"
                    method="post"
                    class="yf-donation-form-card rounded-[1.75rem] bg-white p-6 shadow-lg shadow-orange-100/25 ring-1 ring-orange-100/50 md:rounded-[2rem] md:p-8 lg:p-10"
                    data-qris-download="<?= esc($qrisImage) ?>"
                >
                    <?= csrf_field() ?>
                    <input type="hidden" name="program_slug" id="donation-program-slug" value="<?= esc($selectedProgram) ?>">

                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900 md:text-xl">Pilih Nominal Donasi</h2>
                        <div class="mt-4 flex flex-wrap gap-2.5" role="group" aria-label="Nominal donasi">
                            <?php foreach ($presets as $preset):
                                $isActive = $defaultAmount === $preset['value'];
                            ?>
                                <button
                                    type="button"
                                    class="yf-donation-preset <?= $isActive ? 'is-active' : '' ?>"
                                    data-amount="<?= (int) $preset['value'] ?>"
                                ><?= esc($preset['label']) ?></button>
                            <?php endforeach; ?>
                        </div>
                        <label for="donation-custom-amount" class="mt-5 block text-sm font-semibold text-slate-700">Atau nominal lain</label>
                        <div class="relative mt-2">
                            <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm font-semibold text-slate-400">Rp</span>
                            <input
                                id="donation-custom-amount"
                                name="amount"
                                type="number"
                                min="10000"
                                step="1000"
                                inputmode="numeric"
                                class="yf-donation-input w-full pl-12"
                                value="<?= esc((string) $defaultAmount) ?>"
                                placeholder="100000"
                            >
                        </div>
                    </div>

                    <div class="mt-8">
                        <h2 class="text-lg font-extrabold text-slate-900 md:text-xl">Metode Pembayaran</h2>
                        <div class="mt-4 grid gap-3 sm:grid-cols-3" role="radiogroup" aria-label="Metode pembayaran">
                            <label class="yf-donation-pay-option <?= $defaultMethod === 'bank' ? 'is-active' : '' ?>">
                                <input type="radio" name="payment_method" value="bank" class="sr-only" <?= $defaultMethod === 'bank' ? 'checked' : '' ?>>
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M5 6h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z"/></svg>
                                </span>
                                <span>
                                    <span class="block font-bold text-slate-900">Transfer Bank</span>
                                    <span class="mt-0.5 block text-xs text-slate-500">BCA, Mandiri, BSI</span>
                                </span>
                            </label>
                            <label class="yf-donation-pay-option <?= $defaultMethod === 'ewallet' ? 'is-active' : '' ?>">
                                <input type="radio" name="payment_method" value="ewallet" class="sr-only" <?= $defaultMethod === 'ewallet' ? 'checked' : '' ?>>
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                </span>
                                <span>
                                    <span class="block font-bold text-slate-900">E-Wallet</span>
                                    <span class="mt-0.5 block text-xs text-slate-500">GoPay, OVO, Dana</span>
                                </span>
                            </label>
                            <label class="yf-donation-pay-option <?= $defaultMethod === 'qris' ? 'is-active' : '' ?>">
                                <input type="radio" name="payment_method" value="qris" class="sr-only" <?= $defaultMethod === 'qris' ? 'checked' : '' ?>>
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18v8a2 2 0 01-2 2H5a2 2 0 01-2-2v-8m16 0V8a2 2 0 00-2-2H7a2 2 0 00-2 2v2m16 0H3"/></svg>
                                </span>
                                <span>
                                    <span class="block font-bold text-slate-900">QRIS</span>
                                    <span class="mt-0.5 block text-xs text-slate-500">Semua aplikasi</span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="yf-donation-pay-panel mt-6 hidden rounded-2xl border border-slate-200 bg-slate-50 p-5" data-panel="bank">
                        <p class="text-sm font-bold text-slate-900">Rekening Yayasan Fajar</p>
                        <ul class="mt-3 space-y-2 text-sm text-slate-600">
                            <li><strong>BCA:</strong> 1234567890 a.n. Yayasan Fajar</li>
                            <li><strong>Mandiri:</strong> 9876543210 a.n. Yayasan Fajar</li>
                            <li><strong>BSI:</strong> 1122334455 a.n. Yayasan Fajar</li>
                        </ul>
                    </div>

                    <div class="yf-donation-pay-panel mt-6 hidden rounded-2xl border border-slate-200 bg-slate-50 p-5" data-panel="ewallet">
                        <p class="text-sm font-bold text-slate-900">E-Wallet Yayasan Fajar</p>
                        <ul class="mt-3 space-y-2 text-sm text-slate-600">
                            <li><strong>GoPay / OVO / DANA:</strong> 0812-3456-7890</li>
                            <li>Atas nama <strong>Yayasan Fajar</strong></li>
                        </ul>
                    </div>

                    <div class="yf-donation-pay-panel mt-6 rounded-2xl border border-red-100 bg-red-50/40 p-5 md:p-6" data-panel="qris">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="text-sm font-extrabold text-slate-900">Scan QRIS untuk Donasi</p>
                                <p class="mt-1 text-xs text-slate-600 md:text-sm">Scan kode di bawah ini menggunakan aplikasi GoPay, OVO, DANA, atau aplikasi bank Anda.</p>
                            </div>
                            <span class="rounded-lg bg-white px-2 py-1 text-[10px] font-bold uppercase tracking-wider text-red-500 ring-1 ring-red-100">QRIS</span>
                        </div>
                        <div class="mx-auto mt-5 max-w-[220px] rounded-2xl bg-white p-4 text-center shadow-sm ring-1 ring-slate-200/80">
                            <img id="donation-qris-image" src="<?= esc($qrisImage) ?>" alt="QRIS Yayasan Fajar" class="mx-auto h-[200px] w-[200px] object-contain" width="200" height="200">
                            <p class="mt-3 text-sm font-bold text-slate-900">Yayasan Fajar</p>
                            <p class="text-xs text-slate-500">Scan & bayar dengan semua aplikasi</p>
                        </div>
                        <a href="<?= esc($qrisImage) ?>" download="qris-yayasan-fajar.png" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-red-500 hover:text-red-600">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"/></svg>
                            Simpan gambar QRIS
                        </a>
                    </div>

                    <button type="submit" id="donation-submit-btn" class="yf-btn-donate-gradient mt-8 inline-flex w-full items-center justify-center gap-2 rounded-full px-6 py-4 text-base font-bold">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                        <span data-donation-submit-label>Donasi <?= esc(format_rupiah($defaultAmount)) ?> Sekarang</span>
                    </button>
                    <p class="mt-4 flex items-center justify-center gap-2 text-center text-xs text-slate-500 md:text-sm">
                        <svg class="h-4 w-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Transaksi aman & laporan terbuka
                    </p>
                </form>
            </div>

            <aside class="min-w-0 space-y-6">
                <div class="relative overflow-hidden rounded-[1.5rem] shadow-lg md:rounded-[1.75rem]">
                    <img src="<?= esc($sidebarImage) ?>" alt="" class="h-[220px] w-full object-cover md:h-[260px]" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/35 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-6 text-white">
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-orange-300">Transparansi</p>
                        <p class="mt-1 text-3xl font-extrabold md:text-4xl"><?= esc($sidebarPercent) ?></p>
                        <p class="mt-2 max-w-xs text-sm leading-relaxed text-white/90"><?= esc($sidebarText) ?></p>
                    </div>
                </div>

                <div class="rounded-[1.5rem] bg-white p-6 shadow-sm ring-1 ring-slate-200/70 md:rounded-[1.75rem] md:p-7">
                    <h2 class="text-lg font-extrabold text-slate-900 md:text-xl">Program Donasi Aktif</h2>
                    <div class="mt-5 space-y-4">
                        <?php foreach ($campaigns as $campaign):
                            $percent = donation_progress_percent($campaign['raised'], $campaign['goal']);
                        ?>
                            <button
                                type="button"
                                class="yf-donation-campaign w-full rounded-2xl border border-slate-200/80 p-4 text-left transition hover:border-orange-200 hover:bg-orange-50/40 <?= $selectedProgram === ($campaign['slug'] ?? '') ? 'is-active' : '' ?>"
                                data-program-slug="<?= esc($campaign['slug'] ?? '') ?>"
                                data-program-title="<?= esc($campaign['title'] ?? '') ?>"
                            >
                                <p class="font-bold text-slate-900"><?= esc($campaign['title'] ?? '') ?></p>
                                <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100">
                                    <span class="block h-full rounded-full bg-gradient-to-r from-orange-500 to-amber-400" style="width: <?= esc((string) $percent) ?>%"></span>
                                </div>
                                <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 md:text-sm">
                                    <span><?= esc(format_rupiah($campaign['raised'])) ?> / <?= esc(format_rupiah($campaign['goal'])) ?></span>
                                    <span><?= esc((string) ($campaign['donors'] ?? 0)) ?> donatur</span>
                                </div>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>
