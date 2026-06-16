<?php 
class Barang{
    private $nama;
    private $harga;

    public function setNama($nama){
        $this->nama = $nama;
    } 
    public function getNama(){
        return $this->nama;
    }

    public function setHarga($harga){
        if ($harga < 0) {
            echo "Eror ,Harga tidak boleh negatif!";
        } else {
            $this->harga = $harga;
        }

    }
    public function getHarga(){
        return "Rp" . number_format($this->harga, 0, ',', '.');
    }
} 
$kopi = new Barang();
$kopi -> setNama("Kopi Americano");
$kopi -> setHarga(25000);


echo "Nama barang: " . $kopi -> getNama() . "<br>";
echo "Harga: " . $kopi -> getHarga() . "<br>";
?>