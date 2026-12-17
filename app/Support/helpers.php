<?php

/*
 * Helper global. Dimuat otomatis oleh Composer lewat
 * "autoload.files" di composer.json (jalankan `composer dump-autoload`
 * setelah mengubah file ini bila fungsi tidak dikenali).
 */

if (! function_exists('fmt_rupiah')) {
    function fmt_rupiah(int|float $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }
}

if (! function_exists('fmt_kg')) {
    /** Mengubah gram menjadi teks kg, mis. 1500 -> "1,5 kg". */
    function fmt_kg(int $grams): string
    {
        $text = rtrim(rtrim(number_format($grams / 1000, 2, ',', '.'), '0'), ',');

        return $text.' kg';
    }
}

if (! function_exists('fmt_poin')) {
    function fmt_poin(int|float $points): string
    {
        return number_format($points, 0, ',', '.');
    }
}
