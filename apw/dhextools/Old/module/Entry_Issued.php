<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "connection/connect.php";
include "jam.php";

date_default_timezone_set("Asia/Jakarta");

$tanggal = date("d");
$bulan   = date("m");
$tahun   = date("Y");
$inpTime = "$tahun-$bulan-$tanggal";
$thnreg  = substr($tahun, -2);

// ================= SAFE SESSION =================
$username       = $_SESSION['username'] ?? '';
$loginwhcode    = $_SESSION['loginwhcode'] ?? '';
$_SESSION['Idisabled'] = $_SESSION['Idisabled'] ?? '';
$_SESSION['btndisabled_I'] = $_SESSION['btndisabled_I'] ?? '';

// ================= HANDLE SEARCH =================
$sesicari1 = $_POST['query'] ?? '';

// ================= REFRESH =================
$ixc = $_GET['ixc'] ?? null;
if ($ixc !== null) {
    $sqlrefresh = mysqli_query($conn,
        "SELECT StkTrnNum FROM stktransactions
         WHERE WHCode='$loginwhcode'
         AND MONTH(ActDate)='$bulan'
         AND YEAR(ActDate)='$tahun'
         GROUP BY StkTrnNum"
    );
    $trnnum = mysqli_fetch_assoc($sqlrefresh);
    $_SESSION['NoTransaksi_I'] = $trnnum['StkTrnNum'] ?? '';
}

// ================= GET PENDING =================
$quxx = mysqli_query($conn,
    "SELECT * FROM stktransactions
     WHERE TrnType='L'
     AND Operator='$username'
     AND SUBSTRING(StkTrnNum,5,1)='I'"
);

$jmlpending   = mysqli_num_rows($quxx);
$querypending = mysqli_fetch_assoc($quxx) ?: [];
$trnpending   = $querypending['StkTrnNum'] ?? '';

// ================= SESSION DATA =================
$cuswhcodes = $_SESSION['custwhcodex'] ?? '';
$cuscode    = $_SESSION['Icustcode'] ?? '';
$custname   = $_SESSION['Icustname'] ?? '';
$addr       = $_SESSION['Icustaddr'] ?? '';
$addr2      = $_SESSION['Icustaddr2'] ?? '';
$city       = $_SESSION['Icity'] ?? '';
$cont       = $_SESSION['Icontact'] ?? '';
$plat       = $_SESSION['Iplat'] ?? '';
$telp       = $_SESSION['Itelp'] ?? '';
$reference  = $_SESSION['Ireference'] ?? '';
$notation   = $_SESSION['Inotation'] ?? '';
$memo       = $_SESSION['Imemo'] ?? '';
$dTime      = $_SESSION['Idate'] ?? $inpTime;

// ================= TRANSACTION NUMBER =================
$codetrn = $_SESSION['NoTransaksi_I'] ?? $trnpending;

// ================= DISABLE LOGIC =================
if ($jmlpending > 0) {
    $_SESSION['Idisabled'] = 'readonly';
} else {
    $_SESSION['Idisabled'] = '';
}

// ================= HTML =================
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Code Whs</title>

<style>
.simple-style { font-size:10px; border-collapse:collapse; width:100%; }
.simple-style td, .simple-style th {
    border:1px solid #CFCFCF;
    padding:5px;
    text-align:center;
}
.simple-style th { background:#dedede; }
</style>

<script>
function isNumberKey(evt){
    let c = evt.which ? evt.which : evt.keyCode;
    if (c == 45 || c == 190) return true;
    if (c > 31 && (c < 48 || c > 57)) return false;
    return true;
}
</script>
</head>

<body>

<form method="post">

<table width="100%">
<tr>
<td>Warehouse</td>
<td>:</td>
<td>
<input type="text" readonly name="Iwhcode" value="<?= htmlspecialchars($loginwhcode) ?>">
</td>
</tr>

<tr>
<td>Trn Date</td>
<td>:</td>
<td>
<input type="text" readonly name="Idate" value="<?= htmlspecialchars($dTime) ?>">
</td>
</tr>

<tr>
<td>Customer</td>
<td>:</td>
<td>
<input type="text" readonly size="5" value="<?= htmlspecialchars($cuswhcodes) ?>">
<input type="text" readonly size="10" value="<?= htmlspecialchars($cuscode) ?>">
<a href="javascript:void(0)"
   onclick="window.open('popup_customer.php','cust','width=700,height=650,scrollbars=yes')">
<img src="pic/Find.png">
</a>
<input type="text" readonly style="border:0" value="<?= htmlspecialchars($custname) ?>">
</td>
</tr>

<tr>
<td>Address</td>
<td>:</td>
<td><textarea readonly><?= htmlspecialchars($addr) ?></textarea></td>
</tr>

<tr>
<td>City</td>
<td>:</td>
<td><input type="text" readonly value="<?= htmlspecialchars($city) ?>"></td>
</tr>

<tr>
<td>StockCode</td>
<td>:</td>
<td>
<input type="text" name="Iscode" readonly>
<a href="javascript:void(0)"
   onclick="window.open('popup_stockcode.php','stock','width=700,height=650,scrollbars=yes')">
<img src="pic/Find.png">
</a>
</td>
</tr>

<tr>
<td>Qty Box</td>
<td>:</td>
<td>
<input type="text" name="Itrnbox" onkeypress="return isNumberKey(event)">
</td>
</tr>

<tr>
<td>Qty Pcs</td>
<td>:</td>
<td>
<input type="text" name="Itrnpcs" onkeypress="return isNumberKey(event)">
</td>
</tr>

<tr>
<td colspan="3">
<button type="submit" name="Ilist">List</button>
</td>
</tr>

</table>

</form>

</body>
</html>
