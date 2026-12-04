<?php
require_once 'Model.php';
require_once 'Service.php';
require_once 'Database.php';

$storage = new Database();

$struk = null;

// Proses saat tombol "Bayar Sekarang" ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produkDipilih = $_POST['produk'];
    $varian        = $_POST['varian'];
    $jumlah        = (int) $_POST['jumlah'];
    $metodeDipilih = $_POST['metode'];

    // 1. Instansiasi objek Menu (Polymorphism & Liskov Substitution)
    if ($produkDipilih === 'aren') {
        $item = new Kopi("Kopi Susu Gula Aren", 18000, $varian);
    } elseif ($produkDipilih === 'americano') {
        $item = new Kopi("Iced Americano", 15000, $varian);
    } else {
        $pakaiTopping = ($varian === 'Large');
        $item = new Snack("Croissant Cokelat", 15000, $pakaiTopping);
    }

    // 2. Instansiasi objek MetodePembayaran (Open/Closed Principle)
    if ($metodeDipilih === 'qris') {
        $pembayaran = new BayarQRIS();
    } else {
        $pembayaran = new BayarTunai();
    }

    // 3. Jalankan proses kasir & otomatis simpan ke Firebase (Dependency Inversion)
    $kasir = new Kasir($item, $pembayaran, $storage);
    $struk = $kasir->prosesTransaksi($jumlah);
}

// Ambil seluruh riwayat transaksi dari Firebase untuk ditampilkan di tabel
$riwayatTransaksi = $storage->ambilSemua();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Kedai Kopi - OOP, SOLID & Firebase</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="wrapper">
        <!-- BAGIAN 1: FORM KASIR -->
        <div class="card">
            <h2>Kasir Kedai Kopi</h2>
            <p class="subtitle">OOP • SOLID • Firebase Realtime DB</p>

            <form method="POST">
                <label for="produk">Pilih Menu:</label>
                <select name="produk" id="produk" required>
                    <option value="aren">Kopi Susu Gula Aren (Rp 18.000)</option>
                    <option value="americano">Iced Americano (Rp 15.000)</option>
                    <option value="croissant">Croissant Cokelat (Rp 15.000)</option>
                </select>

                <label for="varian">Varian / Ukuran:</label>
                <select name="varian" id="varian" required>
                    <option value="Regular">Regular / Original</option>
                    <option value="Large">Large (+Rp 5.000) / Ekstra Topping (+Rp 3.000)</option>
                </select>

                <label for="jumlah">Jumlah Pesanan:</label>
                <input type="number" name="jumlah" id="jumlah" value="1" min="1" required>

                <label for="metode">Metode Pembayaran:</label>
                <select name="metode" id="metode" required>
                    <option value="qris">QRIS (Promo Diskon Rp 2.000 min. 20rb)</option>
                    <option value="tunai">Tunai (Cash)</option>
                </select>

                <button type="submit">Bayar Sekarang</button>
            </form>

            <!-- BAGIAN 2: STRUK PEMBAYARAN -->
            <?php if ($struk): ?>
                <div class="receipt">
                    <div class="receipt-header">
                        <h3>Struk Pembayaran</h3>
                        <span class="badge <?= $struk['tersimpan_cloud'] ? 'badge-success' : 'badge-error' ?>">
                            <?= $struk['tersimpan_cloud'] ? '✓ Tersimpan di Firebase' : '✕ Gagal Simpan Cloud' ?>
                        </span>
                    </div>
                    <p><strong>Menu:</strong> <?= htmlspecialchars($struk['nama_item']) ?> (x<?= $struk['jumlah'] ?>)</p>
                    <p><strong>Detail:</strong> <?= htmlspecialchars($struk['varian']) ?></p>
                    <p><strong>Subtotal:</strong> Rp <?= number_format($struk['subtotal'], 0, ',', '.') ?></p>
                    <p><strong>Pembayaran:</strong> <?= htmlspecialchars($struk['metode']) ?></p>
                    <hr>
                    <p class="grand-total">Total Bayar: Rp <?= number_format($struk['total_akhir'], 0, ',', '.') ?></p>
                </div>
            <?php endif; ?>
        </div>

        <!-- BAGIAN 3: RIWAYAT TRANSAKSI DARI FIREBASE -->
        <div class="card history-card">
            <h3>Riwayat Transaksi (Firebase Cloud)</h3>
            <?php if (!empty($riwayatTransaksi)): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Menu</th>
                                <th>Jml</th>
                                <th>Metode</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_reverse($riwayatTransaksi) as $trx): ?>
                                <tr>
                                    <td><?= htmlspecialchars($trx['waktu_transaksi'] ?? '-') ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($trx['nama_item'] ?? '-') ?></strong><br>
                                        <small><?= htmlspecialchars($trx['varian'] ?? '') ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($trx['jumlah'] ?? 1) ?></td>
                                    <td><?= htmlspecialchars($trx['metode'] ?? '-') ?></td>
                                    <td class="text-right">Rp <?= number_format($trx['total_akhir'] ?? 0, 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="empty-state">Belum ada transaksi tercatat di Firebase.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
