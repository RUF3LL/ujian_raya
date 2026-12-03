<!DOCTYPE HTML>  
<html>
<head>
<style>
.error {color: #FF0000;}
.success {color: #008000;}
</style>
</head>
<body>  

<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// 1. Koneksi Database
$host = "localhost";
$user = "root";
$pass = "";
$database = "datasiswamtd";

$link = mysqli_connect($host, $user, $pass, $database);

if ($link === false) {
    die("ERROR: Tidak dapat terhubung ke database. " . mysqli_connect_error());
}

// 2. Deklarasi Variabel Error & Input
$nisErr = $namaErr = $kelaminErr = $alamatErr = $emailErr = $teleponErr = $fileErr = "";
$nis = $nama = $kelamin = $alamat = $email = $telepon = "";
$successMsg = "";

// 3. Fungsi Sanitasi Input
function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}

// 4. Proses Validasi & Simpan Data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $isValid = true;

  // Validasi NIS
  if (empty($_POST["nis"])) {
    $nisErr = "NIS wajib diisi";
    $isValid = false;
  } else {
    $nis = test_input($_POST["nis"]);
    if (!is_numeric($nis)) {
      $nisErr = "NIS harus berupa angka";
      $isValid = false;
    }
  }

  // Validasi Nama
  if (empty($_POST["nama"])) {
    $namaErr = "Nama wajib diisi";
    $isValid = false;
  } else {
    $nama = test_input($_POST["nama"]);
  }

  // Validasi Jenis Kelamin
  if (empty($_POST["kelamin"])) {
    $kelaminErr = "Jenis kelamin wajib dipilih";
    $isValid = false;
  } else {
    $kelamin = test_input($_POST["kelamin"]);
  }

  // Validasi Alamat
  if (empty($_POST["alamat"])) {
    $alamatErr = "Alamat wajib diisi";
    $isValid = false;
  } else {
    $alamat = test_input($_POST["alamat"]);
  }

  // Validasi Email
  if (empty($_POST["email"])) {
    $emailErr = "Email wajib diisi";
    $isValid = false;
  } else {
    $email = test_input($_POST["email"]);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $emailErr = "Format email tidak valid";
      $isValid = false;
    }
  }

  // Validasi Nomor Telepon
  if (empty($_POST["telepon"])) {
    $teleponErr = "Nomor telepon wajib diisi";
    $isValid = false;
  } else {
    $telepon = test_input($_POST["telepon"]);
    if (!is_numeric($telepon)) {
      $teleponErr = "Nomor telepon harus berupa angka";
      $isValid = false;
    }
  }

  // Validasi Input File
  if (!isset($_FILES["fileToUpload"]) || $_FILES["fileToUpload"]["error"] == UPLOAD_ERR_NO_FILE) {
    $fileErr = "File wajib diunggah";
    $isValid = false;
  }

  // 5. Eksekusi Upload File & Simpan ke Database (Jika Form Valid)
  if ($isValid) {
    $uploads_dir = "uploads";
    
    // Buat folder uploads otomatis jika belum ada
    if (!is_dir($uploads_dir)) {
      mkdir($uploads_dir, 0777, true);
    }

    $fileName = basename($_FILES["fileToUpload"]["name"]);
    $targetPath = $uploads_dir . "/" . $fileName;

    // Upload file ke server
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $targetPath)) {
      
      // Simpan record ke database tabel MM3
      $sql = "INSERT INTO mm3 (NIS, NAMA, KELAMIN, ALAMAT, EMAIL, NOMERTELEPON, FILE) 
              VALUES ('$nis', '$nama', '$kelamin', '$alamat', '$email', '$telepon', '$fileName')";

      if (mysqli_query($link, $sql)) {
        $successMsg = "Data dan file berhasil disimpan ke database!";
        // Reset field input setelah berhasil
        $nis = $nama = $kelamin = $alamat = $email = $telepon = "";
      } else {
        echo "ERROR: Gagal menyimpan data ke database. " . mysqli_error($link);
      }

    } else {
      $fileErr = "Gagal mengunggah file ke server.";
    }
  }
}

mysqli_close($link);
?>

<h2>Form Data Siswa (Tabel MM3)</h2>
<p><span class="error">* wajib diisi</span></p>

<?php if (!empty($successMsg)) echo "<p class='success'><b>$successMsg</b></p>"; ?>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" enctype="multipart/form-data">  
  NIS: 
  <input type="text" name="nis" value="<?php echo $nis;?>">
  <span class="error">* <?php echo $nisErr;?></span>
  <br><br>

  Nama: 
  <input type="text" name="nama" value="<?php echo $nama;?>">
  <span class="error">* <?php echo $namaErr;?></span>
  <br><br>

  Jenis Kelamin:
  <input type="radio" name="kelamin" value="LAKI-LAKI" <?php if (isset($kelamin) && $kelamin=="LAKI-LAKI") echo "checked";?>>LAKI-LAKI
  <input type="radio" name="kelamin" value="WANITA" <?php if (isset($kelamin) && $kelamin=="WANITA") echo "checked";?>>WANITA
  <span class="error">* <?php echo $kelaminErr;?></span>
  <br><br>

  Alamat: 
  <textarea name="alamat" rows="3" cols="30"><?php echo $alamat;?></textarea>
  <span class="error">* <?php echo $alamatErr;?></span>
  <br><br>

  E-mail: 
  <input type="text" name="email" value="<?php echo $email;?>">
  <span class="error">* <?php echo $emailErr;?></span>
  <br><br>

  Nomor Telepon: 
  <input type="text" name="telepon" value="<?php echo $telepon;?>">
  <span class="error">* <?php echo $teleponErr;?></span>
  <br><br>

  Upload File: 
  <input type="file" name="fileToUpload">
  <span class="error">* <?php echo $fileErr;?></span>
  <br><br>

  <input type="submit" name="submit" value="Submit">  
</form>

</body>
</html>