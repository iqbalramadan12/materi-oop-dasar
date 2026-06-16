<?php

class PaketLiburan {
    protected $tujuan;
    protected $hargaDasar;

    public function __construct($tujuan, $hargaDasar) {
        $this->tujuan = $tujuan;
        $this->hargaDasar = $hargaDasar;
    }

    public function getTujuan() {
        return ucwords(strtolower($this->tujuan));
    }
}

class PaketAlam extends PaketLiburan {
    private $biayaAsuransi;

    public function setAsuransi($biaya) {
        if ($biaya >= 0 && $biaya <= 500000) {
            $this->biayaAsuransi = $biaya;
        } else {
            echo "Biaya asuransi tidak valid!<br>";
        }
        
    }

    public function hitungTotal() {
        return $this->hargaDasar + $this->biayaAsuransi;
    }

    public function tampilData() {
        echo "--- Paket Alam ---<br>";
        echo "Destinasi: " . $this->getTujuan() . "<br>";
        echo "Harga Dasar: " . $this->hargaDasar . "<br>";
        echo "Biaya Asuransi: " . $this->biayaAsuransi . "<br>";
        echo "Total Biaya: " . $this->hitungTotal() . "<br><br>";
    }
}

class PaketMewah extends PaketLiburan {
    private $levelMewah;

    public function setLevel($angka) {
        if ($angka >= 1 && $angka <= 3) {
            $this->levelMewah = $angka;
        } else {
            echo "Level mewah hanya tersedia 1-3.<br>";
        }
    }

    public function getFasilitas() {
        if ($this->levelMewah == 1) return "Silver Lounge";
        if ($this->levelMewah == 2) return "Gold Suite";
        if ($this->levelMewah == 3) return "Diamond Private Butler";
    }

    public function tampilData() {
        echo "--- Paket Mewah ---<br>";
        echo "Destinasi: " . $this->getTujuan() . "<br>";
        echo "Harga Dasar: " . $this->hargaDasar . "<br>";
        echo "Fasilitas: " . $this->getFasilitas() . "<br><br>";
    }
}

$alam = new PaketAlam("gunung rinjani", 1500000);
$alam->setAsuransi(600000);
$alam->setAsuransi(200000);
$alam->tampilData();

$mewah = new PaketMewah("maldives", 10000000);
$mewah->setLevel(5);
$mewah->setLevel(3);
$mewah->tampilData();

?>
