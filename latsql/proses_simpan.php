<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host     = "localhost";
$user     = "root";
$pass     = "";
$database = "ujian_raya"; 

$link = mysqli_connect($host, $user, $pass, $database);

if ($link === false) {
    die("ERROR: Tidak dapat terhubung ke database. " . mysqli_connect_error());
}

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];

    if (empty($_POST["kompetensi"])) {
        $errors[] = "Kompetensi wajib dipilih.";
    } else {
        $pecah = explode("|", test_input($_POST["kompetensi"]));
        $kode  = $pecah[0]; // Contoh: k01
        $komp  = $pecah[1]; // Contoh: SIJA
    }


    if (empty($_POST["nis"])) {
        $errors[] = "NIS wajib diisi.";
    } else {
        $nis = test_input($_POST["nis"]);
        if (!is_numeric($nis)) {
            $errors[] = "NIS harus berupa angka.";
        }
    }

    if (empty($_POST["nama"])) {
        $errors[] = "Nama wajib diisi.";
    } else {
        $nama = test_input($_POST["nama"]);
    }

    if (empty($_POST["tahun_angkatan"])) {
        $errors[] = "Tahun angkatan wajib diisi.";
    } else {
        $tahun_angkatan = test_input($_POST["tahun_angkatan"]);
        if (!is_numeric($tahun_angkatan)) {
            $errors[] = "Tahun angkatan harus berupa angka.";
        }
    }

    if (!isset($_FILES["fileToUpload"]) || $_FILES["fileToUpload"]["error"] == UPLOAD_ERR_NO_FILE) {
        $errors[] = "File foto wajib diunggah.";
    }

    if (empty($errors)) {
        $uploads_dir = "uploads";
        
        if (!is_dir($uploads_dir)) {
            mkdir($uploads_dir, 0777, true);
        }

        $file = basename($_FILES["fileToUpload"]["name"]);
        $targetPath = $uploads_dir . "/" . $file;

        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $targetPath)) {
  
            $sql = "INSERT INTO nama_kelas (kode, kompetensi, nis, nama, tahun_angkatan, file_foto) 
                    VALUES ('$kode', '$komp', '$nis', '$nama', '$tahun_angkatan', '$file')";

            if (mysqli_query($link, $sql)) {
                echo "<script>
                        alert('Data dan file foto berhasil disimpan!');
                        window.location.href = 'tambah_database.php';
                      </script>";
            } else {
                echo "ERROR: Gagal menyimpan data ke database. " . mysqli_error($link);
            }
        } else {
            echo "ERROR: Gagal mengunggah file foto ke folder uploads.";
        }
    } else {

        echo "<h3>Terjadi Kesalahan Input:</h3><ul>";
        foreach ($errors as $err) {
            echo "<li style='color:red;'>$err</li>";
        }
        echo "</ul><a href='tambah_database.php'>&laquo; Kembali ke Form</a>";
    }
} else {

    header("Location: tambah_database.php");
    exit;
}

mysqli_close($link);
?>