<?php

// Fungsi format Rupiah
function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Fungsi keamanan teks
function e(string $nilai): string {
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8');
}

// Fungsi menghitung total harga
function hitungTotal(float $harga, int $jumlah): float {
    return $harga * $jumlah;
}

// Fungsi menghitung diskon
function hitungDiskon(float $harga, float $persen = 10): float {
    return $harga * ($persen / 100);
}

// Fungsi konversi Celsius ke Fahrenheit
function konversiCelciusKeFahrenheit($c) {
    return ($c * 9 / 5) + 32;
}

// Fungsi menentukan status nilai
function tentukanStatusNilai($nilai) {
    if ($nilai >= 85 && $nilai <= 100) {
        return "A";
    } elseif ($nilai >= 75) {
        return "B";
    } elseif ($nilai >= 60) {
        return "C";
    } elseif ($nilai >= 0) {
        return "D";
    } else {
        return "Nilai tidak valid";
    }
}

?>
