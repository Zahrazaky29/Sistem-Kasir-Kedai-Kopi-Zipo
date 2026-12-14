
<?php

require_once 'model.php';
require_once 'database.php';

interface MetodePembayaran
{
    public function getNamaMetode(): string;

    public function hitungTotal(float $subtotal): float;

    public function bayar(float $totalTagihan, float $jumlahBayar): array;
}

class PembayaranTunai implements MetodePembayaran
{
    public function getNamaMetode(): string
    {
        return 'Tunai';
    }

    public function hitungTotal(float $subtotal): float
    {
        return $subtotal;
    }

    public function bayar(float $totalTagihan, float $jumlahBayar): array
    {
        if ($jumlahBayar < $totalTagihan) {
            throw new Exception('Uang pembayaran tidak mencukupi.');
        }

        return [
            'uang_dibayar' => $jumlahBayar,
            'kembalian' => $jumlahBayar - $totalTagihan,
            'status' => 'LUNAS'
        ];
    }
}

class PembayaranQRIS implements MetodePembayaran
{
    public function getNamaMetode(): string
    {
        return 'QRIS';
    }

    public function hitungTotal(float $subtotal): float
    {
        return $subtotal;
    }

    public function bayar(float $totalTagihan, float $jumlahBayar): array
    {
        return [
            'uang_dibayar' => $totalTagihan,
            'kembalian' => 0,
            'status' => 'LUNAS'
        ];
    }
}

class PembayaranTransfer implements MetodePembayaran
{
    public function getNamaMetode(): string
    {
        return 'Transfer Bank';
    }

    public function hitungTotal(float $subtotal): float
    {
        return $subtotal;
    }

    public function bayar(float $totalTagihan, float $jumlahBayar): array
    {
        return [
            'uang_dibayar' => $totalTagihan,
            'kembalian' => 0,
            'status' => 'LUNAS'
        ];
    }
}

class Kasir
{
    private PenyimpananTransaksi $penyimpanan;
    private MetodePembayaran $metodePembayaran;
    private array $keranjang = [];

    public function __construct(
        PenyimpananTransaksi $penyimpanan,
        MetodePembayaran $metodePembayaran
    ) {
        $this->penyimpanan = $penyimpanan;
        $this->metodePembayaran = $metodePembayaran;
    }

    public function tambahPesanan(Menu $item, int $jumlah = 1): void
    {
        if ($jumlah < 1) {
            throw new Exception('Jumlah pesanan minimal 1.');
        }

        $subtotal = $item->hitungSubtotal($jumlah);
        $hargaSatuan = intdiv($subtotal, $jumlah);

        $this->keranjang[] = [
            'nama_menu' => $item->getNama(),
            'kategori' => get_class($item),
            'varian' => $item->getInfoVarian(),
            'harga_satuan' => $hargaSatuan,
            'jumlah' => $jumlah,
            'subtotal' => $subtotal
        ];
    }

    public function hitungSubtotal(): float
    {
        $subtotal = 0;

        foreach ($this->keranjang as $item) {
            $subtotal += $item['subtotal'];
        }

        return $subtotal;
    }

    public function hitungTotalBayar(): float
    {
        return $this->metodePembayaran->hitungTotal(
            $this->hitungSubtotal()
        );
    }

    public function prosesTransaksi(
        string $namaPelanggan,
        float $jumlahBayar = 0
    ): array {
        if (empty($this->keranjang)) {
            throw new Exception('Keranjang pesanan masih kosong.');
        }

        if (trim($namaPelanggan) === '') {
            throw new Exception('Nama pelanggan harus diisi.');
        }

        $subtotal = $this->hitungSubtotal();
        $totalTagihan = $this->hitungTotalBayar();

        $hasilPembayaran = $this->metodePembayaran->bayar(
            $totalTagihan,
            $jumlahBayar
        );

        $dataTransaksi = [
            'id_transaksi' => 'TRX-' . date('YmdHis'),
            'tanggal' => date('Y-m-d H:i:s'),
            'nama_pelanggan' => $namaPelanggan,
            'pesanan' => $this->keranjang,
            'subtotal' => $subtotal,
            'total_bayar' => $totalTagihan,
            'metode_pembayaran' => $this->metodePembayaran->getNamaMetode(),
            'uang_dibayar' => $hasilPembayaran['uang_dibayar'],
            'kembalian' => $hasilPembayaran['kembalian'],
            'status' => $hasilPembayaran['status']
        ];

        $this->penyimpanan->simpan($dataTransaksi);

        $this->keranjang = [];

        return $dataTransaksi;
    }
}
