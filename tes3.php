<?php
// Create database connection using config file
include "koneksi.php";
 
// Fetch all users data from database
$result1 = mysql_query("SELECT * FROM tbl_alternatif");
?>
 
<html>
<head>    
</head>
 
<body>

 
    <table width='20%' border=0>
 
    <tr>
    </tr>
    <?php  
    while($user_data = mysql_fetch_array($result1)) {         
        
		echo "<tr>";
        echo "<td align=center>".$user_data[2]."</td>";
        echo "<td align=center>".$user_data[3]."</td>";
        echo "<td align=center>".$user_data[4]."</td>";    
		echo "<td align=center>".$user_data[5]."</td>";

	//	 echo "<td align=center><a href='delete.php?id=$user_data[0]'>Delete</a></td></tr>";        
      // echo "<td align=center><a href='edit.php?id=$user_data[0]'>Edit</a> | <a href='delete.php?id=$user_data[0]'>Delete</a></td></tr>";        
    }
    ?>
    </table>
</body>
</html>