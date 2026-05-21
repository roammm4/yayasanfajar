<?php
helper('donation');

$s = $settings ?? [];
$defaultMethod = old('payment_method', 'qris');
if (! in_array($defaultMethod, ['bank', 'qris'], true)) {
    $defaultMethod = 'qris';
}

$transparencyPercent = trim((string) ($s['donation_sidebar_percent'] ?? '')) !== '' ? trim((string) $s['donation_sidebar_percent']) : '100%';
$transparencyText = trim((string) ($s['donation_sidebar_text'] ?? '')) !== '' ? trim((string) $s['donation_sidebar_text']) : '95% dana langsung tersalurkan ke program.';

$qrisImage = trim((string) ($s['donation_qris_image_url'] ?? ''));
$qrisPayload = rawurlencode('00020101021126580014ID.CO.QRIS.WWW011893600914081234567890152040000530336054031005802ID5913YAYASAN FAJAR6007JAKARTA61051234562070703A036304');
if ($qrisImage === '') {
    $qrisImage = 'https://api.qrserver.com/v1/create-qr-code/?size=240x240&data=' . $qrisPayload;
}
?>
<section class="yf-donation-main pb-16 md:pb-20 lg:pb-24">
    <div class="mx-auto w-full max-w-3xl px-5 sm:px-8 lg:px-10">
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

        <form
            id="yf-donation-form"
            action="<?= site_url('/donasi') ?>"
            method="post"
            class="yf-donation-form-card mx-auto rounded-[1.75rem] bg-white p-6 shadow-lg shadow-orange-100/25 ring-1 ring-orange-100/50 md:rounded-[2rem] md:p-8 lg:p-10"
            data-qris-download="<?= esc($qrisImage) ?>"
        >
            <?= csrf_field() ?>

            <div class="yf-donation-transparency">
                <div class="yf-donation-transparency-visual" aria-hidden="true">
                    <div class="yf-donation-transparency-ring">
                        <span class="yf-donation-transparency-value"><?= esc($transparencyPercent) ?></span>
                        <span class="yf-donation-transparency-label">Transparansi</span>
                    </div>
                    <div class="yf-donation-transparency-bars">
                        <span style="--h:100%"></span>
                        <span style="--h:95%"></span>
                        <span style="--h:88%"></span>
                        <span style="--h:92%"></span>
                    </div>
                </div>
                <div class="yf-donation-transparency-copy">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-orange-500">Kepercayaan donatur</p>
                    <p class="mt-2 text-2xl font-extrabold text-slate-900 md:text-3xl">Transparansi <?= esc($transparencyPercent) ?></p>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 md:text-base"><?= esc($transparencyText) ?></p>
                    <p class="mt-3 text-xs text-slate-500">Setiap donasi tercatat dan dapat dilacak melalui laporan program yayasan.</p>
                </div>
            </div>

            <div class="mt-8">
                <h2 class="text-lg font-extrabold text-slate-900 md:text-xl">Salurkan Kepedulian Anda Melalui :</h2>
                <p class="mt-1 text-sm text-slate-500">Pilih metode, lalu selesaikan donasi dengan nominal sesuai keikhlasan Anda.</p>
                <div class="mt-4 grid gap-3 sm:grid-cols-2" role="radiogroup" aria-label="Metode pembayaran">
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
                <span data-donation-submit-label>Konfirmasi Donasi Saya</span>
            </button>
            <p class="mt-4 flex items-center justify-center gap-2 text-center text-xs text-slate-500 md:text-sm">
                <svg class="h-4 w-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                Transaksi aman & laporan terbuka
            </p>
        </form>
    </div>
</section>
