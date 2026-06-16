<?php
class siswa {
    public $nama;
    const SEKOLAH = "SMK WIKRAMA BOGOR";
    public static $totalsiswa = 0;
    protected static $label = "SISWA UMUM";

    public function __construct($nama) {
        $this->nama = $nama;
        self::$totalsiswa++;
    }
    public static function perkenalan($objekSiswa) {
        return "Nama: " . $objekSiswa->nama . "
                ,Sekolah: " . self::SEKOLAH . "
                ,Status: " . static::$label;
    }
    public static function tampilkanTotal() {
        return "Total siswa saat ini: " . self::$totalsiswa . " siswa";
    }
}
class siswaBerprestasi extends siswa {
    public $prestasi;
    public function __construct($nama, $prestasi) {
        parent::__construct($nama);
        $this->prestasi = $prestasi;
    }
    protected static $label = "SISWA BERPRESTASI";
    public static function perkenalan($objekSiswa) {
        $infoParent = parent::perkenalan($objekSiswa);
        return $infoParent . " (Prestasi: " . $objekSiswa->prestasi . ")";
    }
}                                                                                                                                           
echo siswa::tampilkanTotal() . "<br>";
$andi = new siswa("Richou");
$budi = new siswa("Rafa");
$putri = new siswaBerprestasi("Dilan", "Juara Olimpiade Matematika");

echo siswaBerprestasi::perkenalan($putri) . "<br>";
echo siswa::tampilkanTotal() . "<br>";
?>