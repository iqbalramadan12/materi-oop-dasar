<?php
abstract class user {
    protected $nama;
    public $nohp;
    public function setnama($nama){ $this->nama = $nama; }
    public function getnama(){ return $this->nama; }
    abstract public function getstatus();
}

class pelanggan extends user {
    public $poin = 0; 
    public function getstatus() { return "Status: Pelanggan " . $this->getnama() . " Aktif"; }
    public function belanja($total) { $this->poin += floor($total / 10000); }
}

class layanan {
    public $paket;
    public function __construct($paket) { $this->paket = $paket; }
    public function gettarif(){
        $p = strtolower($this->paket);
        if ($p == "goride premium") return 2500;
        if ($p == "goride prioritas" || $p == "goride priortas") return 3000;
        if ($p == "gocar") return 4500;
        if ($p == "gocar xl") return 6000;
        if ($p == "gofood") return 2000;
        return 0;
    }
}

class voucher {
    public $kodevoucher;
    public $diskonpersen;
    public function __construct($kode) {
        $this->kodevoucher = strtoupper($kode);
        $this->diskonpersen = $this->hitungdiskon();
    }
    public function hitungdiskon() {
        if ($this->kodevoucher == 'HEMAT10') return 10;
        if ($this->kodevoucher == 'HEMAT20') return 20;
        if ($this->kodevoucher == 'HEMAT30') return 30;
        return 0;
    }
}

abstract class pembayaran {
    abstract public function getmetode();
    abstract public function getbiayaadmin();
}
class ewallet extends pembayaran {
    public function getmetode() { return "E-Wallet"; }
    public function getbiayaadmin() { return 1000; }
}
class transferbank extends pembayaran {
    public function getmetode() { return "Transfer Bank"; }
    public function getbiayaadmin() { return 2500; }
}
class cash extends pembayaran {
    public function getmetode() { return "Cash"; }
    public function getbiayaadmin() { return 0; }
}

class transaksi {
    public $pelanggan, $layanan, $pembayaran, $voucher, $jaraktempuh;
    private static $totaltransaksi = 0;

    public function __construct($pel, $lay, $pem, $vouch, $jarak) {
        $this->pelanggan = $rel = $pel; $this->layanan = $lay; 
        $this->pembayaran = $pem; $this->voucher = $vouch; $this->jaraktempuh = $jarak;
        $this->validasi();
        self::$totaltransaksi++;
    }
    public static function get_total_transaksi() { return self::$totaltransaksi; }
    
    private function validasi() {
        if (empty($this->pelanggan->getnama())) throw new Exception("Nama tidak boleh kosong!");
        if ($this->jaraktempuh <= 0) throw new Exception("Jarak harus lebih dari 0!");
        if ($this->voucher->kodevoucher !== "" && !in_array($this->voucher->kodevoucher, ['HEMAT10', 'HEMAT20', 'HEMAT30'])) throw new Exception("Voucher tidak valid!");
        if (strlen($this->pelanggan->nohp) < 10) throw new Exception("Nomor HP minimal 10 digit!");
    }

    public function hitungsubtotal() { return $this->jaraktempuh * $this->layanan->gettarif(); }
    public function hitungdiskonmember() { return ($this->hitungsubtotal() > 50000) ? $this->hitungsubtotal() * 0.05 : 0; }
    public function hitungdiskonvoucher() { return $this->hitungsubtotal() * ($this->voucher->diskonpersen / 100); }
    public function hitungtotal() {
        return $this->hitungsubtotal() - $this->hitungdiskonmember() - $this->hitungdiskonvoucher() + $this->pembayaran->getbiayaadmin();
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Transaksi</title></head>
<body>
    <form action="" method="POST">
        Nama: <input type="text" name="nama" required><br>
        No HP: <input type="text" name="nohp" required><br>
        Layanan: 
        <select name="layanan">
            <option value="Goride Premium">Goride Premium</option>
            <option value="Goride prioritas">Goride Prioritas</option>
            <option value="gocar">Gocar</option>
            <option value="gocar xl">Gocar XL</option>
            <option value="gofood">Gofood</option>
        </select><br>
        Jarak: <input type="number" name="jarak" step="0.1" required><br>
        Metode: 
        <select name="pembayaran">
            <option value="ewallet">E-Wallet</option>
            <option value="transferbank">Transfer Bank</option>
            <option value="cash">Cash</option>
        </select><br>
        Voucher: <input type="text" name="voucher"><br>
        <button type="submit" name="proses">Hitung</button>
    </form>

    <?php
    if (isset($_POST['proses'])) {
        try {
            $p = new pelanggan(); $p->setnama($_POST['nama']); $p->nohp = $_POST['nohp'];
            $l = new layanan($_POST['layanan']);