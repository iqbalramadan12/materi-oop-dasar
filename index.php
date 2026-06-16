<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .box {
            border: 1px solid black;
            padding: 10px 20px;
            width: 500px;
            display: block;
            margin: 10% auto;
        }
    </style>
</head>
<body>
<div class="box">
    <h1 style="text-align: center;">Daftar Pesanan</h1>
<?php
    $pesanan = [
        [ "Nama" => "Nasi Goreng", "Kategori" => "Makanan", "jumlah" => 3 ],
        [ "Nama" => "Es Teh", "Kategori" => "Minuman", "jumlah" => null ],
        [ "Nama" => "Kerupuk", "Kategori" => "Cemilan", "jumlah" => 2 ]
    ];

    echo "<ol>";
    foreach($pesanan as $value) {
        if ($value["Kategori"] == "Makanan") {
            $wadah = "<span style='color: blue;'>siapkan piring</span>";
        } else if ($value["Kategori"] == "Minuman") {
            $wadah = "<span style='color: red;'>siapkan gelas</span>";
        } else {
            $wadah = "<span style='color: green;'>siapkan plastik/wadah lain</span>";
        }

        $jumlah = ($value["jumlah"] === null) ? 0 : $value["jumlah"];
        echo "<li>" . $value["Nama"] . "  Jumlah: <b>" . $jumlah . "</b> - <i>" . $wadah . "</i></li>";
    }
    echo "</ol>";
?>

    <button style="display:block; margin: auto;" onclick="buatPesanan()">pesan sekarang</button>

    <script>
        function buatPesanan() {
            let nama = prompt("Masukkan nama pembeli");

            if (nama !== null && nama !== "") {
                alert("Pesanan atas nama " + nama + " berhasil dibuat!");
            } else {
                alert("Pesanan dibatalkan, nama tidak boleh kosong.");
            }
        }
    </script>
</div>
</body>
</html>