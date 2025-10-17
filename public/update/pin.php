<?php 
date_default_timezone_set('Asia/Makassar');
include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Pin</title>
	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css" />

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script>

	<link href="css/style.css" rel="stylesheet">
	<link href="css/responsive.css" rel="stylesheet">
	<link href="css/custome.css" rel="stylesheet">
</head>
<body>

<div style="padding:15px;">
<p>&nbsp;</p>
     <div class="container">
		<div class="row">
		<a href="http://127.0.0.1:8000/update/"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
  <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.707 1.5ZM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5 5 5Z"/>
</svg> Home</a> 
		
		</div>
		
		<br>
		
		<div class="row">
		
		<h5>PIN</h5>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a class="btn btn-success btn-sm" href="buatpinaction.php"><b>+ Buat Pin</b></a>
		
		</div>
		
<p>&nbsp;</p>
		
		
<div class="row">
		 
<table class="table" id="tabel-data">
    <thead>
        <tr>
            <th>id</th>
            <th>PIN</th>
			<th>Digunakan</th>
            <th>Keterangan</th>
			<!-- <th></th> -->
        </tr>
    </thead>
    <tbody>

<?php	
if(isset($_GET['hapuspin']))
{
	$pin = $_GET['hapuspin'];
	$hapus_pin = mysqli_query($koneksi,"delete from pin where pin = '$pin'");
					echo "<script>window.location.href='http://127.0.0.1:8000/update/pin';</script>";
					exit;
}
?>
	
    <?php
        include 'koneksi.php';
        $a = mysqli_query($koneksi,"select * from pin order by 'id' asc limit 100");
        while($row = mysqli_fetch_array($a))
        {
			if($row['digunakan']=='Belum Digunakan')
			{
				$used = 'Belum Digunakan';
			}
			else
			{
				$used = date("d-M-y H:i:s",strtotime($row['digunakan']));
			}
			
            echo "<tr>
            <td>".$row['id']."</td>
            <td>".$row['pin']."</td>
            <td>".$used."</td>
            <td>".$row['ket']."</td>
			
        </tr>";
        }
    ?>
    </tbody>
	
	<!-- <td><a href='?hapuspin=".$row['pin']."' class='hapuspin btn btn-sm btn-danger' title='hapus pin'>Hapus</a></td> --->

    <script>
    $(document).ready(function(){
        $('#tabel-data').DataTable();
    });
	</script>
	
	<script>
	$('.hapuspin').click(function(){
		return confirm("Hapus Pin ini?");
	})
	 </script>

</table>

</div>
</div>
</div>
	
</body>
</html>

<?php

 function waktu($time_db)
 { 
 
     	if($time_db!='')
		{
		
		$ubah = explode(' ',$time_db);
	    // $waktu_jam = str_replace('-',':',$ubah[1]);
		$waktu_jam = $ubah[1];
		$waktu_hari = $ubah[0];
		$time = strtotime($time_db);
		$time_difference = time() - $time;

		if( $time_difference < 1 ) { return 'kurang dari 1 detik lalu'; }
		$condition = array( 12 * 30 * 24 * 60 * 60 =>  'thn',
                30 * 24 * 60 * 60       =>  'bln',
                24 * 60 * 60            =>  'hari',
                60 * 60                 =>  'jam',
                60                      =>  'mnt',
                1                       =>  'dtk'
		);

		foreach( $condition as $secs => $str )
		{
			$d = $time_difference / $secs;

			if( $d >= 1 )
			{
				$t = round( $d );
				// return date('d M Y',strtotime($waktu_hari)).' | ' . $t . ' ' . $str . ( $t > 1 ? '' : '' ) . ' lalu';
				return date('',strtotime($waktu_hari)).'' . $t . ' ' . $str . ( $t > 1 ? '' : '' ) . ' lalu';
			}
		}
		}
		else
		{
				return '';
		}
 
 }


?>



