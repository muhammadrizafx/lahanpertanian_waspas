<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$perintah = "SELECT * from tbl_user WHERE username = '$username'  and password = '$password'";
$hasil = mysql_query($perintah);
$row = mysql_fetch_array($hasil);
$_SESSION['username']=$row['username'] ;
$_SESSION['password']=$row['password'] ;
$_SESSION['kategori']=$row['kategori'];

	if($row['kategori']=='user'){
	header("location:data.php");
	}else{
	die("password salah");
	}
	
?>