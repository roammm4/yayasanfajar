<?php

if (! function_exists('yf_logo_src')) {
    function yf_logo_src(): string
    {
        $logoPng = FCPATH . 'assets/img/logo-yayasan-fajar.png';

        return is_file($logoPng)
            ? base_url('assets/img/logo-yayasan-fajar.png')
            : base_url('assets/img/logo-yayasan-fajar.svg');
    }
}
