
<?php

abstract class Menu
{
    protected string $nama;
    protected int $hargaDasar;

    public function __construct(string $nama, int $hargaDasar)
    {
        $this->nama = $nama;
        $this->hargaDasar = $hargaDasar;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getHargaDasar(): int
    {
        return $this->hargaDasar;
    }

    abstract public function hitungSubtotal(int $jumlah): int;

    abstract public function getInfoVarian(): string;
}

class Kopi extends Menu
{
    private string $ukuran;

    public function __construct(
        string $nama,
        int $hargaDasar,
        string $ukuran = 'Regular'
    ) {
        parent::__construct($nama, $hargaDasar);
        $this->ukuran = $ukuran;
    }

    public function hitungSubtotal(int $jumlah): int
    {
        $tambahan = ($this->ukuran === 'Large') ? 5000 : 0;

        return ($this->hargaDasar + $tambahan) * $jumlah;
    }

    public function getInfoVarian(): string
    {
        return $this->ukuran;
    }
}

class Snack extends Menu
{
    private bool $pakaiTopping;

    public function __construct(
        string $nama,
        int $hargaDasar,
        bool $pakaiTopping = false
    ) {
        parent::__construct($nama, $hargaDasar);
        $this->pakaiTopping = $pakaiTopping;
    }

    public function hitungSubtotal(int $jumlah): int
    {
        $tambahan = $this->pakaiTopping ? 3000 : 0;

        return ($this->hargaDasar + $tambahan) * $jumlah;
    }

    public function getInfoVarian(): string
    {
        return $this->pakaiTopping ? 'Dengan Topping' : 'Tanpa Topping';
    }
}
