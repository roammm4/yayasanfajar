<?php
$s = $settings ?? [];

$waRaw = trim((string) ($s['contact_wa'] ?? '6281234567890'));
$waDigits = preg_replace('/\D/', '', $waRaw);
$waDisplay = $waDigits;
if (strlen($waDigits) >= 10 && str_starts_with($waDigits, '62')) {
    $waDisplay = '+62 ' . substr($waDigits, 2, 3) . '-' . substr($waDigits, 5, 4) . '-' . substr($waDigits, 9);
} elseif ($waDigits !== '') {
    $waDisplay = '+' . $waDigits;
}
$waLink = $waDigits !== '' ? 'https://wa.me/' . $waDigits . '?text=' . rawurlencode('Halo, saya ingin menghubungi Yayasan Fajar.') : '#';

$email = trim((string) ($s['contact_email'] ?? '')) !== '' ? trim((string) $s['contact_email']) : 'foundationfajar25@gmail.com';
$address = trim((string) ($s['contact_address'] ?? '')) !== '' ? trim((string) $s['contact_address']) : 'Jl. Harapan No. 17, Jakarta Selatan, Indonesia';

$mapEmbed = trim((string) ($s['contact_map_embed_url'] ?? ''));
if ($mapEmbed === '') {
    $mapEmbed = 'https://maps.google.com/maps?q=' . rawurlencode($address) . '&hl=id&z=14&output=embed';
}
$mapsLink = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($address);
?>
<div class="js-contact-carousel yf-contact-carousel mx-auto w-full max-w-xl" data-slide-count="3">
    <div class="yf-contact-carousel-viewport overflow-hidden">
        <div class="yf-contact-carousel-track js-contact-track">
            <!-- Slide 1: WhatsApp -->
            <article class="yf-contact-card yf-contact-carousel-slide" data-slide="0">
                <div class="yf-contact-card-icon yf-contact-card-icon--wa">
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 2H4a2 2 0 00-2 2v18l4-4h14a2 2 0 002-2V4a2 2 0 00-2-2zm0 14H6l-2 2V4h16v12z"/></svg>
                </div>
                <h2 class="yf-contact-card-title">
                    Butuh <span class="yf-contact-card-accent">Bantuan</span> atau <span class="yf-contact-card-accent">Konsultasi?</span>
                </h2>
                <p class="yf-contact-card-desc">
                    Tim Yayasan Fajar siap mendengarkan dan membantu Anda. Hubungi kami kapan saja untuk informasi program, kerjasama, atau permohonan bantuan.
                </p>
                <a href="<?= esc($waLink) ?>" target="_blank" rel="noopener noreferrer" class="yf-contact-card-cta yf-contact-card-cta--wa">
                    <svg class="h-5 w-5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.881 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Hubungi via WhatsApp
                </a>
                <div class="yf-contact-card-meta">
                    <div class="yf-contact-card-meta-item">
                        <span class="yf-contact-meta-icon yf-contact-meta-icon--teal">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <span>
                            <span class="block font-semibold text-slate-700">Senin – Sabtu</span>
                            <span class="block text-slate-500">08.00 – 17.00 WIB</span>
                        </span>
                    </div>
                    <div class="yf-contact-card-meta-item">
                        <span class="yf-contact-meta-icon yf-contact-meta-icon--red">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1l8 4v6c0 5-3.58 9.74-8 11-4.42-1.26-8-6-8-11V5l8-4zm-1 14l4-4-1.41-1.41L11 12.17 8.41 9.59 7 11l4 4z"/></svg>
                        </span>
                        <span>
                            <span class="block font-semibold text-slate-700">Respon Cepat</span>
                            <span class="block text-slate-500">Rata-rata &lt; 30 menit</span>
                        </span>
                    </div>
                </div>
                <?= admin_field_edit(['target' => 'contact_phone', 'label' => 'Edit WhatsApp', 'class' => 'top-3 right-3']) ?>
            </article>

            <!-- Slide 2: Email -->
            <article class="yf-contact-card yf-contact-carousel-slide" data-slide="1">
                <div class="yf-contact-card-icon yf-contact-card-icon--email">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <h2 class="yf-contact-card-title">
                    Butuh <span class="yf-contact-card-accent">Informasi</span> atau <span class="yf-contact-card-accent">Kerjasama?</span>
                </h2>
                <p class="yf-contact-card-desc">
                    Kirim email ke tim kami untuk proposal kerjasama, undangan acara, dokumentasi program, atau pertanyaan resmi lainnya.
                </p>
                <a href="mailto:<?= esc($email) ?>" class="yf-contact-card-cta yf-contact-card-cta--email">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <?= esc($email) ?>
                </a>
                <div class="yf-contact-card-meta">
                    <div class="yf-contact-card-meta-item">
                        <span class="yf-contact-meta-icon yf-contact-meta-icon--teal">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <span>
                            <span class="block font-semibold text-slate-700">Senin – Jumat</span>
                            <span class="block text-slate-500">09.00 – 16.00 WIB</span>
                        </span>
                    </div>
                    <div class="yf-contact-card-meta-item">
                        <span class="yf-contact-meta-icon yf-contact-meta-icon--red">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1l8 4v6c0 5-3.58 9.74-8 11-4.42-1.26-8-6-8-11V5l8-4zm-1 14l4-4-1.41-1.41L11 12.17 8.41 9.59 7 11l4 4z"/></svg>
                        </span>
                        <span>
                            <span class="block font-semibold text-slate-700">Balasan Email</span>
                            <span class="block text-slate-500">Maks. 1×24 jam</span>
                        </span>
                    </div>
                </div>
                <?= admin_field_edit(['target' => 'contact_email', 'label' => 'Edit email', 'class' => 'top-3 right-3']) ?>
            </article>

            <!-- Slide 3: Maps -->
            <article class="yf-contact-card yf-contact-card--map yf-contact-carousel-slide" data-slide="2">
                <div class="yf-contact-card-icon yf-contact-card-icon--map">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h2 class="yf-contact-card-title">
                    Kunjungi <span class="yf-contact-card-accent">Kantor</span> <span class="yf-contact-card-accent">Yayasan?</span>
                </h2>
                <p class="yf-contact-card-desc">
                    Temui kami langsung untuk konsultasi program, penyerahan bantuan, atau kunjungan lapangan bersama tim Yayasan Fajar.
                </p>
                <div class="yf-contact-map-wrap">
                    <iframe
                        title="Peta lokasi Yayasan Fajar"
                        src="<?= esc($mapEmbed) ?>"
                        class="yf-contact-map-iframe"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    ></iframe>
                </div>
                <p class="yf-contact-map-address"><?= esc($address) ?></p>
                <a href="<?= esc($mapsLink) ?>" target="_blank" rel="noopener noreferrer" class="yf-contact-card-cta yf-contact-card-cta--map">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    Buka di Google Maps
                </a>
                <?= admin_field_edit(['target' => 'contact_map', 'label' => 'Edit peta', 'class' => 'top-3 right-3']) ?>
                <?= admin_field_edit(['target' => 'contact_address', 'label' => 'Edit alamat', 'class' => 'top-3 left-3']) ?>
            </article>
        </div>
    </div>

    <div class="yf-contact-carousel-nav" aria-label="Navigasi kartu kontak">
        <button type="button" class="yf-contact-carousel-btn yf-contact-carousel-prev js-contact-prev" aria-label="Kartu sebelumnya">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <div class="yf-contact-carousel-dots js-contact-dots" role="tablist" aria-label="Pilih kartu kontak"></div>
        <button type="button" class="yf-contact-carousel-btn yf-contact-carousel-next js-contact-next" aria-label="Kartu berikutnya">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>
    </div>
</div>
