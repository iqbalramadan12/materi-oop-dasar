<?php
class Mobil {
    public $merk;
    public $status = "berhenti";

 
    public function jalankanMobil($kecepatan) {

        $this->status = ($kecepatan > 50) ? "berjalan" : "berhenti";
    }
}

$mobil = new Mobil();
$mobil->merk = "Alphard";

$kecepatanInput = 60; 
$mobil->jalankanMobil($kecepatanInput);

echo "Mobil " . $mobil->merk . " dengan kecepatan " . $kecepatanInput . " km/jam sedang " . $mobil->status;
?>