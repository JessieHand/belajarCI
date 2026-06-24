<?php

if (!function_exists('hitung_diskon')) {
    /**
     * Hitung diskon berdasarkan total pembelian sesuai image_7a6305.png
     * Nilai kembalian berupa nominal Rupiah (bukan persentase)
     */
    function hitung_diskon($total_cart)
    {
        $persen_diskon = 0;

        // Menentukan persentase diskon berdasarkan kriteria tabel
        if ($total_cart >= 50000000) {
            $persen_diskon = 0.15; // 15%
        } elseif ($total_cart >= 30000000) {
            $persen_diskon = 0.10; // 10%
        } elseif ($total_cart >= 10000000) {
            $persen_diskon = 0.05; // 5%
        } else {
            $persen_diskon = 0;    // 0% jika < Rp 10.000.000
        }

        // Mengubah persentase menjadi nominal Rupiah bulat
        return (int) ($total_cart * $persen_diskon);
    }
}