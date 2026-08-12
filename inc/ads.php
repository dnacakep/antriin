<?php
/**
 * Helper AdSense — menampilkan unit iklan bila terkonfigurasi,
 * placeholder elegan bila belum (agar tidak masif & tetap rapi).
 */
require_once __DIR__ . '/../config.php';

function ads_active(): bool {
    return defined('ADSENSE_CLIENT') && ADSENSE_CLIENT !== '';
}

/** Script loader AdSense (hanya dimuat bila terkonfigurasi) */
function ads_loader_script(): string {
    if (!ads_active()) return '';
    return '<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client='
        . htmlspecialchars(ADSENSE_CLIENT) . '" crossorigin="anonymous"></script>';
}

/**
 * Unit iklan. Bila belum dikonfigurasi → placeholder kecil & tidak mengganggu.
 * @param string $slot  Slot ID dari akun AdSense
 * @param string $class Kelas CSS tambahan (mis. 'ad-wide', 'ad-banner')
 */
function ads_unit(string $slot, string $class = ''): string {
    $classAttr = htmlspecialchars(trim($class));
    $theme = strpos($classAttr, 'dark') !== false ? 'dark' : 'light';
    if (!ads_active() || $slot === '') {
        return '<div class="ad-slot ad-placeholder ad-placeholder-' . $theme . ' ' . $classAttr . '">'
            . '<span>Iklan</span><small>Ruang iklan kamu — isi konfigurasi AdSense di config.php</small>'
            . '</div>';
    }
    return '<div class="ad-slot ' . $classAttr . '">'
        . '<ins class="adsbygoogle" style="display:block" '
        . 'data-ad-client="' . htmlspecialchars(ADSENSE_CLIENT) . '" '
        . 'data-ad-slot="' . htmlspecialchars($slot) . '" '
        . 'data-ad-format="auto" data-full-width-responsive="true"></ins>'
        . '<script>(adsbygoogle = window.adsbygoogle || []).push({});</script>'
        . '</div>';
}

/**
 * Konfigurasi iklan untuk dipakai JS (mis. lazy-load iklan TV saat idle muncul).
 * Mengembalikan array kosong bila AdSense belum dikonfigurasi.
 */
function ads_config_js(): array {
    if (!ads_active()) return [];
    return [
        'client' => ADSENSE_CLIENT,
        'slot_tv'  => ADSENSE_SLOT_TV,
        'slot_web' => ADSENSE_SLOT_WEB,
    ];
}
