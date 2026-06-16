<?php
session_start();
class KelasRPL {
    public function __construct() {
        if (isset($_SESSION['data']) == false) {
            $_SESSION['data'] = [
                1 => ['nama' => 'Budi', 'nisn' => '101'],
                2 => ['nama' => 'Siti', 'nisn' => '102']
            ];
        }
    }

    public function tambah($id, $nama, $nisn) {
        $_SESSION['data'][$id] = ['nama' => $nama, 'nisn' => $nisn];
    }

    public function hapus($id) {
        unset($_SESSION['data'][$id]);
    }
}

$rpl = new KelasRPL();

if (isset($_POST['simpan'])) {
    $id = $_POST['id'] ? $_POST['id'] : time();
    $rpl->tambah($id, $_POST['nama'], $_POST['nisn']);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_GET['hapus'])) {
    $rpl->hapus($_GET['hapus']);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD Simpel</title>
</head>
<body>

<div id="box">
    <h3>Data Siswa</h3>

    <form action="" method="POST" id="formSiswa">
        <input type="hidden" name="id" id="id">
        <input type="text" name="nama" id="nama" placeholder="Nama" required>
        <input type="text" name="nisn" id="nisn" placeholder="NISN" required>
        <button type="submit" name="simpan" id="tombol">Tambah</button>
    </form>

    <br>

    <table id="tabel">
        <tr>
            <th>NISN</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($_SESSION['data'] as $id => $s): ?>
        <tr>
            <td><?= $s['nisn'] ?></td>
            <td><?= $s['nama'] ?></td>
            <td>
                <button onclick="isiForm('<?= $id ?>', '<?= $s['nama'] ?>', '<?= $s['nisn'] ?>')">Ubah</button>
                <a href="?hapus=<?= $id ?>">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    document.body.style.background = "yellow";
    document.getElementById("box").style.background = "white";
    document.getElementById("box").style.padding = "10px";
    document.getElementById("box").style.border = "2px solid red";
    document.getElementById("tabel").style.width = "100%";
    document.getElementById("tabel").style.border = "1px solid black";
});

function isiForm(id, nama, nisn) {
    document.getElementById('id').value = id;
    document.getElementById('nama').value = nama;
    document.getElementById('nisn').value = nisn;
    document.getElementById('tombol').innerText = 'Simpan';
}
</script>

</body>
</html>