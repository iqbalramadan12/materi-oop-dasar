<?php

class Manusia {
    public $nama;

    public function __construct($nama) {
        $this->nama = $nama;
    }

    public function tampilkanPeran() {
        return $this->nama . " adalah seorang Manusia.";
    }
}
class Anak extends Manusia {
    public function tampilkanPeran() {
        return $this->nama . " adalah seorang Anak yang berbakti di rumah.";
    }
}
class Siswa extends Manusia {
    public function tampilkanPeran() {
        return $this->nama . " adalah seorang Siswa yang rajin di sekolah.";
    }
}
$tonoRumah = new Anak("Tono");
$tonoSekolah = new Siswa("Tono");

echo $tonoRumah->tampilkanPeran() rad2deg(). "<br>";
echo $tonoSekolah->tampilkanPeran();

?>