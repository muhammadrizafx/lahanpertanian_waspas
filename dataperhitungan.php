<!DOCTYPE html>
<!-- Website template by freewebsitetemplates.com -->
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
				<li>
					<a href="data.php">Data</a>
				</li>
				<li class="selected">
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
	<h3>Membuat matriks Keputusan</h3>
<?php
echo "<br></br>";
include "perhitungan.php";

?>
<br>
</br>
<center>
</center>
		</p>