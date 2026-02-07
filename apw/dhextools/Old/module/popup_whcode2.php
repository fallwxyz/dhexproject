<? session_start(); ?>
<html>
<head>
<title>Data Tipe Barang</title>
<style type="text/css">
table[border="1"] {
  border-collapse:collapse;
  font:normal normal 11px Trebuchet,"Trebuchet MS",Arial,Sans-Serif;
  color:#3366CC;
}

table[border="1"] tr {
  background:#E1D4C1;
  overflow:auto;
}

table[border="1"] th,
table[border="1"] td {
  vertical-align:top;
  padding:5px 15px;
  border:1px solid #fff;
}

table[border="1"] td:nth-child(odd) {
  background:#F5EDE3;
}

table[border="1"] th {
  background:#333333;
  color:#FFFFFF;
  font-weight:bold;
}
</style>
</head>
<body>
<? if ($_GET['s']=="r") { ?>
<script language="javascript">
function Reseller(cuscode,cusname,box,pcs,factor){
   
   
   window.opener.document.receipt.Rscode.value=cuscode; 
   window.opener.document.receipt.Rdesc.value=cusname;  
   window.opener.document.receipt.uombox.value=box; 
   window.opener.document.receipt.uompcs.value=pcs; 
    window.opener.document.receipt.uomfact.value=factor; 

   self.close();
   
}
</script>

<? }  else if ($_GET['s']=="i") {?>
<script language="javascript">
function Reseller(cuscode,cusname,box,pcs,factor){
   
   
   window.opener.document.issued.Iscode.value=cuscode; 
   window.opener.document.issued.Idesc.value=cusname;  
   window.opener.document.issued.uombox.value=box; 
   window.opener.document.issued.uompcs.value=pcs;
   window.opener.document.issued.uomfact.value=factor;
   self.close();
   
}
</script>
<? } else if ($_GET['s']=="a") { ?>
<script language="javascript">
function Reseller(cuscode,cusname,box,pcs,factor){
   
   
   window.opener.document.adj.Ascode.value=cuscode; 
   window.opener.document.adj.Adesc.value=cusname;  
   window.opener.document.adj.uombox.value=box; 
   window.opener.document.adj.uompcs.value=pcs;
   window.opener.document.adj.uomfact.value=factor;
   self.close();
   
}
</script>
<? } else if ($_GET['s']=="whc") { ?>
<script language="javascript">
function Reseller(whc,desc,city,prov,suggest,addr,idprop){
  
   
   
   window.opener.document.whscode.initialcode1.value=whc; 
   window.opener.document.whscode.desc1.value=desc;  
   window.opener.document.whscode.city1.value=city;  
     window.opener.document.whscode.addrx1.value=addr;  
	 var selectedDis =  window.opener.document.whscode.provinsi.value=idprop;  //
   // end opener for select nama
   selectedDis.selected = true;

   self.close();
   
}
</script>
<? } ?>
<?
//$objConnect = mysql_connect("192.168.10.10\LNFP3","sa","in9-ter(_ac9-_sa") or die("Error Connect to Database");
//$objDB = mysql_select_db("APWoktober2008");

include"connection/secondconnection.php";

if (isset($_POST['tamcar'])) {
$search=$_POST['cari'];
$kwsize=$_POST['carsize'];
$_SESSION['cari1']=$search;
$_SESSION['size1']=$kwsize;
$sesicari1=strtoupper ($_SESSION['cari1']);
$sesisize=strtoupper ($_SESSION['size1']);
}
if (isset($_POST['tamall'])) {
unset($_SESSION['cari1']);
unset($_SESSION['size1']);

}
$fungs=$_SESSION['scodex'];
$strSQL = "Select province.Id,WHCode,WHAddress,WHCity,WHDescription,Province from whmaster 
LEFT OUTER JOIN province ON whmaster.Province_Id=province.Id
where WHDescription LIKE '%$_SESSION[cari1]%' and WHCode LIKE '%$whcode%' ORDER BY WHCode";
$objQuery = mysql_query($strSQL) or die (" Error Query [".$strSQL."]");
$Num_Rows = mysql_num_rows($objQuery);
 
$Per_Page = 300;   // Per Page

$Page = $_GET["Page"];
if(!$_GET["Page"])
{
	$Page=1;
}

$Prev_Page = $Page-1;
$Next_Page = $Page+1;

$Page_Start = (($Per_Page*$Page)-$Per_Page);
if($Num_Rows<=$Per_Page)
{
	$Num_Pages =1;
}
else if(($Num_Rows % $Per_Page)==0)
{
	$Num_Pages =($Num_Rows/$Per_Page) ;
}
else
{
	$Num_Pages =($Num_Rows/$Per_Page)+1;
	$Num_Pages = (int)$Num_Pages;
}
$Page_End = $Per_Page * $Page;
IF ($Page_End > $Num_Rows)
{
	$Page_End = $Num_Rows;
}

?>
<form name="deptcar" method="post">

<table width="538" border="0">
  <tr>
    <td width="74">Desc</td>
    <td width="8">:</td>
    <td width="434"><input type="text" value="<?=$sesicari1?>" name="cari" style="text-transform:uppercase;" size="30" maxlength="30" > <input type="submit" name="tamcar" value="Search " /> <input type="submit" name="tamall" value="See All " /></td>
  </tr>
</table>
<table width="535" border="1" >
  <tr>
  <th width="98"> WHCode </th>
    <th width="198"> MD Description </th>
	<th width="88"> City </th>
    <th width="123"> Province </th>
	</tr>
<?
for($i=$Page_Start;$i<$Page_End;$i++)
{
$WHCode=trim(mysql_result($objQuery,$i,"WHCode"));
$WHAddress=trim(mysql_result($objQuery,$i,"WHAddress"));
$WHCity=trim(mysql_result($objQuery,$i,"WHCity"));
$WHDescription=trim(mysql_result($objQuery,$i,"WHDescription"));
$Province=trim(mysql_result($objQuery,$i,"Province"));
$id_prop=trim(mysql_result($objQuery,$i,"Id"));





$WHCode1 = trim(str_replace(" ", "_", $WHCode));
$WHAddress1 = trim(str_replace(" ", "_", $WHAddress));
$WHCity1 = trim(str_replace(" ", "_", $WHCity));
$WHDescription1 = trim(str_replace(" ", "_", $WHDescription));
$Province1 = trim(str_replace(" ", "_", $Province));
$id_prop1 = trim(str_replace(" ", "_", $id_prop));

$kodeentry="C";
$sqlnoreg=mysql_query("Select * from custmaster where WHCode='$WHCode' group by CustCode");
$jhx=mysql_num_rows($sqlnoreg);
$len=strlen($jhx+1);
$total1=$jhx+1;
if($len==1){
$nil="000";
}
else if ($len==2){
$nil="00";
}
elseif ($len==3){
$nil="0";
}
elseif ($len==4){
$nil="";
}
else{
$nil="0000";
}
$suggest=trim($kodeentry.$WHCode.$nil.$total1);
?>
  <tr>
    <td><? echo"<A HREF=javascript:Reseller('$WHCode1','$WHDescription1','$WHCity1','$Province1','$suggest','$WHAddress1','$id_prop1') />$WHCode"; ?></td>
	<td><?=$WHDescription?></td>
    <td><?=$WHCity?></td>
	<td><?=$Province?></td>
  </tr>
<?
}
?>
</table>

<br>
Total <?= $Num_Rows;?> Record(s) - <?=$Num_Pages;?> Page(s) 
<?
if($Prev_Page)
{
	echo " <a href='$_SERVER[SCRIPT_NAME]?Page=$Prev_Page'><< Back</a> ";
}

for($i=1; $i<=$Num_Pages; $i++){
	if($i != $Page)
	{
		$page="[ <a href='$_SERVER[SCRIPT_NAME]?Page=$i'>$i</a> ]";
	}
	else
	{
		$page= "<b> $i </b>";
	}
}
if($Page!=$Num_Pages)
{
	echo " <a href ='$_SERVER[SCRIPT_NAME]?Page=$Next_Page'>Next>></a> ";
}
mysql_close($objConnect);
//} else {
//echo"Order Pola Sudah Maksimal";
//}
?>
</form>
</body>
</html>