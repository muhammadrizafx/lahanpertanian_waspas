<?php
//$id=$_GET['id'];
   
   include "koneksi.php";
    	$w="delete from tbl_tampung";
	mysql_query($w)or die(mysql_error());
   
   	$w="delete from tbl_rangking";
	mysql_query($w)or die(mysql_error());
	
	
	$data=mysql_query("SELECT min(kesuburan) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k1 = $d[0];
	$data=mysql_query("SELECT max(ketinggian) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k2 = $d[0];
	$data=mysql_query("SELECT max(temperatur) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k3 = $d[0];
	$data=mysql_query("SELECT max(curah) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k4 = $d[0];
	

	
$result = mysql_query("SELECT * FROM tbl_alternatif");
 while($data = mysql_fetch_array($result)) {   
 $nama = $data[1];
 $kesuburan = $data[2];
 $ketinggian = $data[3];
 $temperatur = $data[4];
 $curah = $data[5];
 $daerah = $data[6];

 	
	include "tes3.php";

	echo "<br></br><br></br>";

//echo "$c4 <br></br>";

$A1 = round ($k1/$kesuburan,6);

$A2 = round ($ketinggian/$k2,6);
$A3 = round ($temperatur/$k3,6);
$A4 = round ($curah/$k4,6);

echo " $nama (Kesuburan (pH)-Cost): $k1 / $kesuburan = $A1<br></br>";
echo " $nama (Ketinggian(mdpl) - Benefit): $ketinggian / $k2 = $A2<br></br>";
echo " $nama (Temperatur (◦C)- Benefit ): $temperatur / $k3 = $A3<br></br>";
echo " $nama (Curah (mm)- Benefit): $curah / $k4 = $A4<br></br>";
echo "<br></br>";

mysql_query("INSERT INTO tbl_tampung VALUES('$A1','$A2','$A3','$A4')");


$q1=0.5 *(($A1*0.4)+($A2*0.3)+($A3*0.2)+($A4*0.2));
$q2=0.5 *(pow($A1,0.4) * pow($A2,0.3)*pow($A3,0.2)*pow($A4,0.2));
$nilaihitung = $q1 + $q2;

echo "0.5 *(($A1*0.4)+($A2*0.3)+($A3*0.2)+($A4*0.2)) = $q1 <br></br>";

echo "$q2=0.5 *(pow($A1,0.4) * pow($A2,0.3)*pow($A3,0.2)*pow($A4,0.2))<br></br>";
echo "$q1 + $q2 = $nilaihitung <br></br><br></br>";

//$nilaiakhir= ($c1*0.3)+($c2*0.2)+($c3*0.2)+($c4*0.1)+($c5*0.2);
	//echo $nilaiakhir;

	$tampil=mysql_query("SELECT * FROM tbl_rangking");
	$baris=mysql_num_rows($tampil);
	if($baris>0){
		$kodeid= $baris+1;
		$autoid = "P000".$kodeid;
	}else{
		$autoid="P0001";
	}
	
	mysql_query("INSERT INTO tbl_rangking VALUES('$autoid','$nama','$nilaihitung','$daerah')");
	


 }


	
	
	
	//header("location:report.php?kode_id=$autoid");

?>