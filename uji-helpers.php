<?php

require_once __DIR__ . '/helpers.php';

$harga = 150000;
$jumlah = 2;
$diskon = hitungDiskon($harga, 10);
$total = hitungTotal($harga, $jumlah);

echo "<h2>Pengujian Helpers PHP</h2>";

echo "Harga barang: " . formatRupiah($harga) . "<br>";

echo "Jumlah barang: " . $jumlah . "<br>";

echo "Total harga: " . formatRupiah($total) . "<br>";

echo "Diskon 10%: " . formatRupiah($diskon) . "<br>";

echo "Total setelah diskon: " . formatRupiah($total - ($diskon * $jumlah)) . "<br>";

echo "Contoh fungsi keamanan: " . e("<b>Belajar PHP</b>");

?>
