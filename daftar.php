<!DOCTYPE html>
<!-- Website template by freewebsitetemplates.com -->
<html>
<head>
	<meta charset="UTF-8">
	<title>Subdivisions - Eco Living Website Template</title>
	<link rel="stylesheet" href="css/style.css" type="text/css">
	<meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
 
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
					<a href="subdivisions.php">Diagnosa</a>
				</li>
			
				<li>
					<a href="about.php">About</a>
				</li>
				
			</ul>
		</div>
	</div>
	<div id="body" class="subdivisions">
		<ul>
        <center>
         <div method="POST" class="login" >
	<h2 align="center">Silahkan Isi data berikut</h2>
    <form method="post" action="act_register.php">
    <table width="700" border="0">
  <tr >
    <td width="">Nama Lengkap:</td>
    <td> <input type="text" name="nama" placeholder="Nama Lengkap" required /></td>
  </tr>
  <tr>
    <td>Umur :</td>
    <td>  <input type="text" name="umur" placeholder="Umur" required /></td>
  </tr>
   <tr>
    <td>Tanggal Lahir :</td>
     <td><input type="text" name="tanggallahir" id="datepicker"></p></td>
  </tr>

   <tr>
    <td>Alamat </td>
    <td><textarea rows="5" cols="50" name="alamat"></textarea>  

  </tr>
   <tr >
    <td width="">Username:</td>
    <td> <input type="text" name="username" placeholder="Username" required /></td>
  </tr>
  <tr>
    <td>password :</td>
    <td>  <input type="password" name="password" placeholder="password" required /></td>
  </tr>
 
  
</table>

    	<br><br>
      
        <button type="submit" class="btn btn-primary btn-block btn-large">Process</button>
        
    </form>
    </center>
		</ul>
	</div>
	   <?php 
	
	include "footer.php";
	?>