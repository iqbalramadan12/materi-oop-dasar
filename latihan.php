<?php
class DataManusia {
    public $globalnama;
    private $namabapak;
    protected $jumlahuang;

    public function setNama($lokalnama) {
        $this->globalnama = $lokalnama;
    }

    public function getNama() {
        return $this->globalnama;
    }
}
$manusia1 = new DataManusia();
$manusia1->setNama("Dilan");

echo $manusia1->getNama(); 
?>