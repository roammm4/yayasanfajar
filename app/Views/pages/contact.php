<?php
$s = $settings ?? [];

$kicker = trim((string) ($s['contact_kicker'] ?? '')) !== '' ? trim((string) $s['contact_kicker']) : 'HUBUNGI KAMI';
$headline = trim((string) ($s['contact_headline'] ?? '')) !== '' ? trim((string) $s['contact_headline']) : 'Mari berbincang & berbagi';
$highlight = trim((string) ($s['contact_highlight'] ?? '')) !== '' ? trim((string) $s['contact_highlight']) : 'kebaikan.';
$lead = trim((string) ($s['contact_lead'] ?? '')) !== '' ? trim((string) $s['contact_lead']) : 'Tim kami siap merespon pertanyaan, kerja sama, atau permohonan bantuan Anda dalam 1×24 jam.';

$address = trim((string) ($s['contact_address'] ?? '')) !== '' ? trim((string) $s['contact_address']) : 'Jl. Harapan No. 17, Jakarta Selatan, Indonesia';
$email = trim((string) ($s['contact_email'] ?? '')) !== '' ? trim((string) $s['contact_email']) : 'halo@yayasanfajar.org';

$waRaw = trim((string) ($s['contact_wa'] ?? '6281234567890'));
$waDigits = preg_replace('/\D/', '', $waRaw);
$waDisplay = $waDigits;
if (strlen($waDigits) >= 10 && str_starts_with($waDigits, '62')) {
    $waDisplay = '+62 ' . substr($waDigits, 2, 3) . '-' . substr($waDigits, 5, 4) . '-' . substr($waDigits, 9);
} elseif ($waDigits !== '') {
    $waDisplay = '+' . $waDigits;
}
$waLink = $waDigits !== '' ? 'https://wa.me/' . $waDigits : '#';

$mapEmbed = trim((string) ($s['contact_map_embed_url'] ?? ''));
if ($mapEmbed === '') {
    $mapQuery = rawurlencode($address);
    $mapEmbed = 'https://maps.google.com/maps?q=' . $mapQuery . '&hl=id&z=14&output=embed';
}
?>
<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section id="kontak" class="yf-contact-section scroll-mt-24 pt-28 pb-16 md:pb-20 lg:pb-24">
    <div class="mx-auto w-full max-w-[90rem] px-5 sm:px-8 lg:px-10 xl:px-14">
        <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)] lg:gap-12 xl:gap-16">
            <div class="min-w-0">
                <p class="text-xs font-bold uppercase tracking-[0.28em] text-red-500 md:text-sm"><?= esc($kicker) ?></p>
                <h1 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight text-slate-900 md:text-4xl lg:text-[2.65rem]">
                    <?= esc($headline) ?>
                    <span class="text-orange-500"><?= esc($highlight) ?></span>
                </h1>
                <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-600 md:text-lg">
                    <?= esc($lead) ?>
                </p>

                <div class="mt-8 space-y-4">
                    <div class="yf-admin-edit-row flex items-center gap-4 rounded-2xl border border-slate-200/90 bg-white px-4 py-4 shadow-sm md:px-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-orange-500 to-amber-400 text-white shadow-md">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </span>
                        <p class="text-sm font-medium leading-snug text-slate-800 md:text-base"><?= esc($address) ?></p>
                        <?= admin_field_edit(['target' => 'contact_address', 'label' => 'Edit alamat']) ?>
                    </div>

                    <div class="yf-admin-edit-row flex items-center gap-4 rounded-2xl border border-slate-200/90 bg-white px-4 py-4 shadow-sm md:px-5">
                        <a href="<?= esc($waLink) ?>" target="_blank" rel="noopener noreferrer" class="flex min-w-0 flex-1 items-center gap-4 transition hover:opacity-90">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-orange-500 to-amber-400 text-white shadow-md">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </span>
                        <p class="text-sm font-medium leading-snug text-slate-800 md:text-base"><?= esc($waDisplay) ?> <span class="text-slate-500">(WhatsApp)</span></p>
                        </a>
                        <?= admin_field_edit(['target' => 'contact_phone', 'label' => 'Edit telepon']) ?>
                    </div>

                    <div class="yf-admin-edit-row flex items-center gap-4 rounded-2xl border border-slate-200/90 bg-white px-4 py-4 shadow-sm md:px-5">
                        <a href="mailto:<?= esc($email) ?>" class="flex min-w-0 flex-1 items-center gap-4 transition hover:opacity-90">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-orange-500 to-amber-400 text-white shadow-md">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </span>
                        <p class="text-sm font-medium leading-snug text-slate-800 md:text-base"><?= esc($email) ?></p>
                        </a>
                        <?= admin_field_edit(['target' => 'contact_email', 'label' => 'Edit email']) ?>
                    </div>
                </div>

                <div class="yf-admin-edit-row mt-6 overflow-hidden rounded-2xl border border-slate-200/90 shadow-sm">
                    <?= admin_field_edit(['target' => 'contact_map', 'label' => 'Edit lokasi', 'class' => 'top-3']) ?>
                    <iframe
                        title="Peta lokasi Yayasan Fajar"
                        src="<?= esc($mapEmbed) ?>"
                        class="h-[260px] w-full border-0 md:h-[300px]"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    ></iframe>
                </div>
            </div>

            <div class="min-w-0">
                <div class="rounded-[2rem] border border-orange-100/60 bg-white p-6 shadow-lg shadow-orange-100/30 md:p-8 lg:p-10">
                    <h2 class="text-2xl font-extrabold text-slate-900 md:text-3xl">Kirim pesan</h2>
                    <p class="mt-2 text-sm text-slate-500 md:text-base">Isi formulir, kami akan menghubungi Anda kembali.</p>

                    <?php if (session('success')): ?>
                        <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="alert">
                            <?= esc(session('success')) ?>
                        </div>
                    <?php endif; ?>

                    <?php if (session('errors')): ?>
                        <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                            <ul class="list-inside list-disc space-y-1">
                                <?php foreach ((array) session('errors') as $error): ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?= site_url('/kontak') ?>" method="post" class="mt-6 space-y-4">
                        <?= csrf_field() ?>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="contact-name" class="sr-only">Nama lengkap</label>
                                <input id="contact-name" name="name" type="text" required placeholder="Nama lengkap" value="<?= old('name') ?>" class="yf-contact-input w-full">
                            </div>
                            <div>
                                <label for="contact-email" class="sr-only">Email</label>
                                <input id="contact-email" name="email" type="email" required placeholder="Email" value="<?= old('email') ?>" class="yf-contact-input w-full">
                            </div>
                        </div>
                        <div>
                            <label for="contact-subject" class="sr-only">Subjek</label>
                            <input id="contact-subject" name="subject" type="text" required placeholder="Subjek" value="<?= old('subject') ?>" class="yf-contact-input w-full">
                        </div>
                        <div>
                            <label for="contact-message" class="sr-only">Pesan</label>
                            <textarea id="contact-message" name="message" rows="6" required placeholder="Tulis pesan Anda..." class="yf-contact-input w-full resize-y"><?= old('message') ?></textarea>
                        </div>
                        <button type="submit" class="yf-btn-donate-gradient inline-flex w-full items-center justify-center gap-2 rounded-full px-6 py-4 text-sm font-bold md:text-base">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-9zm0 0v8"/></svg>
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
