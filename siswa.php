<?php
class Siswa {
    private $nama;
    private $kelas;
    private $nilai;

    public function setNama($nama) {
        $this->nama = $nama;
    }
    public function setKelas($kelas) {
        if ($kelas == 10 || $kelas == 11 || $kelas == 12) {
            $this->kelas = $kelas;
        } else {
            echo "Kelas harus antara 10/11/12 <br>";
        }
    }
    public function setNilai($nilai) {
        if ($nilai >= 0 && $nilai <= 100) {
            $this->nilai = $nilai;
        } else {
            echo "error nilai harus antara 0-100 <br>";
        }
    }
    public function getNama() {
        return $this->nama;
    }
    public function getKelas() {
        if ($this->kelas == 10) {
            return "X";
        } elseif ($this->kelas == 11) {
            return "XI";
        } elseif ($this->kelas == 12) {
            return "XII";
        }
    }
    public function tampilData() {
        echo "Nama : " . $this->getNama() . "<br>";
        echo "Kelas : " . $this->getKelas() . "<br>";
        echo "Nilai : " . $this->nilai . "<br>";
    }
}
$siswa1 = new Siswa();
$siswa1->setNama("iqbal");
$siswa1->setKelas(11);
$siswa1->setNilai(85);

echo "<br>";
$siswa1->tampilData();

?>