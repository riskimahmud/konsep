<?php
$connect = mysqli_connect("localhost","root","","konsep");

if(isset($_POST["id"]))
{
		$id = $_POST["id"];
        $output = '';

		$query0 = "update billing_pos set menu_pos_status_order = '1' where id = '$id'";
		$result0 = mysqli_query($connect, $query0);
}

?>
