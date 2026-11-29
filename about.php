<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/helpers.php';
?>

<section class="content">
    <h2>Tentang Aplikasi</h2>

    <h3>Contoh Perhitungan Harga</h3>

    <p>Harga barang: <?php echo formatRupiah(5000); ?></p>

    <p>Jumlah barang: 3</p>

    <p>Total harga:
        <?php echo formatRupiah(hitungTotal(5000, 3)); ?>
    </p>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>
