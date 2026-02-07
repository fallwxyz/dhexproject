<?
session_start(); 
include"connection/connect.php";
if(isset($_GET['trn'])){
$trn=trim($_GET['trn']);
$sc=trim($_GET['sc']);
$lin=trim($_GET['lin']);
$id=trim($_GET['id']);
$cc=trim($_GET['cc']);
}
$sql=mysql_query("
DELETE FROM stktrndetails WHERE StkTrnNum='$trn' and StockCode='$sc' and Line='$lin' and id='$id'
");


if($sql){ 
if($cc=="r") {
?>
<script type="text/javascript">
window.location='index.php?page=inventory&x=receipt';
</script>
<?
} else if ($cc=="i") {
?>
<script type="text/javascript">
window.location='index.php?page=inventory&x=issued';
</script>
<?
} else if ($cc=="a") {
?>
<script type="text/javascript">
window.location='index.php?page=inventory&x=adjust';
</script>
<?
}
}
?>