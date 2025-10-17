<?php
date_default_timezone_set('Asia/Makassar');
 
    $connect = mysqli_connect("localhost","root","","konsep");  
    $b_status = 0;
	
    if(isset($_POST["query"]))
	{ 
		$key = $_POST["query"];
        $output = '';  

		$query0 = 	"select order_id,dinning_table_pos_title,created_at
					from billing_pos
					where menu_pos_status_order = $b_status and dinning_table_pos_title like '%$key%'
					group by order_id
					order by created_at asc limit 3";
		$result0 = mysqli_query($connect, $query0);
		
		$output = '<ul class="list-unstyled">';
		
		if(mysqli_num_rows($result0) > 0)
		{
			
			while($d = mysqli_fetch_array($result0))
			{
				$order_id = $d['order_id'];
			
				$query1 = "select billing_pos.menu_pos_title as nama_menu,billing_pos.menu_pos_count as kuantitas,billing_pos.created_at as waktu_menu,billing_pos.order_id as id_menu_pesan,
																	menu_category_pos.*,category_pos.title as nama_kategori
																	from billing_pos
																	join menu_category_pos
																	on billing_pos.menu_pos_id = menu_category_pos.menu_pos_id
																	join category_pos
																	on menu_category_pos.category_pos_id = category_pos.id
																	where billing_pos.order_id = $order_id and billing_pos.menu_pos_status_order = $b_status
																	order by category_pos.title";
				$result1 = mysqli_query($connect, $query1);
				
				$output .= '<div style="padding:15px;"><li><b><font color="#000000">Meja: '.$d['dinning_table_pos_title'].'</b></font><br></li>';
				
				$i = 1;													
				while($d_pesanan = mysqli_fetch_array($result1))
				{
					if($d_pesanan['nama_kategori']=='makanan')
					{
						$output .= '<li style="background-color:#ffeeba;padding:5px;margin:2px;"><font color="#000000">'.$i.'). '.$d_pesanan['nama_menu'].'</font> <font color="#ffffff"><span class="badge bg-success rounded-pill">'.$d_pesanan['kuantitas'].'</font></span><small><font color="#000000"><span style="float:right"><i>'.waktu($d_pesanan['waktu_menu']).'</i></span><br></font></small></li>';
					}
					else
					{
						$output .= '<li style="background-color:#f5c6cb;padding:5px;margin:2px;"><font color="#000000">'.$i.'). '.$d_pesanan['nama_menu'].'</font> <font color="#ffffff"><span class="badge bg-success rounded-pill">'.$d_pesanan['kuantitas'].'</font></span><small><font color="#000000"><span style="float:right"><i>'.waktu($d_pesanan['waktu_menu']).'</i></span><br></font></small></li>';
					}
					
					
					
					$i++;
				}
				
				$output .= '</div><hr>';
				
			}
		
			
														
        // $result = mysqli_query($connect, $query);

        // $output = '<ul class="list-unstyled">';  
        
        // if(mysqli_num_rows($result) > 0){  
           // while($row = mysqli_fetch_array($result))
			//{  
              //  $output .= '<li><a href="?order_id=123">'.$row["id_orderr"].'</a><br></li>';  
            //}  
        }
		else
		{  
            $output .= '<li>Tidak ditemukan</li>';  
        }  
    
		
		$output .= '</ul>';  
		echo $output;  
    }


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