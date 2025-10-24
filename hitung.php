<?php

include "koneksi.php";
	
	$sql=mysql_query("SELECT COUNT(*) from tbl_sampel ");
	$r=mysql_fetch_array($sql);;
	$totalpenyakit = $r[0];
	
	$sql=mysql_query("SELECT COUNT(*) from tbl_sampel where nama_penyakit = 'osteoporosis' ");
	$r=mysql_fetch_array($sql);;
	$osteoporosis_j = $r[0];
	
		$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G1 = 'ya'");
	$r=mysql_fetch_array($sql);;
	$G1osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G2) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G2 = 'ya'");
	$r=mysql_fetch_array($sql);;
	$G2osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G3) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G3 = 'ya'");
	$r=mysql_fetch_array($sql);;
	$G3osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G4) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G4 = 'ya'");
	$r=mysql_fetch_array($sql);;
	$G4osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G5) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G5 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$G5osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G6) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G6 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$G6osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G7) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G7 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$G7osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G8) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G8 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$G8osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G9) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G9 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$G9osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G10) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G10 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$G10osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G11) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G11 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$G11osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G12) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G12 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$G12osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G13) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G13 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$G13osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G14) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G14 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$G14osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G15) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G15 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$G15osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G16) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G16 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$G16osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G17) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G17 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$G17osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G18) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G18 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$G18osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G19) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G19 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$G19osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G20) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G20 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$G20osteo =round( $r[0],1);
	
	$sql=mysql_query("SELECT COUNT(G21) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G21 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$G21osteo =round( $r[0],1);
	
	echo "$G1osteo<br>";
	echo "$G2osteo<br>";
	echo "$G3osteo<br>";
	echo "$G4osteo<br>";
	echo "$G5osteo<br>";
	echo "$G6osteo<br>";
	echo "$G7osteo<br>";
	echo "$G8osteo<br>";
	echo "$G9osteo<br>";
	echo "$G10osteo<br>";
	echo "$G11osteo<br>";
	echo "$G12osteo<br>";
	echo "$G13osteo<br>";
	echo "$G14osteo<br>";
	echo "$G15osteo<br>";
	echo "$G16osteo<br>";
	echo "$G17osteo<br>";
	echo "$G18osteo<br>";
	echo "$G19osteo<br>";
	echo "$G20osteo<br>";
	echo "$G21osteo<br>";

	
	
	
	$sql=mysql_query("SELECT COUNT(*) from tbl_sampel where nama_penyakit = 'kifosis' ");
	$r=mysql_fetch_array($sql);;
	$kifosis_j = $r[0];
	
	$sql=mysql_query("SELECT COUNT(*) from tbl_sampel where nama_penyakit = 'ostomalicia' ");
	$r=mysql_fetch_array($sql);;
	$ostomalicia_j = $r[0];
	
	$sql=mysql_query("SELECT COUNT(*) from tbl_sampel where nama_penyakit = 'ricket' ");
	$r=mysql_fetch_array($sql);;
	$ricket_j = $r[0];
	
	$sql=mysql_query("SELECT COUNT(*) from tbl_sampel where nama_penyakit = 'ankilosis' ");
	$r=mysql_fetch_array($sql);;
	$ankilosis_j = $r[0];
	
	$sql=mysql_query("SELECT COUNT(*) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' ");
	$r=mysql_fetch_array($sql);;
	$tidakterdiagnosa_j = $r[0];
	

	

	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'kifosis' and G1 = 'ya'");
	$r=mysql_fetch_array($sql);;
	$g1kifos = round($r[0]/$kifosis_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'ostomalicia' and G1 = 'ya'");
	$r=mysql_fetch_array($sql);;
	$g1osto = round($r[0]/$ostomalicia_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'ricket' and G1 = 'ya'");
	$r=mysql_fetch_array($sql);;
	$g1rick = round($r[0]/$ricket_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'ankilosis' and G1 = 'ya'");
	$r=mysql_fetch_array($sql);;
	$g1anki = round($r[0]/$ankilosis_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G1 = 'ya'");
	$r=mysql_fetch_array($sql);;
	$g1tidak =round( $r[0]/$tidakterdiagnosa_j,1);
	
	
		
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'osteoporosis' and G1 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$g1osteo_tidak =round( $r[0]/$osteoporosis_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'kifosis' and G1 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$g1kifos_tidak = round($r[0]/$kifosis_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'ostomalicia' and G1 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$g1osto_tidak = round($r[0]/$ostomalicia_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'ricket' and G1 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$g1rick_tidak = round($r[0]/$ricket_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'ankilosis' and G1 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$g1anki_tidak = round($r[0]/$ankilosis_j,1);
	
	$sql=mysql_query("SELECT COUNT(G1) from tbl_sampel where nama_penyakit = 'tidak terdiagnosa' and G1 = 'tidak'");
	$r=mysql_fetch_array($sql);;
	$g1tidak_tidak =round( $r[0]/$tidakterdiagnosa_j,1);
	
    
    ?>