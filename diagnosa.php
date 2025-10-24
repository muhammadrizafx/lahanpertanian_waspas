
<?php
include "koneksi.php";
	
		


$act="";
if (isset($_GET['act'])){
	$act = $_GET['act'];
}

switch($act){

  default:
	
	
 	 $tampil=mysql_query("SELECT * FROM tbl_gejala where id_gejala='G1'");
	$baris=mysql_num_rows($tampil);
	if($baris>0){
	echo "<div id='diagnosa'>";
	echo "<br><ul>";
	while ($r=mysql_fetch_array($tampil)){
	$namagejala = $r['nama_gejala'];
	$kodegejala = $r['id_gejala'];
	$ya = $r['ya'];
	
	$sql=mysql_query("SELECT COUNT(*) from tbl_sampel ");
	$r=mysql_fetch_array($sql);;
	$totalpenyakit = $r[0];
	
	$sql=mysql_query("SELECT COUNT(*) from tbl_sampel where nama_penyakit = 'Osteoporosis' ");
	$r=mysql_fetch_array($sql);;
	$osteoporosis_j = $r[0];
	
	$sql=mysql_query("SELECT COUNT(*) from tbl_sampel where nama_penyakit = 'Kifosis' ");
	$r=mysql_fetch_array($sql);;
	$kifosis_j = $r[0];
	
	$sql=mysql_query("SELECT COUNT(*) from tbl_sampel where nama_penyakit = 'Ostomalicia' ");
	$r=mysql_fetch_array($sql);;
	$ostomalicia_j = $r[0];
	
	$sql=mysql_query("SELECT COUNT(*) from tbl_sampel where nama_penyakit = 'Ricket' ");
	$r=mysql_fetch_array($sql);;
	$ricket_j = $r[0];
	
	$sql=mysql_query("SELECT COUNT(*) from tbl_sampel where nama_penyakit = 'Ankilosis' ");
	$r=mysql_fetch_array($sql);;
	$ankilosis_j = $r[0];
	
	$sql=mysql_query("SELECT COUNT(*) from tbl_sampel where nama_penyakit = 'Tidak terdiagnosa' ");
	$r=mysql_fetch_array($sql);;
	$tidakterdiagnosa_j = $r[0];
	
	$h_osteoporosis = round($osteoporosis_j/$totalpenyakit,2);
	$h_kifosis = round($kifosis_j/$totalpenyakit,2);
	$h_ostomalicia = round($ostomalicia_j/$totalpenyakit,2);
	$h_ricket = round($ricket_j/$totalpenyakit,2);
	$h_ankilosis = round($ankilosis_j/$totalpenyakit,2);
	$h_tidakterdiagnosa = round($tidakterdiagnosa_j/$totalpenyakit,2);	
	
	
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'Osteoporosis' and G1 = 'ya'");
	$r=mysql_fetch_array($sql);;
	$g1osteo =round( $r[0]/$osteoporosis_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'Kifosis' and G1 = 'ya'");
	$r=mysql_fetch_array($sql);;
	$g1kifos = round($r[0]/$kifosis_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'Ostomalicia' and G1 = 'ya'");
	$r=mysql_fetch_array($sql);;
	$g1osto = round($r[0]/$ostomalicia_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'Ricket' and G1 = 'ya'");
	$r=mysql_fetch_array($sql);;
	$g1rick = round($r[0]/$ricket_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'Ankilosis' and G1 = 'ya'");
	$r=mysql_fetch_array($sql);;
	$g1anki = round($r[0]/$ankilosis_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'Tidak terdiagnosa' and G1 = 'ya'");
	$r=mysql_fetch_array($sql);;
	$g1tidak =round( $r[0]/$tidakterdiagnosa_j,1);
	
	
		
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'Osteoporosis' and G1 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$g1osteo_tidak =round( $r[0]/$osteoporosis_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'Kifosis' and G1 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$g1kifos_tidak = round($r[0]/$kifosis_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'Ostomalicia' and G1 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$g1osto_tidak = round($r[0]/$ostomalicia_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'Ricket' and G1 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$g1rick_tidak = round($r[0]/$ricket_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'Ankilosis' and G1 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$g1anki_tidak = round($r[0]/$ankilosis_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'Tidak terdiagnosa' and G1 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$g1tidak_tidak =round( $r[0]/$tidakterdiagnosa_j,1);
	
	echo "<table width=50% border=0>
  <tr>
    <td align=center colspan=2>Pertanyaan</td>
  </tr>
   <tr>
    <td colspan=2>&nbsp;</td>
  </tr>
  <tr>
    <td align=center colspan=2>Apakah anda merasakan $namagejala ?</td>
  </tr>
  <tr>
    <td align=center width='50%'><a href='?act=pertanyaan&gejala=$namagejala&osteoporosis=$h_osteoporosis,$g1osteo&kifosis=$h_kifosis,$g1kifos&ostomalicia=$h_ostomalicia,$g1osto&ricket=$h_ricket,$g1rick&ankilosis=$h_ankilosis,$g1anki&tidakterdiagnosa=$h_tidakterdiagnosa,$g1tidak&id=$ya'>Ya</a></td>
	<td align=center><a href='?module=diagnosa&act=pertanyaan&gejala=&osteoporosis=$h_osteoporosis&kifosis=$h_kifosis&ostomalicia=$h_ostomalicia&ricket=$h_ricket&ankilosis=$h_ankilosis&tidakterdiagnosa=$h_tidakterdiagnosa&id=$ya'>Tidak</a></td>
  </tr>
</table>"


;
	}
	echo "</ul></div>";
	
	}else{
	echo "<br><b>Data Jenis Kerusakan Kosong !</b>";
	}
    break;
	
	case "pertanyaan":
		
	
	$osteoporosis = $_GET['osteoporosis'];
	$kifosis = $_GET['kifosis'];
	$ostomalicia = $_GET['ostomalicia'];
	$ricket = $_GET['ricket'];
	$ankilosis = $_GET['ankilosis'];
	$tidakterdiagnosa = $_GET['tidakterdiagnosa'];
	
	$id = $_GET['id'];
	$gejala=$_GET['gejala'];

	if($id[0]=='G'){
		$sql=mysql_query("SELECT * FROM tbl_gejala WHERE id_gejala='$id'");
		$r=mysql_fetch_array($sql);
		$namagejala = $r['nama_gejala'];
		$id = $r['id_gejala'];
		$ya = $r['ya'];
	
		$sql=mysql_query("SELECT COUNT(*) from tbl_sampel where nama_penyakit = 'Osteoporosis' ");
	$r=mysql_fetch_array($sql);;
	$osteoporosis_j = $r[0];
	
	$sql=mysql_query("SELECT COUNT(*) from tbl_sampel where nama_penyakit = 'Kifosis' ");
	$r=mysql_fetch_array($sql);;
	$kifosis_j = $r[0];
	
	$sql=mysql_query("SELECT COUNT(*) from tbl_sampel where nama_penyakit = 'Ostomalicia' ");
	$r=mysql_fetch_array($sql);;
	$ostomalicia_j = $r[0];
	
	$sql=mysql_query("SELECT COUNT(*) from tbl_sampel where nama_penyakit = 'Ricket' ");
	$r=mysql_fetch_array($sql);;
	$ricket_j = $r[0];
	
	$sql=mysql_query("SELECT COUNT(*) from tbl_sampel where nama_penyakit = 'Ankilosis' ");
	$r=mysql_fetch_array($sql);;
	$ankilosis_j = $r[0];
	
	$sql=mysql_query("SELECT COUNT(*) from tbl_sampel where nama_penyakit = 'Tidak terdiagnosa' ");
	$r=mysql_fetch_array($sql);;
	$tidakterdiagnosa_j = $r[0];
	
	
	$sql=mysql_query("SELECT COUNT($id) from tbl_sampel where nama_penyakit = 'Osteoporosis' and $id = 'ya'");
	$r=mysql_fetch_array($sql);;
	$g1osteo = round ($r[0]/$osteoporosis_j,1);
	
	$sql=mysql_query("SELECT COUNT($id) from tbl_sampel where nama_penyakit = 'Kifosis' and $id = 'ya'");
	$r=mysql_fetch_array($sql);;
	$g1kifos = round ($r[0]/$kifosis_j,1);
	
	$sql=mysql_query("SELECT COUNT($id) from tbl_sampel where nama_penyakit = 'Ostomalicia' and $id = 'ya'");
	$r=mysql_fetch_array($sql);;
	$g1osto = round ($r[0]/$ostomalicia_j,1);
	
	$sql=mysql_query("SELECT COUNT($id) from tbl_sampel where nama_penyakit = 'Ricket' and $id = 'ya'");
	$r=mysql_fetch_array($sql);;
	$g1rick = round ($r[0]/$ricket_j,1);
	
	$sql=mysql_query("SELECT COUNT($id) from tbl_sampel where nama_penyakit = 'Ankilosis' and $id = 'ya'");
	$r=mysql_fetch_array($sql);;
	$g1anki = round ($r[0]/$ankilosis_j,1);
	
	$sql=mysql_query("SELECT COUNT($id) from tbl_sampel where nama_penyakit = 'Tidak terdiagnosa' and $id = 'ya'");
	$r=mysql_fetch_array($sql);;
	$g1tidak = round ($r[0]/$tidakterdiagnosa_j,1);
	
	
			
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'Osteoporosis' and $id = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$g1osteo_tidak =round( $r[0]/$osteoporosis_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'Kifosis' and $id = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$g1kifos_tidak = round($r[0]/$kifosis_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'Ostomalicia' and $id = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$g1osto_tidak = round($r[0]/$ostomalicia_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'Ricket' and $id = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$g1rick_tidak = round($r[0]/$ricket_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'Ankilosis' and $id = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$g1anki_tidak = round($r[0]/$ankilosis_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'Tidak terdiagnosa' and $id = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$g1tidak_tidak =round( $r[0]/$tidakterdiagnosa_j,1);
		echo "<table width=50% border=0>
		  <tr>
			<td align=center colspan=2>Pertanyaan</td>
		  </tr>
		   <tr>
			<td colspan=2>&nbsp;</td>
		  </tr>
		  <tr>
			<td align=center colspan=2>Apakah anda merasakan $namagejala ?</td>
		  </tr>
		  <tr>
			 <td align=center width='50%'><a href='?act=pertanyaan&gejala=$gejala,$namagejala&osteoporosis=$osteoporosis,$g1osteo&kifosis=$kifosis,$g1kifos&ostomalicia=$ostomalicia,$g1osto&ricket=$ricket,$g1rick&ankilosis=$ankilosis,$g1anki&tidakterdiagnosa=$tidakterdiagnosa,$g1tidak&id=$ya'>Ya</a></td>
			<td align=center><a href='?module=diagnosa&act=pertanyaan&gejala=$gejala&osteoporosis=$osteoporosis&kifosis=$kifosis&ostomalicia=$ostomalicia&ricket=$ricket&ankilosis=$ankilosis&tidakterdiagnosa=$tidakterdiagnosa&id=$ya'>Tidak</a></td>
		  </tr>
		</table>";
		
		
		
	
	}else if($id[0]=='F'){
		
		
	$osteoporosis = $_GET['osteoporosis'];
	$kifosis = $_GET['kifosis'];
	$ostomalicia = $_GET['ostomalicia'];
	$ricket = $_GET['ricket'];
	$ankilosis = $_GET['ankilosis'];
	$tidakterdiagnosa = $_GET['tidakterdiagnosa'];
	$id = $_GET['id'];
	$gejala=$_GET['gejala'];
	
// $p1, $p2, $p3, $p4 $p5 as integer
		
	
	$hasil = explode(",", $osteoporosis);
	$p1 = 1;

	foreach ($hasil as $val){
	$p1 = $p1* $val;
	//echo $p1;
	}
//echo $p1;
	
	$hasil = explode(",", $kifosis);
	$p2 = 1;
	foreach ($hasil as $val){
	$p2 = $p2* $val;
	}
//	echo $p2;
	$hasil = explode(",", $ostomalicia);
	$p3 = 1;
	foreach ($hasil as $val){
	$p3 = $p3 * $val;
	}
	
	$hasil = explode(",", $ricket);
	$p4 = 1;
	foreach ($hasil as $val){
	$p4 = $p4* $val;
	}
	
	$hasil = explode(",", $ankilosis);
	$p5 = 1;
	foreach ($hasil as $val){
	$p5 = $p5* $val;
	}
	$hasil = explode(",", $tidakterdiagnosa);
	$p6 = 1;
	foreach ($hasil as $val){
	$p6 = $p6* $val;
	}

$kriteria1 = $p1 + $p2 + $p3 + $p4+ $p5 + $p6;
//echo $kriteria1;
//echo $kriteria1;
if ($kriteria1 > 0.98 ) {

$namapenyakit ="Tidak Terdiagnosa"	;
$hasil = 0;
$penanganan= "Tidak ada";
$p1 = 0;
$p2 = 0;
$p3 = 0;
$p4 = 0;
$p5 = 0;
$p6 = 0;
}else {
	
		if ($p1 > $p2 and $p1 > $p3 and $p1 > $p4 and $p1 > $p5 and $p1>$p6){
		$namapenyakit = "Osteoporosis";
		$hasil = round ($p1*100,2);	
		$penanganan = "Obat-obatan digunakan untuk mencegah kehilangan masa tulang atau mengobati OP sehingga mencegah resiko patah tulang, adalah hormon estrogen, Bisfosfonat, Calsitonin, Calcitrol,Raloxifen dsb.
Apabila telah terjadi patah tulang, maka perlu dilakukan pembedahan untuk memperbaiki tulang yang patah dan mengembalikan fungsi dari tulang atau persendian yang bersangkutan dengan tulang yang patah tersebut.
Tindakan terapi fisik atau awam mengenalnya sebagai fisioterapi, diperlukan untuk mempercepat kembalinya fungsi dari anggota tubuh dimana terdapat tulang yang patah, misalnya latihan penguatan otot paha bila terjadi patah tulang bonggol paha.
";
		}elseif($p2 > $p1 and $p2 > $p3 and $p2 > $p4 and $p2 > $p5 and $p2>$p6){
		$namapenyakit = "Kifosis";	
		$hasil = round ($p2*100,2);	
			$penanganan = "Pengobatan kifosis akan tergantung pada tingkat keparahan dan penyebab yang mendasari. Dalam kasus penyakit Scheuermann, seorang anak mungkin menerima terapi fisik, bracing atau kawat penyokong, atau operasi korektif. Dalam kasus infeksi, pasien akan diberikan obat antibiotik. Dalam kasus tumor, operasi pengangkatan mungkin diperlukan. Untuk kasus osteoporosis, mungkin akan diberikan suplemen kalsium dan vitamin D untuk mengobati kerusakan tulang guna mencegah semakin memburuknya kifosis.Untuk kifosis yang disebabkan oleh sikap tubuh yang buruk, maka tidak memerlukan perawatan agresif.";

		}elseif($p3 > $p1 and $p3 > $p2 and $p3 > $p4 and $p3 > $p5 and $p3>$p6){
		$namapenyakit = "Ostomalicia";
		$hasil = round ($p3*100,2);	
		$penanganan = "Ada beberapa cara yang bisa Anda lakukan untuk mencegah terjadinya osteomalacia. Cara pertama adalah dengan mengonsumsi makanan kaya vitamin D, seperti sereal, keju, telur, minyak ikan, hati, susu, jus jeruk, atau yogurt. Cara kedua adalah dengan meluangkan waktu untuk menjemur tubuh di bawah sinar matahari. Dan cara yang ketiga adalah dengan mengonsumsi suplemen vitamin dan mineral. Hal ini dilakukan jika kandungan vitamin D dan mineral pada makanan yang dikonsumsi belum cukup atau Anda memiliki gangguan pencernaan untuk menyerap kandungan vitamin dan mineral dalam makanan. Pastikan untuk melakukan konsultasi dengan dokter sebelum mengonsumsi suplemen dalam bentuk apapun.";

		}elseif($p4 > $p1 and $p4 > $p3 and $p4 > $p2 and $p4 > $p5 and $p4>$p6){
		$namapenyakit = "Ricket";	
		$hasil = round ($p4*100,2);	
		$penanganan = "Pengobatan penyakit rakitis dilakukan dengan cara meningkatkan kadar vitamin D dan kalsium.";

		}elseif($p5 > $p1 and $p5 > $p3 and $p5 > $p4 and $p5 > $p2 and $p5>$p6){
		$namapenyakit = "Ankilosis";
		$hasil = round ($p5*100,2);	
		$penanganan = "Biasanya pengobatan utama adalah pembidaian. Pembidaian mengurangi pengatupan dan pengertakan, sehingga otot-otot rahang dapat beristirahat dan sembuh kembali. Pembidaian juga dapat merncegah kerusakan gigi karena penekanan yang luar biasa ketika penderita mengatupkan atau mengertakan giginya.";

		}elseif($p6 > $p1 and $p6 > $p3 and $p6 > $p4 and $p6 > $p5 and $p6>$p2){
		$namapenyakit = "Tidak Terdiagnosa";	
		$hasil = round ($p6 * 100,2);	
		$penanganan = "";

		}

		}




	

	
$idb=$_SESSION['username'];
	
	$tampil=mysql_query("SELECT * FROM tbl_biodata where username = '$idb'");
	$baris=mysql_fetch_array($tampil);
	$nama = $baris['nama_pasien'];
	$umur = $baris['umur'];
	$tanggallahir = $baris['tgl_lahir'];
	$alamat = $baris['alamat'];

	//	echo $idb;
		echo "<h2>Hasil Diagnosa</h2><br>";
	
	
		echo "Berdasarkan hasil diagnosa yang telah dilakukan maka di peroleh sebagai berikut :<br><br>";
		echo "Nama Pasien : $nama <br>";
		echo "Umur : $umur <br>";
		echo "Tanggal Lahir : $tanggallahir <br>";
		echo "Alamat : $alamat <br>";


		echo "<h3>Nama Penyakit</h3>";
		echo $namapenyakit;
		echo "<h3>Daftar Gejala</h3>";
		echo "$gejala";
		echo "<h3>Nilai Perhitungan Bayes  </h3>";
		echo "$hasil %";
		echo "<h3>Penanganan</h3>";
		echo "$penanganan";
		echo "<h3>Perhitungan Penyakit</h3>";
		echo "Penyakit Osteoporosis : $p1<br>";
		echo "Penyakit Kifosis : $p2<br>";
		echo "Penyakit Ostomalicia : $p3<br>";
		echo "Penyakit Ricket : $p4<br>";
		echo "Penyakit Ankilosis : $p5<br>";
		echo "Penyakit Tidak Terdiagnosa : $p6<br>";

		
		
	$tampil=mysql_query("SELECT * FROM tbl_diagnosa");
	$baris=mysql_num_rows($tampil);
	if($baris>0){
		$kodeid= $baris+1;
		$autoid = "K000".$kodeid;
	}else{
		$autoid="K0001";
	}
	echo "<br></br>";
	
	
	
	
	$tanggal = date ('Y-m-d');
	mysql_query("INSERT INTO tbl_diagnosa VALUES(
							'$autoid',
							'$nama',
							'$umur',
							'$tanggallahir',
							'$alamat',
							'$gejala',
							'$namapenyakit',
							'$hasil',
							'$tanggal',
							'$penanganan')");						
			

	 echo "<center><a  href='report.php?id=$autoid
	 ' target='_blank'>Cetak hasil</a></center>"
			;
     break;
	}
	else{
		
		
		}
     break;
    
}
?>
