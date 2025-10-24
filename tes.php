<?php
// Create database connection using config file
include_once("koneksi.php");
 
// Fetch all users data from database
$result = mysql_query("SELECT * FROM tbl_alternatif");
?>
 
<html>
<head>    
    <title>Homepage</title>
</head>
 
<body>

<a href="tambahdata.php">Tambah</a><br/><br/>
 
    <table width='80%' border=1>
 
    <tr>
        <th>Kode</th> <th>Nama</th> <th>Kesuburan</th>  <th>Ketinggian</th><th>Temperatur</th><th>Curah Hujan</th><th>Daerah</th><th>Aksi</th>
    </tr>
    <?php  
    while($user_data = mysql_fetch_array($result)) {         
        
		echo "<tr>";
        echo "<td align=center>".$user_data[0]."</td>";
        echo "<td align=center>".$user_data[1]."</td>";
        echo "<td align=center>".$user_data[2]."</td>";    
		echo "<td align=center>".$user_data[3]."</td>";
        echo "<td align=center>".$user_data[4]."</td>";  
		echo "<td align=center>".$user_data[5]."</td>";
		echo "<td align=center>".$user_data[6]."</td>";
		// echo "<td align=center><a href='delete.php?id=$user_data[0]'>Delete</a></td></tr>";        
      echo "<td align=center><a href='edit_data.php?id=$user_data[0]'>Edit</a> | <a href='delete.php?id=$user_data[0]'>Delete</a></td></tr>";        
    }
    ?>
    </table>
</body>
</html>