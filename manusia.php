<?php
class Manusia {
    private $nama;
    private $jenisKelamin;
    private $umur;
    private $tanggalLahir;

    public function setNama($nama) {
        $this->nama = ucwords(strtolower($nama));
    }

    public function getNama() {
        return $this->nama;
    }

    public function setJenisKelamin($jenisKelamin) {
        $jk = strtoupper($jenisKelamin);
        if ($jk != "P" && $jk != "L") {
            echo "Error: Jeniss kelamin harus antara P/L <br>";
        } else {
            $this->jenisKelamin = $jk;
        }
    }

    public function getJenisKelamin() {
        $map = [
            "P" => "Perempuan",
            "L" => "Laki-laki"
        ];
        return $map[$this->jenisKelamin] ?? "-";
    }

    public function setUmur($umur) {
        if (!is_numeric($umur) || $umur < 0 || floor($umur) != $umur) {
            echo "Error: Umur tidak valid! <br>";
        } else {
            $this->umur = $umur;
        }
    }

    public function getUmur() {
        return $this->umur;
    }

    public function setTanggalLahir($tanggalLahir) {
        $this->tanggalLahir = $tanggalLahir;
    }

    public function getTanggalLahir() {
        if (!$this->tanggalLahir) return "-";

        $bulan = [
            1 => "Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];
        $waktu = strtotime($this->tanggalLahir);
        $tgl = date('d', $waktu);
        $bln = (int)date('m', $waktu);
        $thn = date('Y', $waktu);

        $namaBulan = $bulan[$bln] ?? "Bulan Salah";
        return $tgl . " " . $namaBulan . " " . $thn;
    }
    public function makan() {
        return $this->nama . " sedang makan nasi padang.";
    }
    public function jalan() {
        return $this->nama . " sedang berjalan santai.";
    }
    public function belajar() {
        return $this->nama . " yang berumur " . $this->umur . " tahun sedang belajar PHP.";
    }
    public function biodata() {
        return "Nama Lengkap: {$this->getNama()} <br> 
                Jenis Kelamin: {$this->getJenisKelamin()} <br> 
                Umur: {$this->getUmur()} <br> 
                Tanggal Lahir: {$this->getTanggalLahir()}";
    }
}

$manusia = new Manusia ();
$manusia->setNama("Iqbal Ramadan");
$manusia->setJenisKelamin("L");
$manusia->setUmur(15);
$manusia->setTanggalLahir("2009-12-28");

echo $manusia->biodata();

?>
