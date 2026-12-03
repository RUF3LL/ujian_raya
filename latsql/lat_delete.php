<?php
$conn = mysqli_connect("localhost", "root", "", "datasiswamtd");

if ($conn === false) {
    die("ERROR: Could not connect. " . mysqli_connect_error());
}


if (isset($_GET['nis']) && !empty($_GET['nis'])) {

    $nis = mysqli_real_escape_string($conn, $_GET['nis']);
 
    $sql = "DELETE FROM mm3 WHERE NIS = '$nis'";
    
    if (mysqli_query($conn, $sql)) {
        echo "data berhasil di hapus!";
    } else {
        echo "ERROR: Gagal menghapus data. " . mysqli_error($conn);
    }
} else {
    echo "data tidak ditemukan/tidak valid.";
}

mysqli_close($conn);
?>