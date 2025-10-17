<?php
include 'koneksi.php';

$idtest = '00ff02e0-3b11-4c6d-8a23-d65b82bda993 00ff02e0-3b11-4c6d-8a23-d65b82bda993';

$id = $_GET['id']; 
$status = 0;

	$data_pesanan = mysqli_query($koneksi, "select sum(menu_pos_count) as jumlahmenu, menu_pos_title
					from billing_pos where menu_pos_id = '".$id."' and menu_pos_status_order = '".$status."'");
					while($jumlah = mysqli_fetch_array($data_pesanan)){
						$jlh = $jumlah['jumlahmenu'];
						$namamenu = $jumlah['menu_pos_title'];
						
					}
					
					echo '<font size="4">'.ucfirst($namamenu). ', Total : <span class="badge bg-success rounded-pill"><font color="#ffffff">'.$jlh.'</font></span></font>';
					
					
?>
