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
	<title>menu</title>
	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css">
	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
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




<section class="menu_area sect_pad menu_page">
     <div class="container wow fadeIn">

<center>
Menu:
	 <br><br>
	 
	<h6><a class="btn btn-sm btn-info" href="http://127.0.0.1:8000/update/waitinglist"><b>Waiting List</b></a></h6>
	<h6><a class="btn btn-sm btn-info" href="http://127.0.0.1:8000/update/pin"><b>Pin</b></a></h6>
	<h6><a class="btn btn-sm btn-info" href="http://127.0.0.1:8000/login" target="_blank"><b>Login Admin</b></a></h6>
</center>

     </div>
</section>

</body>
</html>




