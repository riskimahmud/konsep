<?php
date_default_timezone_set('Asia/Makassar');
//include koneksi database

$q = random();

if($q) 
{

    //redirect ke halaman index.php 
    header("location: pin.php");

} 
else 
{

    //pesan error gagal insert data
    echo "Data Gagal Disimpan!";

}



function random()
{
   include('koneksi.php');
	
   $lclReferCode = rand(1000,9999);
   $qryResult = mysqli_query($koneksi,"select * from pin where pin = $lclReferCode");
   $checkRow=mysqli_num_rows($qryResult);
   if ($checkRow>0) 
   {
        return random();
   }
   else
   {
		$waktu = date("Y-m-d H:i:s",time());
		$q = mysqli_query($koneksi,"insert into pin(pin,dibuat,digunakan) values ('$lclReferCode','$waktu','Belum Digunakan')");
        return true;
   }
}

?>