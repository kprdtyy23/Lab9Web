
<?php
require_once __DIR__ . '/../config/database.php';

// Menghitung total barang
$totalBarang = mysqli_query($conn, "SELECT COUNT(*) AS total FROM data_barang");
$jumlahBarang = mysqli_fetch_assoc($totalBarang)['total'];

// Menghitung total stok
$totalStok = mysqli_query($conn, "SELECT SUM(stok) AS total FROM data_barang");
$jumlahStok = mysqli_fetch_assoc($totalStok)['total'] ?? 0;

// Menghitung total kategori
$totalKategori = mysqli_query($conn, "SELECT COUNT(DISTINCT kategori) AS total FROM data_barang");
$jumlahKategori = mysqli_fetch_assoc($totalKategori)['total'];

// Menghitung barang dengan stok menipis
$stokMenipis = mysqli_query($conn, "SELECT COUNT(*) AS total FROM data_barang WHERE stok <= 5");
$jumlahMenipis = mysqli_fetch_assoc($stokMenipis)['total'];

// Mengambil 5 barang terbaru berdasarkan ID
$barangTerbaru = mysqli_query(
    $conn,
    "SELECT * FROM data_barang ORDER BY id_barang DESC LIMIT 5"
);
?>

<div class="dashboard-heading">
    <div>
        <h2>Dashboard</h2>
        <p>Selamat datang di aplikasi manajemen inventaris barang.</p>
    </div>
    <div class="date-label">
        <?= date('d F Y') ?>
    </div>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon green">▤</div>
        <div>
            <p>Total Barang</p>
            <h2><?= number_format($jumlahBarang) ?></h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon blue">▣</div>
        <div>
            <p>Total Stok</p>
            <h2><?= number_format($jumlahStok) ?></h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">▦</div>
        <div>
            <p>Total Kategori</p>
            <h2><?= number_format($jumlahKategori) ?></h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon red">!</div>
        <div>
            <p>Stok Menipis</p>
            <h2><?= number_format($jumlahMenipis) ?></h2>
        </div>
    </div>

</div>

<div class="dashboard-panel">
    <div class="panel-heading">
        <div>
            <h3>Barang Terbaru</h3>
            <p>Daftar lima barang terbaru dalam database.</p>
        </div>

        <a href="index.php?page=user/list">Lihat Semua →</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($barangTerbaru && mysqli_num_rows($barangTerbaru) > 0): ?>
                    <?php while ($barang = mysqli_fetch_assoc($barangTerbaru)): ?>
                        <tr>
                            <td><?= htmlspecialchars($barang['id_barang']) ?></td>
                            <td>
                                <strong><?= htmlspecialchars($barang['nama']) ?></strong>
                            </td>
                            <td><?= htmlspecialchars($barang['kategori']) ?></td>
                            <td>
                                Rp<?= number_format($barang['harga_jual'], 0, ',', '.') ?>
                            </td>
                            <td><?= htmlspecialchars($barang['stok']) ?></td>
                            <td>
                                <?php if ($barang['stok'] <= 5): ?>
                                    <span class="status-badge low">Stok Menipis</span>
                                <?php else: ?>
                                    <span class="status-badge safe">Tersedia</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center;">
                            Belum ada data barang.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
