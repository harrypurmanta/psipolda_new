<?php

if (! function_exists('tanggalIndo')) {
    function tanggalIndo($tanggal): string
    {
        if ($tanggal === null || $tanggal === '' || $tanggal === '0000-00-00' || str_starts_with((string) $tanggal, '0000-00-00')) {
            return '-';
        }

        $ts = strtotime((string) $tanggal);
        if ($ts === false) {
            return (string) $tanggal;
        }

        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        $formatted = date('Y-m-d', $ts);
        $pecah     = explode('-', $formatted);

        return $pecah[2] . ' ' . ($bulan[(int) $pecah[1]] ?? '') . ' ' . $pecah[0];
    }
}
