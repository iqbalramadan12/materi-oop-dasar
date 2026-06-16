<?php
    class produk {
        public $namabarang;
        public $harga;

        public function formatHarga() {
        return $this->namabarang  .  " dengan harga " . $this->harga;
        }
    }
$laptop = new produk();
$laptop->namabarang = "asus";
$laptop->harga = 10000;

$mouse = new produk();
$mouse->namabarang = "mouse";
$mouse->harga= 5000;

echo $laptop->formatharga()."<br>";
echo $mouse->formatharga();
?>