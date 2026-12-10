
<?php

interface PenyimpananTransaksi
{
    public function simpan(array $dataTransaksi): bool;

    public function ambilSemua(): array;
}

class Database implements PenyimpananTransaksi
{
    private PDO $koneksi;

    public function __construct()
    {
        $host = 'localhost';
        $dbname = 'kasir_kedai_kopi';
        $username = 'root';
        $password = '';

        $this->koneksi = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password
        );

        $this->koneksi->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );
    }

    public function simpan(array $dataTransaksi): bool
    {
        $sql = "INSERT INTO transaksi
        (
            id_transaksi,
            tanggal,
            nama_pelanggan,
            pesanan,
            subtotal,
            total_bayar,
            metode_pembayaran,
            uang_dibayar,
            kembalian,
            status
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->koneksi->prepare($sql);

        return $stmt->execute([
            $dataTransaksi['id_transaksi'],
            $dataTransaksi['tanggal'],
            $dataTransaksi['nama_pelanggan'],
            json_encode($dataTransaksi['pesanan']),
            $dataTransaksi['subtotal'],
            $dataTransaksi['total_bayar'],
            $dataTransaksi['metode_pembayaran'],
            $dataTransaksi['uang_dibayar'],
            $dataTransaksi['kembalian'],
            $dataTransaksi['status']
        ]);
    }

    public function ambilSemua(): array
    {
        $sql = "SELECT * FROM transaksi ORDER BY id DESC";

        $stmt = $this->koneksi->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
