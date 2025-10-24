<?php

include "koneksi.php";

$nama = $_POST['nama'];
$umur = $_POST['umur'];
$tanggallahir = $_POST['tanggallahir'];
$alamat = $_POST['alamat'];
$username = $_POST['username'];
$password = $_POST['password'];

$tampil=mysql_query("SELECT * FROM tbl_biodata");
	$baris=mysql_num_rows($tampil);
	if($baris>0){
		$kodeid= $baris+1;
		$kode = "G00".$baris;
		$autoid = "G00".$kodeid;
	}else{
		$autoid="G001";
	}


 mysql_query("insert into tbl_datasiswa values ('$autoid','$namalengkap','$tempatlahir','$tangal_lahir','$jenis_kelamin','$alamat','$sekolah_asal','$no_ijazah','$nama_ortu','$pekerjaan','$penghasilan_ortu','$no_telp','$jurusan','$nilai_tp','$nilai_usmmtk','$nilai_usminggris','$nilai_usmkomputer')");

header("location:hasil.php?kode='$kodediagnosa'");
?>