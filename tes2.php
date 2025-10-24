<?php
// Create database connection using config file
include_once("koneksi.php");
 $d=1;
// Fetch all users data from database
$result = mysql_query("SELECT* from tbl_rangking ORDER BY nilai_akhir DESC");
?>
 
<html>
<head>    
    <title>Homepage</title>
</head>
 
<body>

 
    <table width='80%' border=1>
 
    <tr>
        <th>Kode</th> <th>Nama</th><th>Daerah</th><th>Nilai</th> <th>Rangking</th>  
    </tr>
    <?php  
    while($user_data = mysql_fetch_array($result)) {         
        
		echo "<tr>";
        echo "<td align=center>".$user_data[0]."</td>";
        echo "<td align=center>".$user_data[1]."</td>";
        echo "<td align=center>".$user_data[3]."</td>";
        echo "<td align=center>".$user_data[2]."</td>";    
        echo "<td align=center>".$d."</td>";    
$d++;
		// echo "<td align=center><a href='delete.php?id=$user_data[0]'>Delete</a></td></tr>";        
    }
    ?>
    </table>
</body>
</html>