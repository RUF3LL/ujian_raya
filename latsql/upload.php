<?php
$uploads_dir = "uploads";

    $tmp_name = $_FILES["fileToUpload"]["tmp_name"];
    $name = basename($_FILES["fileToUpload"]["name"]);

$hasil=move_uploaded_file($tmp_name, "uploads/$name");

//validasi sederhana
if($hasil){
echo "berhasil upload" ;
} else {
echo "tidak ada file upload";
}
?>