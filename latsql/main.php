<?php
if (isset($_GET['kompetensi'])) {
    $kompetensi = $_GET['kompetensi'];
} else {
    $kompetensi = "SIJA";
}
?>

<HTML>
  <HEAD>
    <TITLE>UJIAN RAYA</TITLE>
  </HEAD>
<BODY>

<table border="1" cellspacing="0" width="80%">
<tr>
  <td colspan="2" height="70" align="center" bgcolor="white">
    BANNER GAMBAR
  </td>
</tr>
<tr>
  <td width="180" height="220" bgcolor="white" valign="top">
    <p align="center">
      <a href="main.php?kompetensi=SIJA">SIJA</a><br>
      <a href="main.php?kompetensi=TKJ">TKJ</a><br>
      <a href="main.php?kompetensi=RPL">RPL</a><br>
      <a href="main.php?kompetensi=DKV">DKV</a>
    </p>
  </td>
  <td valign="top" align="center" style="padding: 20px;">
    <?php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $database = "ujian_raya";

    $link = mysqli_connect($host, $user, $pass, $database);

    if ($link->connect_error) {
        die("Connection failed: " . $link->connect_error);
    }

    if (isset($_GET['kompetensi']) && $_GET['kompetensi'] !== "") {
        $kompeten = mysqli_real_escape_string($link, $_GET['kompetensi']);
        $sql = "SELECT * FROM nama_kelas WHERE kompetensi = '$kompetensi'";
    } else {
        $sql = "SELECT * FROM nama_kelas";
    }

    if ($result = mysqli_query($link, $sql)) {
        if (mysqli_num_rows($result) > 0) {
            echo "<table border='1' cellspacing='0' cellpadding='5'>";
            echo "<tr>";
                echo "<th>no</th>";
                echo "<th>kode</th>";
                echo "<th>kompetensi</th>";
                echo "<th>nis</th>";
                echo "<th>nama</th>";
                echo "<th>tahun_angkatan</th>";
                echo "<th>file_foto</th>";
            echo "</tr>";

            while ($row = mysqli_fetch_array($result)) {
                $foto = !empty($row['file_foto']) ? basename($row['file_foto']) : "";

                echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['no']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['kode']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['kompetensi']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nis']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['tahun_angkatan']) . "</td>";
                    echo "<td>" . ($foto !== "" ? "<img src='new/" . rawurlencode($foto) . "' width='70'>" : "") . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "Data kosong.";
        }
        mysqli_free_result($result);
    }

    mysqli_close($link);
    ?>
  </td>
</tr>
</table>

<br>

</BODY>
</HTML>