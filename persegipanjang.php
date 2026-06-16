<?php
class persegipanjang {
    public $panjang;
    public $lebar;
    public function hitungluas() {
        return $this->panjang * $this->lebar;
    }
}
$kotak = new persegipanjang();
$kotak->panjang = 10;
$kotak->lebar = 5;
echo $kotak->hitungluas();
?>
