
<?php

// Mengubah angka menjadi format Rupiah
function formatRupiah($angka) {
    return 'Rp' . number_format($angka, 0, ',', '.');
}

// Menghitung harga setelah diskon
function hitungDiskon($harga, $persen) {
    return $harga - ($harga * $persen / 100);
}

// Memeriksa format alamat email
function validasiEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Membatasi panjang teks
function ringkasTeks($teks, $batas = 50) {
    if (strlen($teks) <= $batas) {
        return $teks;
    }

    return substr($teks, 0, $batas) . '...';
}
// Menyimpan pesan sementara
function setFlash($type, $message) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

// Menampilkan pesan sementara
function showFlash() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];

        echo '<div class="alert alert-' . htmlspecialchars($flash['type']) . '">';
        echo htmlspecialchars($flash['message']);
        echo '</div>';

        unset($_SESSION['flash']);
    }
}