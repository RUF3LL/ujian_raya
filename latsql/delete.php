<?php
$conn = mysqli_connect("localhost", "root", "", "ujian_raya");

if ($conn === false) {
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

// Memeriksa apakah parameter NIS dikirim melalui URL
if (isset($_GET['nis']) && !empty($_GET['nis'])) {
    // Sanitasi input NIS untuk keamanan
    $nis = mysqli_real_escape_string($conn, $_GET['nis']);
    
    // Hapus data berdasarkan NIS yang dipilih
    $sql = "DELETE FROM nama_kelas WHERE NIS = '$nis'";
    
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