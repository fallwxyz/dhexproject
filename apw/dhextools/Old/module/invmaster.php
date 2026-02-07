<? session_start(); ?>
<html>
<head>
<title>Master From Syspro</title>
<script language="javascript">
function Reseller(stockcode,desc,size,kw,stockuom,othuom,uomfact){
 
   
   window.opener.document.inventory.stockcode4.value=stockcode; 
   window.opener.document.inventory.descr4.value=desc;  
    window.opener.document.inventory.size4.value=size; 
	 window.opener.document.inventory.kw4.value=kw; 
	 window.opener.document.inventory.stockuom4.value=stockuom; 
	  window.opener.document.inventory.altuom4.value=othuom; 
	  window.opener.document.inventory.uomfact4.value=uomfact*1; 
   self.close();
   
}
</script>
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
  background:#104386;
  color:#99CCFF;
  font-weight:bold;
}
</style>
</head>
<body>
<?php
//$objConnect = mysqli_connect("192.168.10.10\LNFP3","sa","in9-ter(_ac9-_sa") or die("Error Connect to Database");
//$objDB = mysqli_select_db("APWoktober2008");

include "connection/connectionsyspro.php";

if (isset($_POST['tamcar'])) {
$search=$_POST['cari'];
$kwsize=$_POST['carsize'];
$seskw=$_POST['carkw'];
$_SESSION['cari1']=$search;
$_SESSION['size1']=$kwsize;
$_SESSION['kw1']=$seskw;
$sesicari1=strtoupper ($_SESSION['cari1']);
$sesisize=strtoupper ($_SESSION['size1']);
$sesikw=strtoupper ($_SESSION['kw1']);
}
if (isset($_POST['tamall'])) {
unset($_SESSION['cari1']);
unset($_SESSION['size1']);

}
$strSQL = "
SELECT 
StockCode AS stockcode,
Description AS description,
UserField1 AS size,
UserField3 AS kw,
DrawOfficeNum AS drawofficenum,
UserField5,
CASE WHEN StockUom='M2' THEN AlternateUom ELSE StockUom END AS stockuom,
OtherUom,
CASE WHEN StockUom<>'SET' THEN ConvFactAltUom / ConvFactOthUom ELSE ConvFactOthUom END AS UomFactor
FROM InvMaster Where Len(StockCode)='18' and UserField3 in ('1','P','S','C','2','E')
and ( Description LIKE '%$sesicari1%' and UserField1 LIKE '%$sesisize%' and UserField3 LIKE '%$sesikw%' )
and ConvFactOthUom>0

union all

SELECT 
StockCode AS stockcode,
Description AS description,
CASE WHEN LEN(UserField1)<=0 THEN '-'  ELSE UserField1 END AS size,
CASE WHEN LEN(UserField3)<=0 THEN '-' ELSE UserField3 END AS kw,
DrawOfficeNum AS drawofficenum,
CASE WHEN LEN(UserField5)<=0 THEN '-' ELSE UserField5 END AS UserField5,
CASE WHEN StockUom='M2' THEN AlternateUom ELSE StockUom END AS stockuom,
OtherUom,
1 AS UomFactor
FROM InvMaster Where Len(StockCode)<>'18' and WarehouseToUse in ('MC')
--and ( Description LIKE '%$sesicari1%' and UserField1 LIKE '%$sesisize%' and UserField3 LIKE '%$sesikw%' )
and ConvFactOthUom>0
ORDER BY Description,UserField1,UserField3

";
$objQuery = mysqli_query($conn, $strSQL) or die (" Error Query [".$strSQL."]");
$Num_Rows = mysqli_num_rows($objQuery);
$rows = mysqli_fetch_array($objQuery);
 
$Per_Page = 100;   // Per Page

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
<font style="font-weight:bold;">&raquo; MASTER FROM SYSPRO </font>
<form name="deptcar" method="post">
<table width="538" border="0">
  <tr>
    <td width="74">Desc</td>
    <td width="8">:</td>
    <td width="434"><input type="text" value="<?=$sesicari1?>" name="cari" style="text-transform:uppercase;" size="30" maxlength="30" > <input type="submit" name="tamcar" value="Search " /> <input type="submit" name="tamall" value="Select All " /></td>
  </tr>
  <tr>
    <td width="74">Size</td>
    <td width="8">:</td>
    <td width="434"><input type="text" value="<?=$sesisize?>" style="text-transform:uppercase;" name="carsize" size="15" maxlength="8" ></td>
  </tr>
  <tr>
    <td width="74">KW</td>
    <td width="8">:</td>
    <td width="434"><input type="text" value="<?=$sesikw?>" style="text-transform:uppercase;" name="carkw" size="15" maxlength="8" ></td>
  </tr>
</table>
<table width="599" border="1" >
  <tr>
    <th width="470"> Description </th>
    <th width="121"> Size </th>
	<th width="49"> KW </th>
	<th width="73"> Surface </th>
    <th width="69"> Caliber </th>
	<th width="69"> UOM </th>
	<th width="69"> FactUom </th>
  </tr>
<?php
for($i=$Page_Start;$i<$Page_End;$i++)
{
$stockcode=$rows['stockcode'];
$description=$rows['description'];
$size=$rows['size'];
$kw=$rows['kw'];
$drawofficenum=$rows['drawofficenum'];
$userfield5=$rows['userfield5'];
$stockuom=$rows['stockuom'];
$OtherUom=$rows['OtherUom']; 
$UomFactor=$rows['UomFactor']; 
$nilbulat=$UomFactor-floor($UomFactor) ;



$stockcode1 = trim(str_replace(" ", "_", $stockcode));
$description1 = trim(str_replace(" ", "_", $description));
$size1 = trim(str_replace(" ", "_", $size));
$kw1 = trim(str_replace(" ", "_", $kw));
$drawofficenum1 = trim(str_replace(" ", "_", $drawofficenum));
$userfield51 = trim(str_replace(" ", "_", $userfield5));
$stockuom1 = trim(str_replace(" ", "_", $stockuom));
$OtherUom1 = trim(str_replace(" ", "_", $OtherUom));
$UomFactor1 = trim(str_replace(" ", "_", $UomFactor));


?>
  <tr>
    <td><?php if($nilbulat==0 ){ echo"<A HREF=javascript:Reseller('$stockcode1','$description1','$size1','$kw1','$stockuom1','$OtherUom1','$UomFactor1') />$description"; } else { echo" <font color='#FF0000'>$description</font>"; } ?></td>
    <td><?= $rows['size'];?></td>
	<td><?= $rows['kw'];?></td>
	<td><?= $rows['drawofficenum'];?></td>
	<td><?= $rows['userfield5'];?></td>
	<td><?= $rows['stockuom'];?></td>
	<td><?= $rows['UomFactor'] * 1;?></td>
  </tr>
<?php
}
?>
</table>

<br>
Total : <?= $Num_Rows;?> Record(s) - <?=$Num_Pages;?> Page(s) 
<?php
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
mysqli_close($objConnect);
?>
</form>
</body>
</html>