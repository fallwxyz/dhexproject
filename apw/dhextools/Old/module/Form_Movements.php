
<!doctype html>

<head>
	<link rel="stylesheet" type="text/css" href="datepicker/epoch_v106_en/epoch_styles.css" />
	<script type="text/javascript" src="datepicker/epoch_v106_en/epoch_classes.js"></script>
	<script type="text/javascript">
		/*You can also place this code in a separate file and link to it like epoch_classes.js*/
		var dp_cal;
		window.onload = function() {
			dp_cal = new Epoch('input', 'popup', document.getElementById('popup_container'));

		};
	</script>
	<script language="JavaScript" src="datepicker/jsdate/ts_picker.js"></script>



	<script>
		$(document).ready(function() {
			$("#state").change(function() {
				// foo is the id of the other select box 
				if ($(this).val() == "I") {

					window.location = 'index.php?page=inventory&x=issued';
					<?php
					$_SESSION['selectI'] = "I";
					unset($_SESSION['selectR']);
					unset($_SESSION['selectA']);
					?>
					// $("#issued").show();
					//$("#receipt").hide();
				} else if ($(this).val() == "R") {

					window.location = 'index.php?page=inventory&x=receipt';
					<?php
					$_SESSION['selectR'] = "R";
					unset($_SESSION['selectI']);
					unset($_SESSION['selectA']);
					?>
					// $("#receipt").show();
					//$("#issued").hide();
				} else if ($(this).val() == "A") {

					window.location = 'index.php?page=inventory&x=adjust';
					<?php
					$_SESSION['selectA'] = "A";
					unset($_SESSION['selectR']);
					unset($_SESSION['selectI']);
					?>
					// $("#receipt").show();
					//$("#issued").hide();
				}
			});
		});
	</script>
</head>


<body>
	<?php
	include "connection/connect.php";
	include "jam.php";
	date_default_timezone_set("Asia/Jakarta");
	$tanggal = date("d", time());
	$bulan   = date("m", time());
	$tahun   = date("Y", time());
	$inpTime = $tahun . '-' . $bulan . '-' . $tanggal;
	$inpTimes = date("d-m-Y", time());
	$thnreg = substr($tahun, -2);
	?>

	<p>
		<hr>
		<?php
		/*
	if($_SESSION['select']=="I"){
	$iss="selected='selected'";
	} else if  ($_SESSION['select']=="R"){
	$rec="selected='selected'";
	} else if  ($_SESSION['select']=="A"){
	$adj="selected='selected'";
	}
	*/
		?>

	<table width="844" border="0">
		<tr>
			<td width="187">Transaction Type </td>
			<td width="7">:</td>
			<td width="398">
				<select id="state" name="state" style="width: 212px;">
					<option value="">- Select Transactions -</option>
					<?php 
					if (!isset($_GET['x'])){
						echo "";
					?>
					<option value="I">issued</option>
					<option value="R">receipt</option>
					<option value="A">adjust</option>
					<?php
					}
					else{
					?>
					<option value="I" 	<?php if ($_GET['x'] == "issued") {
											echo "selected='selected'";
										} ?>>Issued</option>
					<option value="R" 	<?php if ($_GET['x'] == "receipt") {
											echo "selected='selected'";
										} ?>>Receipt</option>
					<?php if ($_SESSION['Level'] <> 3) { ?> 
					<option value="A"
										<?php if ($_GET['x'] == "adjust") {
											echo "selected='selected'";
										} ?>> Adjustment</option>
										<?php }} ?>
				</select></td>
			<td width="234">System Date : <?= $inpTimes ?></td>
		</tr>
	</table>
	<hr>
	</p>
	<?php 
		if(!isset($_GET['x'])){
			echo "";
		}
		else{
	?>
	<?php if ($_GET['x'] == "receipt") { ?>
		<div id="receipt">

			<?php include "Entry_Receipt.php" ?>

		</div>
	<?php } else if ($_GET['x'] == "issued") { ?>
		<div id="issued">

			<? include "Entry_Issued.php" ?>
		</div>
	<?php } else if ($_GET['x'] == "adjust") { ?>
		<div id="issued">

			<? include "Entry_Adjustment.php" ?>
		</div>
	<?php } }?>
</body>