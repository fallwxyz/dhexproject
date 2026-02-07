<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbnm = 'db_whs_temp'; 

/*$host = 'YUIM-PC\SQLEXPRESS';
$user = '';
$pass = '';
$dbnm = 'APWoktober2008'; */

$conn = mysqli_connect ($host, $user, $pass);
if ($conn) {
	$buka = mysqli_select_db($conn, $dbnm);
	if (!$buka) {
		die ("Database tidak dapat dibuka");	
	}
} else {
	die ("Server SQL Server tidak terhubung");	
}
?>
