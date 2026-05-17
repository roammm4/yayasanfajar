<?php if (! is_admin()) {
    return;
} ?>
<div id="yf-inline-modal" class="yf-inline-modal hidden" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="yf-inline-modal-title">
    <div class="yf-inline-modal-backdrop js-inline-modal-close" tabindex="-1"></div>
    <div class="yf-inline-modal-panel">
        <div class="yf-inline-modal-header">
            <h2 id="yf-inline-modal-title" class="text-lg font-bold text-slate-900">Edit Konten</h2>
            <button type="button" class="yf-inline-modal-close js-inline-modal-close" aria-label="Tutup">&times;</button>
        </div>
        <form id="yf-inline-form" class="yf-inline-modal-body" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="target" id="yf-inline-target" value="">
            <input type="hidden" name="entity_id" id="yf-inline-entity-id" value="">
            <div id="yf-inline-fields" class="space-y-4"></div>
            <p id="yf-inline-error" class="hidden rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700"></p>
            <div class="yf-inline-modal-actions">
                <button type="submit" class="yf-inline-btn yf-inline-btn-primary">Simpan</button>
                <button type="button" id="yf-inline-delete" class="yf-inline-btn yf-inline-btn-danger hidden">Hapus</button>
                <button type="button" class="yf-inline-btn yf-inline-btn-muted js-inline-modal-close">Batal</button>
            </div>
        </form>
    </div>
</div>
