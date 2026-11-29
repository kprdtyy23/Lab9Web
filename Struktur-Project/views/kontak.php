<?php
require_once __DIR__ . '/../helpers/functions.php';

$email = 'admin@gmail.com';
$deskripsi = 'Aplikasi Inventaris Barang dibuat menggunakan PHP dan MySQL untuk membantu pengelolaan data barang secara lebih terstruktur dan mudah digunakan.';

$emailValid = validasiEmail($email);
$teksSingkat = ringkasTeks($deskripsi, 60);
?>
<div class="page-header">
    <h2>Kontak</h2>
    <p>Informasi dan bantuan penggunaan aplikasi.</p>
</div>

<div class="form-container">
    <h3>Pengujian Function</h3>

<p>
    Email: <?= htmlspecialchars($email) ?>
</p>

<p>
    Status Email:
    <strong>
        <?= $emailValid ? 'Email Valid' : 'Email Tidak Valid' ?>
    </strong>
</p>

<p>Deskripsi Lengkap:</p>
<p><?= htmlspecialchars($deskripsi) ?></p>

<p>Deskripsi Setelah Diringkas:</p>
<p><?= htmlspecialchars($teksSingkat) ?></p>
    <h3>Hubungi Kami</h3>

    <p>
        Jika terdapat kendala atau pertanyaan mengenai
        penggunaan aplikasi, silakan hubungi pengelola aplikasi.
    </p>

    <p>
        Halaman ini merupakan bagian dari latihan pembuatan
        aplikasi multi-halaman menggunakan PHP Modular.
    </p>

    <h3>Informasi</h3>
    <p>Nama Aplikasi: Inventaris Barang</p>
    <p>Teknologi: PHP, MySQL, HTML, dan CSS</p>
</div>
