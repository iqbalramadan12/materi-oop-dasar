
    <?php
    $siswa = [
        ["nama" => "Andi", "rombel" => "<b>pplg x-1</b>", "nis" => 12511114],
        ["nama" => "Budi", "rombel" => "tjkt x-2", "nis" => 12511334],
        ["nama" => "Citra", "rombel" => "dkv x-2", "nis" => 12511243]
    ];
    echo "<table border='1'>";
    echo "<tr>
            <th>No</th>
            <th>Nama</th>
            <th>Rombel</th>
            <th>NIS</th>
          </tr>";
    $no = 1;
    foreach($siswa as $s) {
        echo "<tr>" ."
                <td>" . $no++ . "</td>
                <td>" . $s["nama"] . "</td>
                <td>" . $s["rombel"] . "</td>
                <td>" . $s["nis"] . "</td>
              </tr>";
    }
    echo "</table>";
    ?>
    
