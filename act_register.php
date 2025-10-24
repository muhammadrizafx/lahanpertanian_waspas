<?php

include "koneksi.php";

$tampil=mysql_query("SELECT * FROM tbl_biodata");
	$baris=mysql_num_rows($tampil);
	if($baris>0){
		$kodeid= $baris+1;
		$autoid = "BP000".$kodeid;
	}else{
		$autoid="BP0001";
	}


//$idbiodata=mysql_real_escape_string($_POST[idbiodata]);
$nama=mysql_real_escape_string($_POST['nama']);
$umur=mysql_real_escape_string($_POST['umur']);
$tanggallahir=mysql_real_escape_string($_POST['tanggallahir']);
$username=mysql_real_escape_string($_POST['username']);
$alamat=mysql_real_escape_string($_POST['alamat']);
$password=mysql_real_escape_string($_POST['password']);





mysql_query("INSERT INTO tbl_biodata values('$autoid','$nama','$umur','$tanggallahir','$alamat','$username')");


mysql_query("INSERT INTO tbl_user values('$username','$password','user')");

header('location:index.php');
?>
