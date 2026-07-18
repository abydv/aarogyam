<?php
if (! function_exists('site_lang')) {
    function site_lang(): string { return session()->get('locale') ?? 'en'; }
}
if (! function_exists('tr_field')) {
    function tr_field(array $row, string $base): string {
        $lang = site_lang();
        $val = $row[$base . '_' . $lang] ?? '';
        if (! $val) $val = $row[$base . '_en'] ?? '';
        return (string) $val;
    }
}
if (! function_exists('asset')) {
    function asset(string $path): string { return base_url('assets/' . ltrim($path, '/')); }
}
if (! function_exists('asset_url')) {
    /** Return asset URL, external if scheme, else base_url */
    function asset_url(string $path): string {
        if (preg_match('#^https?://#i', $path)) return $path;
        return base_url(ltrim($path, '/'));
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
        $s = trim($s); if ($s === '') return '';
        $paragraphs = preg_split("/\n\s*\n/", $s);
        return implode("\n", array_map(fn($p) => '<p>' . nl2br(esc($p)) . '</p>', $paragraphs));
    }
}
if (! function_exists('setting')) {
    function setting(string $key, $default = ''): string {
        static $m = null;
        if ($m === null) $m = new \App\Models\SettingModel();
        return $m->get($key, $default);
    }
}
if (! function_exists('setting_lang')) {
    /** Return setting with locale suffix — key + '_en' or '_hi' */
    function setting_lang(string $baseKey, $default = ''): string {
        $lang = site_lang();
        $v = setting($baseKey.'_'.$lang, '');
        if ($v === '') $v = setting($baseKey.'_en', $default);
        return $v;
    }
}
if (! function_exists('money')) {
    function money($amount): string {
        return setting('site.currency_symbol','₹') . ' ' . number_format((float)$amount, 0);
    }
}
if (! function_exists('seo_title')) {
    function seo_title(?string $page = null): string {
        $site = setting('site.name','Kesav Aarogyam');
        $default = setting('seo.title', $site);
        if ($page) return $page . ' · ' . $site;
        return $default;
    }
}
