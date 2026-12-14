<?php

require_once 'service.php';

$storage = null;
$riwayatTransaksi = [];
$struk = null;
$error = '';

try {
    $storage = new Database();
    $riwayatTransaksi = $storage->ambilSemua();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $namaPelanggan = trim($_POST['nama_pelanggan'] ?? '');
        $produk = $_POST['produk'] ?? '';
        $varian = $_POST['varian'] ?? '';
        $jumlah = (int) ($_POST['jumlah'] ?? 1);
        $metode = $_POST['metode'] ?? '';
        $uangDibayar = (float) ($_POST['uang_dibayar'] ?? 0);

        if ($produk === 'kopi_aren') {
            $item = new Kopi('Kopi Aren', 18000, $varian);
        } elseif ($produk === 'americano') {
            $item = new Kopi('Americano', 15000, $varian);
        } elseif ($produk === 'butterscotch') {
            $item = new Kopi('Butterscotch', 22000, $varian);
        } elseif ($produk === 'kopi_pandan') {
            $item = new Kopi('Kopi Pandan', 21000, $varian);
        } elseif ($produk === 'kopi_susu') {
            $item = new Kopi('Kopi Susu', 15000, $varian);
        } elseif ($produk === 'kopi_moka') {
            $item = new Kopi('Kopi Moka', 17000, $varian);
        }
         elseif ($produk === 'croissant') {
            $pakaiTopping = ($varian === 'Dengan Topping');
            $item = new Snack('Croissant', 12000, $pakaiTopping);
        } else {
            throw new Exception('Silakan pilih menu terlebih dahulu.');
        }

        if ($metode === 'qris') {
            $pembayaran = new PembayaranQRIS();
        } elseif ($metode === 'transfer') {
            $pembayaran = new PembayaranTransfer();
        } elseif ($metode === 'tunai') {
            $pembayaran = new PembayaranTunai();
        } else {
            throw new Exception('Silakan pilih metode pembayaran.');
        }

        $kasir = new Kasir($storage, $pembayaran);

        $kasir->tambahPesanan($item, $jumlah);

        $struk = $kasir->prosesTransaksi(
            $namaPelanggan,
            $uangDibayar
        );

        $riwayatTransaksi = $storage->ambilSemua();
    }

} catch (Throwable $e) {
    $error = $e->getMessage();
}

function rupiah($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Kedai Kopi Zipo</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f1ed;
            margin: 0;
            padding: 25px;
            color: #333;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        h1, h2 {
            color: #56351e;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 22px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }

        label {
            display: block;
            margin-top: 13px;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 7px;
        }

        button {
            margin-top: 18px;
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            background: #704523;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #4e2e18;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #704523;
            color: white;
        }

        .error {
            background: #ffe1e1;
            color: #a00000;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .success {
            background: #e1f5e5;
            padding: 15px;
            border-radius: 8px;
        }

        @media (max-width: 600px) {
            body {
                padding: 12px;
            }

            .card {
                padding: 15px;
                overflow-x: auto;
            }

            table {
                min-width: 500px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Kasir Kedai Kopi Zipo</h1>
    <p>Selamat datang di sistem kasir Kedai Kopi Zipo.</p>

    <?php if ($error !== ''): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <h2>Form Pemesanan</h2>

        <form method="POST">

            <label>Nama Pelanggan</label>
            <input
                type="text"
                name="nama_pelanggan"
                placeholder="Masukkan nama pelanggan"
                required
            >

            <label>Pilih Menu</label>
            <select name="produk" id="produk" required>
                <option value="">-- Pilih Menu --</option>
                <option value="kopi_aren">Kopi Aren - Rp 18.000</option>
                <option value="americano">Americano - Rp 15.000</option>
                <option value="butterscotch">Butterscotch - Rp 22.000</option>
                <option value="kopi_pandan">Kopi Pandan - Rp 21.000</option>
                <option value="kopi_susu">Kopi Susu - Rp 15.000</option>
                <option value="kopi_moka">Kopi Moka - Rp 17.000</option>
                <option value="croissant">Croissant - Rp 12.000</option>
            </select>

            <label>Varian</label>
            <select name="varian" id="varian" required>
                <option value="Regular">Regular</option>
                <option value="Large">Large (+Rp 5.000)</option>
            </select>

            <label>Jumlah Pesanan</label>
            <input
                type="number"
                name="jumlah"
                min="1"
                value="1"
                required
            >

            <label>Metode Pembayaran</label>
            <select name="metode" id="metode" required>
                <option value="">-- Pilih Pembayaran --</option>
                <option value="tunai">Tunai</option>
                <option value="qris">QRIS (Simulasi)</option>
                <option value="transfer">Transfer Bank (Simulasi)</option>
            </select>

            <div id="bagianTunai">
                <label>Uang Dibayar</label>
                <input
                    type="number"
                    name="uang_dibayar"
                    min="0"
                    placeholder="Masukkan jumlah uang"
                >
            </div>

            <button type="submit">Proses Transaksi</button>

        </form>
    </div>

    <?php if ($struk !== null): ?>

        <div class="card">
            <h2>Struk Pembayaran</h2>

            <div class="success">
                <strong>Transaksi berhasil disimpan!</strong>
            </div>

            <p>
                <strong>ID Transaksi:</strong>
                <?= htmlspecialchars($struk['id_transaksi']) ?>
            </p>

            <p>
                <strong>Nama Pelanggan:</strong>
                <?= htmlspecialchars($struk['nama_pelanggan']) ?>
            </p>

            <p>
                <strong>Tanggal:</strong>
                <?= htmlspecialchars($struk['tanggal']) ?>
            </p>

            <table>
                <tr>
                    <th>Menu</th>
                    <th>Varian</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>

                <?php foreach ($struk['pesanan'] as $pesanan): ?>
                    <tr>
                        <td><?= htmlspecialchars($pesanan['nama_menu']) ?></td>
                        <td><?= htmlspecialchars($pesanan['varian']) ?></td>
                        <td><?= $pesanan['jumlah'] ?></td>
                        <td><?= rupiah($pesanan['subtotal']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <p>
                <strong>Total:</strong>
                <?= rupiah($struk['total_bayar']) ?>
            </p>

            <p>
                <strong>Metode Pembayaran:</strong>
                <?= htmlspecialchars($struk['metode_pembayaran']) ?>
            </p>

            <p>
                <strong>Uang Dibayar:</strong>
                <?= rupiah($struk['uang_dibayar']) ?>
            </p>

            <p>
                <strong>Kembalian:</strong>
                <?= rupiah($struk['kembalian']) ?>
            </p>

            <p>
                <strong>Status:</strong>
                <?= htmlspecialchars($struk['status']) ?>
            </p>
        </div>

    <?php endif; ?>

    <div class="card">
        <h2>Riwayat Transaksi</h2>

        <?php if (empty($riwayatTransaksi)): ?>

            <p>Belum ada transaksi.</p>

        <?php else: ?>

            <table>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Pembayaran</th>
                    <th>Total</th>
                </tr>

                <?php foreach ($riwayatTransaksi as $transaksi): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($transaksi['id_transaksi']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($transaksi['nama_pelanggan']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($transaksi['tanggal']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($transaksi['metode_pembayaran']) ?>
                        </td>

                        <td>
                            <?= rupiah($transaksi['total_bayar']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

            </table>

        <?php endif; ?>
    </div>

</div>

<script>
    const produk = document.getElementById('produk');
    const varian = document.getElementById('varian');
    const metode = document.getElementById('metode');
    const bagianTunai = document.getElementById('bagianTunai');

    function aturVarian() {
        if (produk.value === 'croissant') {
            varian.innerHTML = `
                <option value="Tanpa Topping">Tanpa Topping</option>
                <option value="Dengan Topping">Dengan Topping (+Rp 3.000)</option>
            `;
        } else {
            varian.innerHTML = `
                <option value="Regular">Regular</option>
                <option value="Large">Large (+Rp 5.000)</option>
            `;
        }
    }

    function aturPembayaran() {
        bagianTunai.style.display =
            metode.value === 'tunai' ? 'block' : 'none';
    }

    produk.addEventListener('change', aturVarian);
    metode.addEventListener('change', aturPembayaran);

    aturVarian();
    aturPembayaran();
</script>

</body>
</html>
