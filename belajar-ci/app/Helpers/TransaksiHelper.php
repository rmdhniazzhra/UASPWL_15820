<?php

/**
 * Helper Transaksi UAS
 */

if (!function_exists('hitung_biaya_admin')) {
    function hitung_biaya_admin($total_harga)
    {
        if ($total_harga <= 20000000) {
            return round($total_harga * 0.005);
        } else {
            return round($total_harga * 0.0075);
        }
    }
}

if (!function_exists('hitung_diskon_kupon')) {
    function hitung_diskon_kupon($total_harga, $kupon_code)
    {
        $code = strtoupper(trim($kupon_code));
        if ($code === 'HEMAT') {
            return round($total_harga * 0.15);
        } elseif ($code === 'SUPER') {
            return round($total_harga * 0.20);
        } else {
            return 0;
        }
    }
}

if (!function_exists('hitung_cashback')) {
    function hitung_cashback($total_harga)
    {
        if ($total_harga > 10000000) {
            return round($total_harga * 0.02);
        } else {
            return 0;
        }
    }
}
