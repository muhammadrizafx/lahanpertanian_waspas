<!DOCTYPE html>

<?php
session_start();
if(!isset($_SESSION['kategori'])){
	
	echo "<script>alert('Silahkan Login Terlebih Dahulu')</script>";
	echo "<center><a href='login.php'>Back</a></center>";
die("<center>Silahkan Login kembali</center>");

}


if($_SESSION['kategori']!="user"){

	die("anda bukan user");
	
	}
	/*
  session_start();
  if(empty($_SESSION['username'])) {
	  header ("location: form_login.php");
  }
  */
  ?>
  
  <?php
error_reporting(0);
if(	$_SESSION['kategori']=="user"){
	?>
<?php
}
?>	
<html>
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="css/style.css" type="text/css">
</head>
<body>
	<div id="header">
		<div>
			<a href="index.php" id="logo"><img src="images/logo.png" alt="logo"></a>
			<ul>
				<li>
					<a href="index.php">Home</a>
				</li>
				<li class="selected">
					<a href="data.php">Data</a>
				</li>
				<li>
					<a href="dataperhitungan.php">Perhitungan</a>
				</li>
			
				<li >
					<a href="hasilperhitungan.php">Hasil</a>
				</li>
				<li>
					<a href="logout.php">Logout</a>
				</li>
				
			</ul>
		</div>
	</div>
	<div id="body" class="about">
<?php
include "tes2.php";

?>
<br>
</br>
<center>
		<input type='button' value='Cetak' onClick='top.location="report.php"'>
</center>

		</p>