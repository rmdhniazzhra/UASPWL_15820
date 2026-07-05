<?php

/**
 * Hitung diskon berdasarkan total pembelian
 */
if (!function_exists('hitung_diskon')) {
    function hitung_diskon($total_harga)
    {
        $persen_diskon = 0;

        if ($total_harga >= 50000000) {
            $persen_diskon = 15;
        } elseif ($total_harga >= 30000000) {
            $persen_diskon = 10;
        } elseif ($total_harga >= 10000000) {
            $persen_diskon = 5;
        } else {
            $persen_diskon = 0;
        }

        $nominal_diskon = ($persen_diskon / 100) * $total_harga;

        return [
            'persen'  => $persen_diskon,
            'nominal' => $nominal_diskon
        ];
    }
}
