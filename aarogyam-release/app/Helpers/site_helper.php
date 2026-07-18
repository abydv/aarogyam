<?php
if (! function_exists('site_lang')) {
    function site_lang(): string {
        return session()->get('locale') ?? 'en';
    }
}
if (! function_exists('tr_field')) {
    /** Return language-appropriate field value from a row that has both _en/_hi columns */
    function tr_field(array $row, string $base): string {
        $lang = site_lang();
        $val = $row[$base . '_' . $lang] ?? '';
        if (! $val) $val = $row[$base . '_en'] ?? '';
        return (string) $val;
    }
}
if (! function_exists('asset')) {
    function asset(string $path): string {
        return base_url('assets/' . ltrim($path, '/'));
    }
}
if (! function_exists('active_if')) {
    function active_if(string $needle): string {
        $u = current_url(false);
        return str_contains($u, $needle) ? 'active' : '';
    }
}
if (! function_exists('nl2p')) {
    function nl2p(string $s): string {
        $s = trim($s);
        if ($s === '') return '';
        $paragraphs = preg_split("/\n\s*\n/", $s);
        return implode("\n", array_map(fn($p) => '<p>' . nl2br(esc($p)) . '</p>', $paragraphs));
    }
}
if (! function_exists('env_get')) {
    function env_get(string $key, $default = null) {
        return env($key, $default);
    }
}
