<?php
class Login {
    public $nama;

    public function __construct($nama) {
        $this->nama = $nama;
        echo "Selamat datang, " . $this->nama . "<br>";
    }
    public function __destruct(){
        echo "Terima kasih sudah berkunjung, " . $this->nama;
    }
}
$panggil = new Login("Dimas");
?>