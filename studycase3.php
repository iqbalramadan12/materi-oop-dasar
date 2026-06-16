<?php

class Manusia {
    public $nama;
    public $jenisKelamin;
    public $umur;

    public function __construct($nama, $jenisKelamin, $umur) {
        $this->nama = $nama;
        $this->jenisKelamin = $jenisKelamin;
        $this->umur = $umur;
    }

    public function makan() {
        return "$this->nama sedang makan.";
    }

    public function jalan() {
        return "$this->nama sedang berjalan.";
    }
}

class Siswa extends Manusia {
    public $namaSekolah;

    public function __construct($nama, $jk, $umur, $sekolah) {
        parent::__construct($nama, $jk, $umur);
        $this->namaSekolah = $sekolah;
    }

    public function belajar() {
        return "$this->nama sedang belajar di $this->namaSekolah.";
    }

    public function makan() {
        return parent::makan() . " $this->nama sedang makan di kantin sekolah.";
    }
}

$pakDono = new Manusia("Pak Dono", "Laki-laki", 45);
$tono = new Siswa("Tono", "Laki-laki", 7, "SD Cerdas Bangsa");

echo $pakDono->makan() . "<br>";
echo $tono->makan() . "<br>";
echo $tono->belajar();

?>
