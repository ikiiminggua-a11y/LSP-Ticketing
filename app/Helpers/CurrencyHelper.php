<?php

if (!function_exists('format_rupiah')) {
    function format_rupiah($amount)
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}

if (!function_exists('format_rupiah_short')) {
    function format_rupiah_short($amount)
    {
        if ($amount >= 1000000) {
            return 'Rp ' . number_format($amount / 1000000, 1, ',', '.') . 'jt';
        } elseif ($amount >= 1000) {
            return 'Rp ' . number_format($amount / 1000, 0, ',', '.') . 'rb';
        }
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
