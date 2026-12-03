<!DOCTYPE HTML>  
<html>
<head>
  <title>Tambah Database</title>
</head>
<body>  

<form method="post" action="proses_simpan.php" enctype="multipart/form-data">  
  
  Masukan kompetensi 
  <select name="kompetensi" required>
    <option value="k01|SIJA">SIJA</option>
    <option value="k02|TKJ">TKJ</option>
    <option value="k03|RPL">RPL</option>
    <option value="k04|DKV">DKV</option>
  </select>
  <br><br>

  Masukan Nis 
  <input type="text" name="nis" required>
  <br><br>

  Masukan Nama 
  <input type="text" name="nama" required>
  <br><br>

  Masukan Tahun angkatan 
  <input type="text" name="tahun_angkatan" required>
  <br><br>

  Upload File foto 
  <input type="file" name="fileToUpload" required>
  <br><br>

  <input type="submit" name="submit" value="Simpan">  
</form>

</body>
</html>