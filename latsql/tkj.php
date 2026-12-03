<?php
/* Attempt MySQL server connection. Assuming you are running MySQL
server with default setting (user 'root' with no password) */
$host="localhost";
$user="root";
$pass="";
$database="ujian_raya";

$link = mysqli_connect($host, $user, $pass, $database);

// Check connection
if ($link->connect_error) {
    die("Connection failed: " . $link->connect_error);
}

// Attempt select query execution
$sql = "SELECT * FROM nama_kelas WHERE kode='k02'";

if($result = mysqli_query($link, $sql)){
    if(mysqli_num_rows($result) > 0){
        echo "<table border='1'>";
            echo "<tr>";
                echo "<th>NO</th>";
                echo "<th>KODE</th>";
                echo "<th>KOMPETEN</th>";
                echo "<th>NIS</th>";
                echo "<th>NAMA</th>";
                echo "<th>TAHUN ANGKATAN</th>";
                echo "<th>FILE FOTO</th>";
                
                

            echo "</tr>";
            
        while($row = mysqli_fetch_array($result)){
            echo "<tr>";
                echo "<td>" . $row['no'] . "</td>";
                echo "<td>" . $row['kode'] . "</td>";
                echo "<td>" . $row['kompeten'] . "</td>";
                echo "<td>" . $row['nis'] . "</td>";
                echo "<td>" . $row['nama'] . "</td>";
                echo "<td>" . $row['tahun_angkatan'] . "</td>";
                echo "<td>" . $row['file_foto'] . "</td>";
                
            echo "</tr>";
        }
        echo "</table>";
        
        // Free result set
        mysqli_free_result($result);
    } else{
        echo "No records matching your query were found.";
    }
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($link);
}

// Close connection
mysqli_close($link);
?>
