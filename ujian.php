<?php
abstract class Perangkat {
    protected $kategori;

    public function __construct($kategori) {
        $this->kategori = $kategori;
    }

    abstract public function getKategori();
}

class sewaiphone extends Perangkat {
    public $model;
    const PERUSAHAAN = "ip store";
    public static $stokunit = 0;
    protected static $merek = "Apple iPhone";
    private $harga;

    public function __construct($model) {
        parent::__construct("Smartphone");
        $this->model = $model;
        self::$stokunit++;
    }
    public function __destruct() {
    }
    public static function cekbarang($objekiphone) {
        return "Unit: " . $objekiphone->model . "  
        Dealer: " . self::PERUSAHAAN . " 
        Status: " . static::$merek;
    }

    public function setHarga($harga) {
        if ($harga < 0) {
            echo "Harga gak boleh minus!<br>";
        } else {
            $this->harga = $harga;
        }
    }

    public function getHarga() {
        return "Rp" . number_format($this->harga, 0, ',', '.');
    }

    public static function totalStok() {
        return "Total stok di perusahaan: " . self::$stokunit . " unit<br>";
    }

    public function getKategori() {
        return "Kategori: " . $this->kategori . "<br>";
    }

    public function hitungDenda($hariTerlambat) {
        $denda = $hariTerlambat * 50000;
        return "Denda telat $hariTerlambat hari: Rp" . number_format($denda, 0, ',', '.') . "<br>";
    }
}

class detail {
    public function detailip() {
        echo "Detail iPhone: ";
    }
}

final class premium extends detail {
    final public function detailip() { 
        parent::detailip(); 
        echo "Kelas Atas/Premium<br>";
    }
}

function prosesDenda($objek, $hari) {
    echo "Info pembayaran: " . $objek->hitungDenda($hari);
}


echo sewaiphone::totalStok();
$ip14 = new sewaiphone("iPhone 14 Pro");
echo sewaiphone::totalStok();
echo sewaiphone::cekbarang($ip14) . "<br>";

$ip14->setHarga(15000000);
echo "Harga sewa " . $ip14->model . ": " . $ip14->getHarga() . "<br>";

$infoPremium = new premium();
$infoPremium->detailip();

echo $ip14->getKategori();
prosesDenda($ip14, 4); 

?>