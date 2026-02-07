<?php
session_start();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<body>
	<?php
	include "module/connection/connect.php";
	include "../modul/function.php";

	$nik = $_POST['_drop'];
	$pass = $_POST['_down'];
	$cekuser = mysqli_query($conn, "SELECT * FROM useradmin WHERE UserName = '$nik'");
	$jumlah = mysqli_num_rows($cekuser);
	$hasil = mysqli_fetch_array($cekuser);
	if ($jumlah == 0) {
	?>
		<script>
			alert("Periksa Kembali username anda");
			location = 'index.php';
		</script>
		<?php
	} else {
		if (hashing($pass, $hasil['Password'])) {
			if ($hasil['Level'] == 1) { //khusus administrator
				$_SESSION['Level'] = $hasil['Level'];
				$_SESSION['username'] = $hasil['UserName'];
				$_SESSION['FullName'] = $hasil['FullName'];
				$_SESSION['loginwhcode'] = $hasil['WHCode'];
		?>
				<script type="text/javascript">
					location = 'module/index.php';
				</script>
			<?php
			} elseif ($hasil['Level'] == 2) { //khusus user   or $hasil['Lvl'] ==3 or $hasil['Lvl'] ==4
				$_SESSION['Level'] = $hasil['Level'];
				$_SESSION['username'] = $hasil['UserName'];
				$_SESSION['FullName'] = $hasil['FullName'];
				$_SESSION['loginwhcode'] = $hasil['WHCode'];
			?>
				<script type="text/javascript">
					location = 'module/index.php';
				</script>
			<?php
			} elseif ($hasil['Level'] == 3) { //khusus super admin
				$_SESSION['Level'] = $hasil['Level'];
				$_SESSION['username'] = $hasil['UserName'];
				$_SESSION['FullName'] = $hasil['FullName'];
				$_SESSION['loginwhcode'] = $hasil['WHCode'];
			?>
				<script type="text/javascript">
					location = 'module/index.php';
				</script>
			<?php
			}
		} else {
			?>
			<script>
				alert("Periksa kembali Password anda");
				location = 'index.php';
			</script>
	<?php
		}
	}
	?>
</body>

</html>