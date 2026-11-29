
<?php
require_once __DIR__ . '/../../config/database.php';

$pesan = '';

$kategori = '';
$nama = '';
$harga_beli = '';
$harga_jual = '';
$stok = '';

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
        $pesan = "Semua data harus diisi dengan benar.";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO data_barang
             (kategori, nama, harga_beli, harga_jual, stok)
             VALUES (?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssddi",
            $kategori,
            $nama,
            $harga_beli,
            $harga_jual,
            $stok
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php?page=user/list");
            exit;
        } else {
            $pesan = "Gagal menambahkan barang: " . mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<div class="form-container">
    <div class="form-header">
        <h2>Tambah Data Barang</h2>
        <p>Masukkan informasi barang baru ke dalam sistem inventaris.</p>
    </div>

    <?php if ($pesan !== ''): ?>
        <div class="form-alert">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Kategori Barang</label>
            <input
                type="text"
                name="kategori"
                placeholder="Contoh: Elektronik"
                value="<?= htmlspecialchars($kategori) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Nama Barang</label>
            <input
                type="text"
                name="nama"
                placeholder="Masukkan nama barang"
                value="<?= htmlspecialchars($nama) ?>"
                required
            >
        </div>

        <div class="form-group">
            <label>Harga Beli (Rp)</label>
            <input
                type="number"
                name="harga_beli"
                placeholder="Masukkan harga beli"
                value="<?= htmlspecialchars((string) $harga_beli) ?>"
                min="0"
                required
            >
        </div>

        <div class="form-group">
            <label>Harga Jual (Rp)</label>
            <input
                type="number"
                name="harga_jual"
                placeholder="Masukkan harga jual"
                value="<?= htmlspecialchars((string) $harga_jual) ?>"
                min="0"
                required
            >
        </div>

        <div class="form-group">
            <label>Stok Barang</label>
            <input
                type="number"
                name="stok"
                placeholder="Masukkan jumlah stok"
                value="<?= htmlspecialchars((string) $stok) ?>"
                min="0"
                required
            >
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save">
                Simpan Barang
            </button>

            <a href="index.php?page=user/list" class="btn-back">
                Kembali
            </a>
        </div>
    </form>
</div>
