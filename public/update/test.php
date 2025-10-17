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
	<title>waiting list - semua</title>
	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css">
	
	<script src="https://code.jquery.com/jquery-1.10.2.js"></script>
	
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
	<script src="http://127.0.0.1:8000/update/bootbox.js"></script>
		
	<link href="css/style.css" rel="stylesheet">
	<link href="css/responsive.css" rel="stylesheet">
	<link href="css/custome.css" rel="stylesheet">
	<style>
		#loading {
			text-align: center;
			opacity: 0.7;
			background-color: #fff;
			z-index: 99;
		}

		#loading-image
		{
			z-index: 100;
		}
	</style>
</head>
<body>

<div class="" style="padding:30px;">

			<a href="http://127.0.0.1:8000/update/"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
				<path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.707 1.5ZM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5 5 5Z"/>
			</svg> Home </a> /  Waiting List &nbsp;&nbsp;<a class="btn btn-sm btn-info" id="refff" href="http://127.0.0.1:8000/update/waitinglist"><b>Refresh</b></a>
			
			<span style="float:right">
				<a class="btn btn-sm btn-default" style="border:solid #ebebeb 1px"><font color="#000000"><img src="drinkfood.png"/> Makanan & Minuman</font></a>
				&nbsp;&nbsp;
				<a href="http://127.0.0.1:8000/update/waitinglist_makanan" class="btn btn-sm btn-warning" style="border:solid #ebebeb 1px"><font color="#ffffff"><img src="food3.png"/> Makanan</font></a>
				&nbsp;&nbsp;
				<a href="http://127.0.0.1:8000/update/waitinglist_minuman" class="btn btn-sm" style="background-color:#f5c6cb;border:solid #ebebeb 1px"><font color="#ffffff"><img src="glass3.png"/> Minuman</font></a>
			</span>
			
			<br><br><br>

			<div class="row">
				<div class="col-xl-12 col-md-12" id="prefetch2">
					<form>
						<div class="input-group-prepend">
							<button class="btn btn-outline-primary" id="reset" onclick="document.getElementById('user').value = '';document.getElementById('userList').style.display = 'none';document.getElementById('user').focus();" type="button">Reset</button>
								<input type="text" name="user" id="user" class="form-control" placeholder="cari meja">
						</div>
  
							<p id="userList" class="col-xl-12 col-md-12" style="background-color:#ebebeb;"></p>
							
							<div id="loading" style="position:fixed;top;100px;right:40px">
								<img id="loading-image" src="loader_page5.gif" alt="Loading..." />
						 </div>

					</form>
				</div>
				
			</div>
			
			
			
			<div id="load_posts"></div>
		 
		 

	
</div>	
</body>
</html>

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
   
	$('#load_posts').load("wait_test.php");
	setInterval(function() {
		$('#loading').hide();
	}, 2000);
	 
  }) 
</script>

<script>
$(document).ready(function() 
{
  setInterval(function() {
	 loaddiv();
     $('#load_posts').load("wait_test.php").fadeIn("slow");
  }, 10000);

});

function loaddiv() 
{
  $('#loading').show();
}

function cache_clear() 
{
  window.location.reload(true);
  // window.location.reload(); use this if you do not remove cache
}
</script>

<script>  
$(document).ready(function(){ 

 $('.namamenu').tooltip({
  classes:{
   "ui-tooltip":"highlight"
  },
  position:{ my:'left center', at:'right+50 center'},
  content:function(result){
   $.post('tooltip.php', {
    id:$(this).attr('id')
   }, function(data){
    result(data);
   });
  }
 });
  
});  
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