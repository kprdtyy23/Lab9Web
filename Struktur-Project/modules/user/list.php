
<?php
require_once __DIR__ . '/../../config/database.php';

$query = mysqli_query($conn, "SELECT * FROM data_barang");

if (!$query) {
    die("Query gagal: " . mysqli_error($conn));
}
?>

<h2>Daftar Data Barang</h2>

<p>Berikut adalah data barang yang tersimpan di database.</p>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Kategori</th>
            <th>Nama Barang</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php if (mysqli_num_rows($query) > 0): ?>
            <?php while ($barang = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= htmlspecialchars($barang['id_barang']) ?></td>
                    <td><?= htmlspecialchars($barang['kategori']) ?></td>
                    <td><?= htmlspecialchars($barang['nama']) ?></td>
                    <td>Rp<?= number_format($barang['harga_beli'], 0, ',', '.') ?></td>
                    <td>Rp<?= number_format($barang['harga_jual'], 0, ',', '.') ?></td>
                    <td><?= htmlspecialchars($barang['stok']) ?></td>

                    <td>
                        <a href="index.php?page=user/edit&id=<?= urlencode($barang['id_barang']) ?>">
                            Edit
                        </a>

                        |

                        <form action="index.php?page=user/delete"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus barang ini?')"
                              style="display:inline;">

                            <input type="hidden"
                                   name="id"
                                   value="<?= htmlspecialchars($barang['id_barang']) ?>">

                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>

        <?php else: ?>
            <tr>
                <td colspan="7">Belum ada data barang.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
