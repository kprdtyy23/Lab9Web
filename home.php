<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/helpers.php';
?>

<section class="content">
    <h2>Halaman Home</h2>

    <h3>Contoh Penggunaan Function</h3>

    <p>Suhu Celsius: 30°C</p>

    <p>Hasil Fahrenheit:
        <?php echo konversiCelciusKeFahrenheit(30); ?>°F
    </p>

    <p>Nilai Mahasiswa: 80</p>

    <p>Predikat:
        <?php echo tentukanStatusNilai(80); ?>
    </p>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>
