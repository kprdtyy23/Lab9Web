<?php
require_once __DIR__ . '/../helpers/functions.php';

$harga = 150000;
$diskon = 10;

$hargaSetelahDiskon = hitungDiskon($harga, $diskon);
?>
<div class="page-header">
    <h2>Profil Aplikasi</h2>
    <p>Mengenal aplikasi inventaris barang.</p>
</div>

<div class="form-container">
    <h3>Contoh Penggunaan Function</h3>

<p>Harga Awal: <?= formatRupiah($harga) ?></p>

<p>Diskon: <?= $diskon ?>%</p>

<p>
    Harga Setelah Diskon:
    <strong><?= formatRupiah($hargaSetelahDiskon) ?></strong>
</p>
</div>
