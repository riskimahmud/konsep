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
	<title>Insert Pin</title>
	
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

<section class="menu_area sect_pad menu_page">
     <div class="container wow fadeIn">
        <center><h5>MASUKKAN PIN</h5></center>		
<p>&nbsp;</p>

<?php

if(isset($_GET['id']))
{
		$id_pesanan = $_GET['id'];
        $pesanan = mysqli_query($koneksi,"select * from billing_pos where id = '$id_pesanan'");
		$cek = mysqli_num_rows($pesanan);
		echo mysqli_error($koneksi);
		if($cek>0)
		{
			while($row = mysqli_fetch_array($pesanan))
			{
				$cek_status = true;
				$nama_menu = $row['menu_pos_title'];
				$jlh_menu = $row['menu_pos_count'];
				$order_id = $row['order_id'];
				$meja = $row['dinning_table_pos_title'];
			}
			
			$data_table = mysqli_query($koneksi,"select id from dinning_table_pos where order_id = '$order_id'");
			$cek_table = mysqli_num_rows($data_table);
			if($cek_table>0)
			{
				while($row_table = mysqli_fetch_array($data_table))
				{
					$id_table = $row_table['id'];
				}
			}
			else
			{
				$id_table = '';
			}
			
			$url_back = "http://127.0.0.1:8000/auth/pos/billing/create/".$id_table;
        }
		else
		{
			$cek_status = false;
			$url_back = "http://127.0.0.1:8000/auth/pos/billing/create/";
		}
}
else
{
	$id_pesanan = 0;
	$cek_status = false;
	$url_back = "http://127.0.0.1:8000/auth/pos/billing/create/";
}
?>
		
		
<div class="row">
        <div class="col-md-8 offset-md-2">
		
		<a class="btn btn-default btn-sm" href="<?php echo $url_back; ?>"><b>< Kembali</b></a>
		<p>&nbsp;</p>
		
		<?php
		if (isset($_POST['tombolhapus'])) 
		{
			$pin = $_POST['pin'];
			$cp = mysqli_query($koneksi,"select * from pin where pin = '$pin' and ket = ''");
			$cek_pin = mysqli_num_rows($cp);
			if($cek_pin > 0)
			{
				// update pin
				$waktu_now = date("d-M-y H:i:s",time());
				$keterangan = "Ubah jumlah menu: ".$_POST['namamenu'].", jlh ".$_POST['jlhmenu'].", meja ".$_POST['meja'];
				$update_pin = mysqli_query($koneksi,"update pin set digunakan = '$waktu_now', ket = '$keterangan' where pin = '$pin'");
				
				$cek_m = mysqli_query($koneksi,"select * from billing_pos where id = '$id_pesanan'");
				$cek_menuu = mysqli_num_rows($cek_m);
				if($cek_menuu > 0)
				{
					$jumlahbaru = $_POST['jlhmenubaru'];
					$ubah_pesanan = mysqli_query($koneksi,"update billing_pos set menu_pos_count = '$jumlahbaru' where id = '$id_pesanan'");
					echo '<div class="alert alert-success">'.$keterangan.' berhasil.</div>';
					// header('Location: '.$url_back);
					echo "<script>window.location.href='".$url_back."';</script>";
					exit;
				}
				else
				{
					echo '<div class="alert alert-success">Data menu pesanan sudah tidak ada didatabase.</div>';
					// header('Location: '.$url_back);
					echo "<script>window.location.href='".$url_back."';</script>";
					exit;
				}
				
			}
			else
			{
				echo '<div class="alert alert-danger">Pin Salah</div>';
			}
			
			// header("Refresh: 3; URL=http://localhost/konsepsyndrome/update/insertpin.php?id=8504dfb0-abfa-4063-bf3f-0e5fad569798");
		}
		?>
		
          <div class="card">
            <div class="card-header">
			<?php if($cek_status){ ?>
              Konfirmasi: Ubah jumlah menu <?php echo $nama_menu; ?>, meja <?php echo $meja; ?>. Jumlah saat ini: <b><?php echo $jlh_menu; ?></b>
			<?php 
			}
			else
			{
			?>
			Konfirmasi: Data pesanan tidak ditemukan.
			<?php } ?>
			  
            </div>
            <div class="card-body">
              <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>?id=<?php echo $id_pesanan; ?>" method="POST">
                
                <div class="form-group">
                  <label>JUMLAH BARU:</label>
                  <input type="number" name="jlhmenubaru" value="<?php echo $jlh_menu; ?>" class="form-control">
                </div>
				
				<div class="form-group">
                  <label>PIN</label>
                  <input type="number" name="pin" placeholder="" class="form-control">
				  <input type="hidden" name="namamenu" value="<?php echo $nama_menu; ?>">
				  <input type="hidden" name="jlhmenu" value="<?php echo $jlh_menu; ?>">
				  <input type="hidden" name="meja" value="<?php echo $meja; ?>">
                </div>
                
                <button type="submit" name="tombolhapus" class="btn btn-success">UBAH</button>

              </form>
            </div>
          </div>
        </div>
</div>


</div>
</section>
	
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


<script>  
    $(document).ready(function(){  
        $('#user').keyup(function(){  
            var query = $(this).val();  
            if(query != '')  
            {  
                $.ajax({  
                    url:"search.php",  
                    method:"POST",  
                    data:{query:query},  
                    success:function(data)  
                    {  
                        $('#userList').fadeIn();  
                        $('#userList').html(data);  
                    }  
                });  
            }  
        });  
        $(document).on('click', 'li', function(){  
            $('#user').val($(this).text());  
            $('#userList').fadeOut();  
        });  
    });


	
</script>
