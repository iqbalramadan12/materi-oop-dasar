<?php

class Manusia {
    private $saldoBank;

    public function __construct($saldoAwal) {
        $this->saldoBank = $saldoAwal;
    }

    public function getSaldo() {
        return "Saldo saat ini: Rp " . $this->saldoBank;
    }

    public function setSetorTunai($jumlah) {
        $this->saldoBank += $jumlah;
    }
}
$pakDono = new Manusia(5000);
echo $pakDono->getSaldo() . "<br>"; 
$pakDono->setSetorTunai(2000);
echo $pakDono->getSaldo();

?>
