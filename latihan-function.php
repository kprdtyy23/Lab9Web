<?php

function hitungTotal($harga, $jumlah) {
    return $harga * $jumlah;
}

$harga = 5000;
$jumlah = 3;

$total = hitungTotal($harga, $jumlah);

echo "Harga barang: Rp " . number_format($harga, 0, ',', '.') . "<br>";
echo "Jumlah barang: " . $jumlah . "<br>";
echo "Total harga: Rp " . number_format($total, 0, ',', '.');

?>
