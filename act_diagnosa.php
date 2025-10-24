
<?php
include "koneksi.php"
?>


 
<?php
session_start();
if(!isset($_SESSION['username'])){
	
	echo "<script>alert('Silahkan Login Terlebih Dahulu')</script>";
	echo "<center><a href='login.php'>Login</a></center>";
die("<center>Silahkan Login kembali</center>");

}
?>



<!DOCTYPE html>
<!-- Website template by freewebsitetemplates.com -->
<html>
<head>
	<meta charset="UTF-8">
	<title>Subdivisions - Eco Living Website Template</title>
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
					<a href="act_diagnosa.php">Diagnosa</a>
				</li>
			
				<li>
					<a href="about.php">About</a>
				</li>
                <li>
					<a href="logout.php">Logout</a>
				</li>
				
			</ul>
		</div>
	</div>
	<div id="body" class="subdivisions">
		<ul>
        <center>
		<h2 align="center">Silahkan jawab pertanyaan dibawah ini :</h2>
      <?php
	  $idb=$_SESSION['username'];
	 // echo $idb;
	 
	  include  "diagnosa.php"
	  
	  ?>
    </center>
		</ul>
	</div>
	   <?php 
	
	include "footer.php";
	?>