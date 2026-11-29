
<?php
require_once __DIR__ . '/../../config/database.php';

$id = $_GET['id'] ?? '';

if (!is_string($id) || $id === '') {
    die("ID barang tidak ditemukan.");
}

// Mengambil data barang
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM data_barang WHERE id_barang = ?"
);

mysqli_stmt_bind_param($stmt, "s", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$barang = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$barang) {
    die("Data barang tidak ditemukan.");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kategori = trim($_POST['kategori'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $harga_beli = $_POST['harga_beli'] ?? '';
    $harga_jual = $_POST['harga_jual'] ?? '';
    $stok = $_POST['stok'] ?? '';

    if (
        $kategori === '' ||
        $nama === '' ||
        !is_numeric($harga_beli) ||
        !is_numeric($harga_jual) ||
        !ctype_digit((string) $stok) ||
        (float) $harga_beli < 0 ||
        (float) $harga_jual < 0
    ) {
        $error = "Semua data harus diisi dengan benar.";
    } else {
        $update = mysqli_prepare(
            $conn,
            "UPDATE data_barang
             SET kategori = ?, nama = ?, harga_beli = ?,
                 harga_jual = ?, stok = ?
             WHERE id_barang = ?"
        );

        mysqli_stmt_bind_param(
            $update,
            "ssddis",
            $kategori,
            $nama,
            $harga_beli,
            $harga_jual,
            $stok,
            $id
        );

        if (mysqli_stmt_execute($update)) {
            mysqli_stmt_close($update);
            header("Location: index.php?page=user/list");
            exit;
        } else {
            $error = "Gagal mengupdate data: " . mysqli_stmt_error($update);
            mysqli_stmt_close($update);
        }
    }

    // Mempertahankan input ketika validasi gagal
    $barang['kategori'] = $kategori;
    $barang['nama'] = $nama;
    $barang['harga_beli'] = $harga_beli;
    $barang['harga_jual'] = $harga_jual;
    $barang['stok'] = $stok;
}
?>

<div class="form-container">
    <div class="form-header">
        <h2>Edit Data Barang</h2>
        <p>Ubah informasi barang sesuai dengan data terbaru.</p>
    </div>

    <?php if ($error !== ''): ?>
        <div class="form-alert">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Kategori Barang</label>
            <input
                type="text"
                name="kategori"
                value="<?= htmlspecialchars((string) $barang['kategori']) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Nama Barang</label>
            <input
                type="text"
                name="nama"
                value="<?= htmlspecialchars((string) $barang['nama']) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Harga Beli (Rp)</label>
            <input
                type="number"
                name="harga_beli"
                value="<?= htmlspecialchars((string) $barang['harga_beli']) ?>"
                min="0"
                required
            >
        </div>

        <div class="form-group">
            <label>Harga Jual (Rp)</label>
            <input
                type="number"
                name="harga_jual"
                value="<?= htmlspecialchars((string) $barang['harga_jual']) ?>"
                min="0"
                required
            >
        </div>

        <div class="form-group">
            <label>Stok Barang</label>
            <input
                type="number"
                name="stok"
                value="<?= htmlspecialchars((string) $barang['stok']) ?>"
                min="0"
                required
            >
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save">
                Simpan Perubahan
            </button>

            <a href="index.php?page=user/list" class="btn-back">
                Kembali
            </a>
        </div>
    </form>
</div>
