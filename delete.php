<?php
// include database connection file
include "koneksi.php";
 
// Get id from URL to delete that user
$id = $_GET['id'];
 
// Delete user row from table based on given id
mysql_query("DELETE FROM tbl_alternatif WHERE kode='$id'");
 
// After delete redirect to Home, so that latest user list will be displayed.
header("Location:data.php");
?>