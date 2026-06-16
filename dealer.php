<?php
class Kendaraan {
    public $model;
    const DEALER = "Indo Jaya Motor";
    public static $stokUnit = 0;
    protected static $kategori = "UNIT REGULER";

    public function __construct($model) {
        $this->model = $model;
        self::$stokUnit++;
    }
    public static function cekUnit($objekKendaraan) {
        return "Unit: " . $objekKendaraan->model . "
               ,Dealer: " . self::DEALER . "
               ,Status: " . static::$kategori;
    }
    public static function totalStok() {
        return "Total stok di dealer: " . self::$stokUnit . " unit";
    }
}
class MobilMewah extends Kendaraan {
    public $garansi;
    public function __construct($model, $garansi) {
        parent::__construct($model);
        $this->garansi = $garansi;
    }

    protected static $kategori = "UNIT PREMIUM LIFESTYLE";
    public static function cekUnit($objekKendaraan) {
        $infoParent = parent::cekUnit($objekKendaraan);
        return $infoParent . " (Garansi Khusus: " . $objekKendaraan->garansi . ")";
    }
}
echo Kendaraan::totalStok() ;
$avanza = new Kendaraan("Avanza");
$brio = new Kendaraan("Brio");
$ferrari = new MobilMewah("Ferrari", "10 Tahun");

echo Kendaraan::cekUnit($avanza)."</br>";
echo MobilMewah::cekUnit($ferrari)."</br>";
echo Kendaraan::cekUnit($brio);
echo Kendaraan::totalStok(); 