<?php

use CodeIgniter\HTTP\IncomingRequest;

if (! function_exists('is_admin')) {
    function is_admin(): bool
    {
        return session()->has('admin_id');
    }
}

if (! function_exists('admin_back_query')) {
    function admin_back_query(): string
    {
        /** @var IncomingRequest $request */
        $request = service('request');
        $uri = $request->getUri();
        $back = $uri->getPath();
        $query = $uri->getQuery();
        if ($query !== null && $query !== '') {
            $back .= '?' . $query;
        }

        return 'back=' . rawurlencode($back);
    }
}

if (! function_exists('admin_edit_url')) {
    function admin_edit_url(string $path): string
    {
        $path = ltrim($path, '/');

        return site_url($path) . '?' . admin_back_query();
    }
}

if (! function_exists('admin_field_edit')) {
    /**
     * Tombol edit inline — data harus lewat view(), bukan $this->include() (opsi CI4).
     *
     * @param array{target: string, entityId?: int|string, label?: string, class?: string} $config
     */
    function admin_field_edit(array $config): string
    {
        if (! is_admin()) {
            return '';
        }

        $target = trim((string) ($config['target'] ?? ''));
        if ($target === '') {
            return '';
        }

        return view('components/admin_field_edit', [
            'target' => $target,
            'entityId' => $config['entityId'] ?? '',
            'label' => $config['label'] ?? 'Edit',
            'class' => $config['class'] ?? '',
        ]);
    }
}
