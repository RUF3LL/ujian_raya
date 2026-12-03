<?php
/* Attempt MySQL server connection. Assuming you are running MySQL
server with default setting (user 'root' with no password) */
$link = mysqli_connect("localhost", "root", "", "datasiswamtd");
  
// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
  
// Attempt update query execution
$sql = "UPDATE mm3 SET EMAIL='mariadbygy@gmail.com' WHERE NAMA='MARIA' ";
if(mysqli_query($link, $sql)){
    echo "Records were updated successfully.";
} else {
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($link);
}
  
// Close connection
mysqli_close($link);
?>