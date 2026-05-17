<?php
helper('admin');

if (! is_admin()) {
    return;
}

$target = $target ?? '';
$entityId = $entityId ?? '';
$label = $label ?? 'Edit';
$class = trim((string) ($class ?? ''));
?>
<button
    type="button"
    class="yf-admin-edit-btn js-inline-edit-open <?= esc($class) ?>"
    data-edit-target="<?= esc($target, 'attr') ?>"
    data-entity-id="<?= esc((string) $entityId, 'attr') ?>"
    title="<?= esc($label) ?>"
    aria-label="<?= esc($label) ?>"
>
    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
    </svg>
</button>
