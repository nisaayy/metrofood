<?php
// Koneksi ke database
include 'config.php';

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Ambil ID pesanan dari parameter URL
$id_pesanan = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data pesanan
$query_pesanan = "SELECT * FROM pesanan WHERE id = $id_pesanan";
$result_pesanan = $koneksi->query($query_pesanan);
$data_pesanan = $result_pesanan->fetch_assoc();

// Ambil detail produk yang dipesan
$query_detail = "SELECT * FROM detail_pesanan WHERE id_pesanan = $id_pesanan";
$result_detail = $koneksi->query($query_detail);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pesanan</title>
    <style>
        body { font-family: Arial; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #aaa; padding: 8px; text-align: center; }
        th { background-color: #eee; }
    </style>
</head>
<body>

<h2>Detail Pesanan</h2>

<?php if ($data_pesanan): ?>
    <p><strong>Nama Pelanggan:</strong> <?= htmlspecialchars($data_pesanan['nama_pelanggan']) ?></p>
    <p><strong>Tanggal Pesan:</strong> <?= htmlspecialchars($data_pesanan['tanggal_pesan']) ?></p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $total = 0;
            while ($row = $result_detail->fetch_assoc()):
                $subtotal = $row['jumlah'] * $row['harga'];
                $total += $subtotal;
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                </tr>
            <?php endwhile; ?>
            <tr>
                <td colspan="4"><strong>Total</strong></td>
                <td><strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></td>
            </tr>
        </tbody>
    </table>

<?php else: ?>
    <p>Data pesanan tidak ditemukan.</p>
<?php endif; ?>

</body>
</html>

<?php $conn->close(); ?>
