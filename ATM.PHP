<?php
abstract class MesinATM {
    abstract public function prosesTransaksi();

    public function tampilkanSapaan() {
        echo "Selamat Datang di ATM";
    }
}
class TarikTunai extends MesinATM {
    public function prosesTransaksi() {
        echo "Uang sedang disiapkan... Silakan ambil uang Anda";
    }
}
class CekSaldo extends MesinATM {
    public function prosesTransaksi() {
        echo "Menghubungkan ke database... Saldo Anda adalah Rp 5.000.000";
    }
}
$kartu1 = new TarikTunai();
$kartu1->tampilkanSapaan();
$kartu1->prosesTransaksi();

$kartu2 = new CekSaldo();
$kartu2->tampilkanSapaan();
$kartu2->prosesTransaksi();
