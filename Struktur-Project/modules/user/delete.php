
<?php
require_once __DIR__ . '/../../config/database.php';

// Memastikan penghapusan menggunakan metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("Metode tidak diizinkan.");
}

// Mengambil ID barang
$id = $_POST['id'] ?? '';

if (!is_string($id) || $id === '') {
    die("ID barang tidak ditemukan.");
}

// Menghapus data berdasarkan ID
$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM data_barang WHERE id_barang = ?"
);

mysqli_stmt_bind_param($stmt, "s", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);

    header("Location: index.php?page=user/list");
    exit;
} else {
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    die("Gagal menghapus data: " . htmlspecialchars($error));
}
?>
