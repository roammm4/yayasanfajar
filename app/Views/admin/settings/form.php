<?= $this->extend('admin/layout/main') ?>

<?= $this->section('content') ?>
<?php $i = $item ?? []; ?>
<form action="/admin/settings" method="post" class="space-y-8 rounded-2xl bg-white p-6 shadow-sm">
    <?= csrf_field() ?>

    <div>
        <h2 class="text-lg font-bold text-slate-900">Hero</h2>
        <div class="mt-3 space-y-3">
            <input name="hero_badge" type="text" placeholder="Hero badge" value="<?= old('hero_badge', $i['hero_badge'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input name="hero_title" type="text" placeholder="Hero title" value="<?= old('hero_title', $i['hero_title'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <textarea name="hero_description" rows="3" placeholder="Hero description" class="w-full rounded-lg border border-slate-300 px-4 py-2.5"><?= old('hero_description', $i['hero_description'] ?? '') ?></textarea>
            <input name="hero_image_url" type="text" placeholder="URL gambar hero (opsional)" value="<?= old('hero_image_url', $i['hero_image_url'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input name="cta_text" type="text" placeholder="CTA" value="<?= old('cta_text', $i['cta_text'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
        </div>
    </div>

    <div>
        <h2 class="text-lg font-bold text-slate-900">Section Tentang Kami</h2>
        <div class="mt-3 space-y-3">
            <input name="about_kicker" type="text" placeholder="Kicker (TENTANG KAMI)" value="<?= old('about_kicker', $i['about_kicker'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input name="about_headline" type="text" placeholder="Judul besar" value="<?= old('about_headline', $i['about_headline'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input name="about_highlight" type="text" placeholder="Kata sorot gradien (bercahaya)" value="<?= old('about_highlight', $i['about_highlight'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input name="about_image_url" type="text" placeholder="URL foto tim" value="<?= old('about_image_url', $i['about_image_url'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <div class="grid gap-3 md:grid-cols-2">
                <input name="about_volunteers" type="text" placeholder="Relawan (200+)" value="<?= old('about_volunteers', $i['about_volunteers'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
                <input name="about_year" type="text" placeholder="Tahun berdiri" value="<?= old('about_year', $i['about_year'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            </div>
            <textarea name="about_year_caption" rows="2" placeholder="Keterangan kartu tahun" class="w-full rounded-lg border border-slate-300 px-4 py-2.5"><?= old('about_year_caption', $i['about_year_caption'] ?? '') ?></textarea>
            <div class="grid gap-3 md:grid-cols-3">
                <input name="about_feature_1" type="text" placeholder="Fitur 1 (Amanah)" value="<?= old('about_feature_1', $i['about_feature_1'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
                <input name="about_feature_2" type="text" placeholder="Fitur 2 (Empati)" value="<?= old('about_feature_2', $i['about_feature_2'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
                <input name="about_feature_3" type="text" placeholder="Fitur 3 (Berdampak)" value="<?= old('about_feature_3', $i['about_feature_3'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            </div>
            <textarea name="about_content" rows="4" placeholder="Paragraf tentang kami" class="w-full rounded-lg border border-slate-300 px-4 py-2.5"><?= old('about_content', $i['about_content'] ?? '') ?></textarea>
        </div>
    </div>

    <div>
        <h2 class="text-lg font-bold text-slate-900">Statistik (baris bawah Tentang)</h2>
        <div class="mt-3 grid gap-3 md:grid-cols-4">
            <input name="stat_donatur" type="text" placeholder="12.480+" value="<?= old('stat_donatur', $i['stat_donatur'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input name="stat_penerima" type="text" placeholder="37.520" value="<?= old('stat_penerima', $i['stat_penerima'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input name="stat_program" type="text" placeholder="84 (kosongkan = hitung DB)" value="<?= old('stat_program', $i['stat_program'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input name="stat_tahun" type="text" placeholder="12 tahun" value="<?= old('stat_tahun', $i['stat_tahun'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
        </div>
    </div>

    <div>
        <h2 class="text-lg font-bold text-slate-900">Visi &amp; Misi (section gelap)</h2>
        <div class="mt-3 space-y-3">
            <input name="vision_headline" type="text" placeholder="Judul visi" value="<?= old('vision_headline', $i['vision_headline'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input name="vision_highlight" type="text" placeholder="Kata sorot (negeri.)" value="<?= old('vision_highlight', $i['vision_highlight'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <textarea name="vision_lead" rows="3" placeholder="Paragraf di bawah visi" class="w-full rounded-lg border border-slate-300 px-4 py-2.5"><?= old('vision_lead', $i['vision_lead'] ?? '') ?></textarea>
            <textarea name="vision_content" rows="2" placeholder="Visi (teks cadangan)" class="w-full rounded-lg border border-slate-300 px-4 py-2.5"><?= old('vision_content', $i['vision_content'] ?? '') ?></textarea>
            <p class="text-sm text-slate-600">Empat poin misi (kartu grid):</p>
            <textarea name="mission_item_1" rows="2" class="w-full rounded-lg border border-slate-300 px-4 py-2.5"><?= old('mission_item_1', $i['mission_item_1'] ?? '') ?></textarea>
            <textarea name="mission_item_2" rows="2" class="w-full rounded-lg border border-slate-300 px-4 py-2.5"><?= old('mission_item_2', $i['mission_item_2'] ?? '') ?></textarea>
            <textarea name="mission_item_3" rows="2" class="w-full rounded-lg border border-slate-300 px-4 py-2.5"><?= old('mission_item_3', $i['mission_item_3'] ?? '') ?></textarea>
            <textarea name="mission_item_4" rows="2" class="w-full rounded-lg border border-slate-300 px-4 py-2.5"><?= old('mission_item_4', $i['mission_item_4'] ?? '') ?></textarea>
            <textarea name="mission_content" rows="3" placeholder="Misi (cadangan: satu textarea, dipisah baris)" class="w-full rounded-lg border border-slate-300 px-4 py-2.5"><?= old('mission_content', $i['mission_content'] ?? '') ?></textarea>
        </div>
    </div>

    <div>
        <h2 class="text-lg font-bold text-slate-900">Section Program</h2>
        <div class="mt-3 space-y-3">
            <input name="program_kicker" type="text" placeholder="PROGRAM & KEGIATAN" value="<?= old('program_kicker', $i['program_kicker'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input name="program_headline" type="text" placeholder="Judul" value="<?= old('program_headline', $i['program_headline'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input name="program_highlight" type="text" placeholder="Frasa sorot (satu tujuan)" value="<?= old('program_highlight', $i['program_highlight'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
        </div>
    </div>

    <div>
        <h2 class="text-lg font-bold text-slate-900">Halaman Kontak</h2>
        <div class="mt-3 space-y-3">
            <input name="contact_kicker" type="text" placeholder="HUBUNGI KAMI" value="<?= old('contact_kicker', $i['contact_kicker'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input name="contact_headline" type="text" placeholder="Judul (tanpa sorot)" value="<?= old('contact_headline', $i['contact_headline'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input name="contact_highlight" type="text" placeholder="Frasa sorot (mis. kebaikan.)" value="<?= old('contact_highlight', $i['contact_highlight'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <textarea name="contact_lead" rows="2" placeholder="Paragraf pengantar" class="w-full rounded-lg border border-slate-300 px-4 py-2.5"><?= old('contact_lead', $i['contact_lead'] ?? '') ?></textarea>
            <input name="contact_address" type="text" placeholder="Alamat" value="<?= old('contact_address', $i['contact_address'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input name="contact_wa" type="text" placeholder="No WA (628...)" value="<?= old('contact_wa', $i['contact_wa'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input name="contact_email" type="email" placeholder="Email" value="<?= old('contact_email', $i['contact_email'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input name="contact_map_embed_url" type="url" placeholder="URL embed Google Maps (opsional)" value="<?= old('contact_map_embed_url', $i['contact_map_embed_url'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
        </div>
    </div>

    <div>
        <h2 class="text-lg font-bold text-slate-900">Footer</h2>
        <div class="mt-3 space-y-3">
            <textarea name="footer_description" rows="3" placeholder="Deskripsi singkat di footer" class="w-full rounded-lg border border-slate-300 px-4 py-2.5"><?= old('footer_description', $i['footer_description'] ?? '') ?></textarea>
            <input name="footer_legal_note" type="text" placeholder="Catatan legal (bawah kanan)" value="<?= old('footer_legal_note', $i['footer_legal_note'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input name="social_instagram_url" type="url" placeholder="URL Instagram" value="<?= old('social_instagram_url', $i['social_instagram_url'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input name="social_facebook_url" type="url" placeholder="URL Facebook" value="<?= old('social_facebook_url', $i['social_facebook_url'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
            <input name="social_youtube_url" type="url" placeholder="URL YouTube" value="<?= old('social_youtube_url', $i['social_youtube_url'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 px-4 py-2.5">
        </div>
    </div>

    <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Simpan Pengaturan</button>
</form>
<?= $this->endSection() ?>
