<html>
<head>
	<title>Tambah data</title>
</head>
 
<body>
<br/><br/>
 
	<form action="add.php" method="post" name="form1">
		<table width="50%" border="0">
			<tr> 
				<td>Nama Lahan</td>
				<td><input type="text" name="nama">
				</td>
			</tr>
			<tr> 
				<td>Kesuburan Tahan</td>
								<td>
	<select name="k1" id="k1">
  <option value="80">< 5,2</option>
  <option value="60">5,3-5,6</option>
  <option value="40">5,7-6,7</option>
  <option value="20">6,8-8,2</option>
  <option value="10">> 8,3</option>
  </select>
								

			</td>
			
			</tr>
			
				<tr> 
				<td>Ketinggian Tanah</td>
				
							<td>
	<select name="k2" id="k2">
  <option value="60">< 600mdpl</option>
  <option value="40">601-1800 mdpl</option>
  <option value="20">> 1801mdpl</option>
  </select>

			</td>
			</tr>
			
			<tr> 
				<td>Temperatur Tanah</td>
				
									<td>
<select name="k3" id="k3">
  <option value="80">< 23	</option>
  <option value="60">23-25</option>
  <option value="40">26-30</option>
  <option value="20">31-32</option>
  <option value="10">>32</option>
  </select>

			</td>
			</tr>
			<tr> 
				<td>Curah Hujan</td>
				
								<td>
	<select name="k4" id="k4">
  <option value="30">< 21 mm</option>
  <option value="20">21-50 mm</option>
  <option value="10"> > 50 mm</option>
  </select>

			</td>
			</tr>
			<tr> 
				<td>Daerah</td>
<td>

<input type="text" name="daerah">
				</td>
			</tr>
			<tr> 
				<td></td>
				<td><input type="submit" name="Submit" value="Add"></td>
			</tr>
		</table>
	</form>
	
	<?php
 
	// Check If form submitted, insert form data into users table.
	if(isset($_POST['Submit'])) {
		$nama = $_POST['nama'];
		$k1 = $_POST['k1'];
		$k2 = $_POST['k2'];
		$k3 = $_POST['k3'];
		$k4 = $_POST['k4'];
		$daerah = $_POST['daerah'];
	
		
	include "koneksi.php";

				
	$tampil=mysql_query("SELECT * FROM tbl_alternatif");
	$baris=mysql_num_rows($tampil);
	if($baris>0){
		$kodeid= $baris+1;
		$autoid = "A".$kodeid;
	}else{
		$autoid="A1";
	}
	mysql_query("INSERT INTO tbl_alternatif VALUES('$autoid','$nama','$k1','$k2','$k3','$k4','$daerah')");
	
		include "koneksi.php";
		// Insert user data into table
	//	mysql_query("INSERT INTO tbl_lokasi VALUES('$autoid','$nama_lokasi','$jarak_lokasi','$jumlah_spot','$transportasi','$waktu','$biaya_lokasi','$tema')");
		
		// Show message when user added
		header("Location:data.php");
		//echo "User added successfully. <a href='library.php'>View Menu</a>";
	}
	?>
</body>
</html>