<?php 
date_default_timezone_set('Asia/Makassar');
include 'koneksi.php'; 
?>



<div class="" style="">

				<?php 
					$b_status = 0;
					$batas = 30;
					$halaman = isset($_GET['halaman'])?(int)$_GET['halaman'] : 1;
					$halaman_awal = ($halaman>1) ? ($halaman * $batas) - $batas : 0;	
 
					$previous = $halaman - 1;
					$next = $halaman + 1;
				
					$data = mysqli_query($koneksi, "select id
												from billing_pos
												where menu_pos_status_order = $b_status
												group by order_id limit 99
												");
									
					$jumlah_data = mysqli_num_rows($data);
					$total_halaman = ceil($jumlah_data / $batas);
 
					$data_pegawai = mysqli_query($koneksi, "select order_id,dinning_table_pos_title,created_at
															from billing_pos
															where menu_pos_status_order = $b_status
															group by order_id
															order by created_at asc
															limit $halaman_awal, $batas");
					$nomor = $halaman_awal+1;
				
				?>
         
		 
			<div class="row">
				<div class="col-xl-12 col-md-12">
					
                     <div class="mb-3 d-flex align-items-center justify-content-between">
                         <div class="show_results">
                             <small>Jumlah meja: <?php echo $jumlah_data; ?></small>
                         </div>
						 
                     </div>
					 
                     
					
					 <ul class="list-unstyled grid-container" style="padding:20px;height:100%">
                        <li class="single_item">
								 
							<div class="">
								<div class="">
									<div class="row">

										<?php
											while($d = mysqli_fetch_array($data_pegawai))
											{
												$order_id = $d['order_id'];
												// var_dump($d['menu_pos_title']);
												$data_billing = mysqli_query($koneksi,"select id from dinning_table_pos where order_id = $order_id");
												while($dd = mysqli_fetch_array($data_billing))
												{
													$id_billing = $dd['id'];
												}
					
										?>
				
											<div class="col-xs-3">
												<div class="card bg-success" style="padding:5px;">
													<div class="card-body" style="padding:3px;">
		
														<b><font size="4" color="#ffffff">
																<span class="badge bg-danger rounded-pill"><?php echo $nomor++; ?></span> 
																	<?php echo $d['dinning_table_pos_title']; ?>
														</font></b> 
												
														<a href="http://127.0.0.1:8000/auth/pos/billing/create/<?php echo $id_billing; ?>" class="btn-primary btn-sm" target="_blank">Billing ></a> 
						
														<font size="2" color="#ffffff"><span style="float:right"><?php echo date('d M y H:i',strtotime($d['created_at'])); ?></span></font>
							
														<!--- <h5 class="card-title">Meja: <?php echo $d['dinning_table_pos_title']; ?></h5> --->
							
														<?php
															$i = 1;
															$count_makanan = 0;
															$count_minuman = 0;
															
															$count_nama_menu = 0;
															
															$data_pesanan = mysqli_query($koneksi, "select billing_pos.id as idmenu,billing_pos.menu_pos_id as idmenuok,billing_pos.menu_pos_title as nama_menu,billing_pos.menu_pos_count as kuantitas,billing_pos.created_at as waktu_menu,billing_pos.order_id as id_menu_pesan,
																	menu_category_pos.*,category_pos.title as nama_kategori
																	from billing_pos
																	join menu_category_pos
																	on billing_pos.menu_pos_id = menu_category_pos.menu_pos_id
																	join category_pos
																	on menu_category_pos.category_pos_id = category_pos.id
																	where billing_pos.order_id = $order_id and billing_pos.menu_pos_status_order = $b_status
																	order by category_pos.title
																	");
															while($d_pesanan = mysqli_fetch_array($data_pesanan)){
																			
																			
															
															?>
								
															<?php if($d_pesanan['nama_kategori']=='makanan'){
																$count_makanan += 1;
																$count_nama_menu += 1; 
															?>
								
									
															
															
															<table class="table table-borderless mb-1">

																<tbody>
																	<tr class="table-warning">
																		<td class="p-1">
																			<?php echo $d_pesanan['nama_menu']; ?>
																			
																			
																			<!-----
																			
																			<a href="#" class="menumakanan" id="<?php echo $d_pesanan['idmenuok']; ?>" title=" ">
																				<?php echo $d_pesanan['nama_menu']; ?>
																			</a>
																			
																			<span class="loadklas" id="load<?php echo $d_pesanan['idmenuok']; ?>" style="display:none;margin-left:25px;position:fixed">
																				<img id="" width="20px" height="20px" src="loader.gif" alt="Loading..." />
																			</span>
																			
																			<span class="tooltipinfo card" id="tooltipinfo<?php echo $d_pesanan['idmenuok']; ?>" style="display:none;background-color:#ECFFDC;padding:10px;position:fixed;z-index:9999;left:30px;top:160px;border-radius: 10px;"></span>
																			--->
																			
																				<span class="badge bg-success rounded-pill">
																					<font color="#ffffff"><b><?php echo $d_pesanan['kuantitas']; ?></b></font>
																				</span>
																				
																		</td>
																		<!--- <td scope="row"><?php echo $d_pesanan['nama_menu']; ?> <span class="badge bg-success rounded-pill"><font color="#ffffff"><b><?php echo $d_pesanan['kuantitas']; ?></b></font></span></td> --->
																		<!--- <td><?php echo $d_pesanan['kuantitas']; ?></td> ---->
											
																		<td class="p-1">
																			<span style=""><small><?php echo waktu($d_pesanan['waktu_menu']); ?></small></span>
																			
																			<?php
																				$id_menu_now = $d_pesanan['idmenuok'];
																			
																				$data_jlh_total = mysqli_query($koneksi, "select sum(menu_pos_count) as jumlahmenu
																				from billing_pos where menu_pos_id = '".$id_menu_now."' and menu_pos_status_order = '".$b_status."'");
																				while($jumlah_menu = mysqli_fetch_array($data_jlh_total)){
																					$jlh_total = $jumlah_menu['jumlahmenu'];
																				}
																				?>
																				
																				<span class="badge bg-danger rounded-pill">
																					<font color="#ffffff"><u><?php echo $jlh_total; ?></u></font>
																				</span>
																		</td>
																		
																		<td class="p-1">
																			<span style="float:right">
																				<span class="remove btn-sm btn-primary" id="del_<?= $d_pesanan['idmenu'] ?>" data-id="<?= $d_pesanan['idmenu'] ?>" data-menu="<?= $d_pesanan['nama_menu'] ?>" data-jlh="<?= $d_pesanan['kuantitas'] ?>">Diantar</span>
																			</span>
																			
																		</td>
																		
																	</tr>
																</tbody>
															</table>
								
															<?php }else if($d_pesanan['nama_kategori']=='minuman'){
																	$count_minuman += 1; 
															?>
								
															<table class="table table-borderless mb-1">
																<tbody>
																	<tr class="table-danger">
																		<td class="p-1">
																			<?php echo $d_pesanan['nama_menu']; ?>
																			
																			<!----
																			<a href="#" class="menumakanan" id="<?php echo $d_pesanan['idmenuok']; ?>" title=" ">
																				<?php echo $d_pesanan['nama_menu']; ?>
																			</a>
																			
																			<span class="loadklas" id="load<?php echo $d_pesanan['idmenuok']; ?>" style="display:none;margin-left:25px;position:fixed">
																				<img id="" width="20px" height="20px" src="loader.gif" alt="Loading..." />
																			</span>
																			
																			<span class="tooltipinfo card" id="tooltipinfo<?php echo $d_pesanan['idmenuok']; ?>" style="display:none;background-color:#ECFFDC;padding:10px;position:fixed;z-index:9999;left:30px;top:160px;border-radius: 10px;"></span>
																			---->
																			
																				<span class="badge bg-success rounded-pill">
																					<font color="#ffffff"><b><?php echo $d_pesanan['kuantitas']; ?></b></font>
																				</span>
																				
																		</td>
																		<!--- <td><span style="float:left"><?php echo $d_pesanan['nama_menu']; ?> <span class="badge bg-success rounded-pill"><font color="#ffffff"><b><?php echo $d_pesanan['kuantitas']; ?></b></font></span></span></td> --->
																		<!--- <td><?php echo $d_pesanan['kuantitas']; ?></td> ---->
												
																		<td class="p-1">
																			<span style="">
																				<small><?php echo waktu($d_pesanan['waktu_menu']); ?></small>
																			</span>
																			
																			<?php
																				$id_menu_now2 = $d_pesanan['idmenuok'];
																			
																				$data_jlh_total2 = mysqli_query($koneksi, "select sum(menu_pos_count) as jumlahmenu
																				from billing_pos where menu_pos_id = '".$id_menu_now2."' and menu_pos_status_order = '".$b_status."'");
																				while($jumlah_menu2 = mysqli_fetch_array($data_jlh_total2)){
																					$jlh_total2 = $jumlah_menu2['jumlahmenu'];
																				}
																				?>
																				
																				<span class="badge bg-danger rounded-pill">
																					<font color="#ffffff"><u><?php echo $jlh_total2; ?></u></font>
																				</span>
																		</td>
																		
																		<td class="p-1">
																			<span style="float:right">
																				<span class="remove btn-sm btn-primary" id="del_<?= $d_pesanan['idmenu'] ?>" data-id="<?= $d_pesanan['idmenu'] ?>" data-menu="<?= $d_pesanan['nama_menu'] ?>" data-jlh="<?= $d_pesanan['kuantitas'] ?>">Diantar</span>
																			</span>
																		</td>
																	</tr>
																</tbody>
															</table>
									
															<?php }$i++;}?>
							
															<span style="float:right">
																<font size="2" color="#ffffff">
																	Makanan: 
																	<?php if($count_makanan==0)
																	{
																		$c_mak = '-';
																	}
																	else
																	{
																		$c_mak = $count_makanan;
																	}
																	echo '<b>'.$c_mak.'</b>'; 
																	?> |
																	Minuman: 
																	<?php if($count_minuman==0)
																	{
																		$c_min = '-';
																	}
																	else
																	{
																		$c_min = $count_minuman;
																	}
																	echo '<b>'.$c_min.'</b>';  
																	?>
																</font>
															</span>

													</div>
												</div>
											<br>
											</div>
		 
		 
											<div>&nbsp;</div>
		
											<?php } ?>
									</div>
								</div>
							</div>
						</li>
                     </ul>
					
					 
                    <nav>
						<ul class='pagination justify-content-center'>
							<li class="page-item">
								<a class="page-link" <?php if($halaman > 1){ echo "href='?halaman=$previous'"; } ?>>Sebelumnya</a>
							</li>
							<?php 
							for($x=1;$x<=$total_halaman;$x++)
							{
								if(isset($_GET['halaman']))
								{
									$hal_now = $_GET['halaman'];
								}
								else
								{
									$hal_now = 1;
								}
							
							
								if($x==$hal_now)
								{
									$aktif = 'active';
								}
								else
								{
									$aktif = '';
								}
							?>
							
							<li class="page-item"><a class="page-link <?php echo $aktif; ?>" href="?halaman=<?php echo $x ?>"><?php echo $x; ?></a></li>
							<?php } ?>
					
							<li class="page-item">
								<a class="page-link" <?php if($halaman < $total_halaman) { echo "href='?halaman=$next'"; } ?>>Selanjutnya</a>
							</li>
						</ul>
					</nav>
					<p>&nbsp;</p>
                
				</div>
				
			</div>

		
	
</div>	


<?php

 function waktu($time_db)
 { 
 date_default_timezone_set('Asia/Makassar');
 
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
 
 function get_config_bytes($val) 
 {
    $val = trim($val);
    $last = strtolower($val[strlen($val)-1]);       
    switch($last) {
        case 'g':
            $val *= 1024;
        case 'm':
            $val *= 1024;
        case 'k':
            $val *= 1024;
    }
    return $this->fix_integer_overflow($val);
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
 
    });


	
</script>

<script>
  $(window).on('load', function () {
    $('#loading').hide();
  }) 
</script>




<script type="text/javascript">
    $(".remove").click(function()
	{
        var id = $(this).data('id');
		var menu = $(this).data('menu');
		var jlh = $(this).data('jlh');
		var konfirmasi = menu+" ("+jlh+") diantar?"

        if(confirm(konfirmasi))
        {
            $.ajax({  
                    url:"menudiantar.php",  
                    method:"POST",  
                    data:{id:id},
					error: function() 
					{
						alert('Gagal update');
					},
                    success:function(data)  
                    {  
                        location.reload(true);  
                    }
					
            }); 
        }
    });


</script>

<script>  
$(document).ready(function(){

$(".menumakanan" ).hover(function() {
	
    	$(".loadklas").hide();
		$(".tooltipinfo").hide();
		
		var idt = $(this).attr('id');
		var url_kirim = 'tooltip.php?id='+idt;
		
		var load_tootltip = 'load'+idt;
		$("#"+load_tootltip+"").show();
		
		var query = '1234'; 
		
		var tooltipinfo = 'tooltipinfo'+idt;
		
		$.ajax({  
                    url:url_kirim,  
                    method:"POST",  
                    data:{query:query},  
                    success:function(data)  
                    {
						$("#"+load_tootltip+"").hide();
                        $("#"+tooltipinfo+"").fadeIn();  
                        $("#"+tooltipinfo+"").html(data);  
                    }  
                }); 
	
}, function(){
    $(".loadklas").hide();
	$(".tooltipinfo").hide();
})	

});  
</script>

