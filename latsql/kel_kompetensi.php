 <HTML>
  <HEAD>
</HEAD>
<BODY>
<?php
$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_raya";

$link = mysqli_connect($host, $user, $pass, $database);

if ($link ->connect_error) {
    die("Connection failed: " . $link->connect_error);
}
?>      
 <table border="1" cellspacing="0">

 <tr>
         <td width="200" height="150" bgcolor="white">  
            <p align="center">
<?php
$databaris = "SELECT * FROM kategori_kelompok";
if ($result = mysqli_query($link, $databaris)){
    if(mysqli_num_rows($result) > 0){
        while($row_kat = mysqli_fetch_array($result)){
            echo "<a href='?kode=" . $row_kat[1] . "'>" . $row_kat[2] . "</a> <br>";
        }
    }
}
?>
<br><br><br><br><br><br><br><br><br><br>
<a name="baris_bawah"></td> 
</tr>

</BODY>
</HTML>
