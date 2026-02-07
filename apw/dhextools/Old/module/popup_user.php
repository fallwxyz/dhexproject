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
<?
if (isset($_GET['bv'])) { 
$bv=trim($_GET['bv']);
$usr=trim($_GET['usr']);
$whc=trim($_GET['whc']);
if($bv=='x') {
$lev="Level in ('1','2','3')";
} else if ($bv=='y') {
$lev="Level in ('2','3') and useradmin.WHCode in ('$whc')";
} else if ($bv=='z') {
$lev="Username in ('$usr') and useradmin.WHCode in ('$whc')";
}
}
?>
<? if ($_GET['s']=="user") { ?>
<script language="javascript">
function Reseller(lev,un,pass,fn,uad,contact,whcode,whdesc,whcity,usr){ 
 
 var str = uad;
var res = str.replace(/%/g, "\n");
var addrx = res.replace(/_/g, " ");
   
var unx = un.replace(/_/g, " "); 
var fnx = fn.replace(/_/g, " "); 
var contactx = contact.replace(/_/g, " "); 
var whcodex = whcode.replace(/_/g, " "); 
var whdescx = whdesc.replace(/_/g, " "); 
var whcityx = whcity.replace(/_/g, " "); 
 
   
   window.opener.document.user.username3.value=unx; 
   //window.opener.document.user.pass3.value=pass;  
    window.opener.document.user.name3.value=fnx; 
	window.opener.document.user.addrx13.value=addrx; 
	window.opener.document.user.contact3.value=contactx; 
	window.opener.document.user.idwh3.value=whcodex; 
	window.opener.document.user.desc3.value=whdescx; 
	window.opener.document.user.city3.value=whcityx;    

    // start opener for select name
	   var selectedDis =  window.opener.document.user.auth3.value=lev;  //
   // end opener for select nama
   selectedDis.selected = true;
  //  window.location = window.opener.location.reload(); 
  if (un==usr) {
  window.opener.document.user.pass3.disabled=false;  
  window.opener.document.user.cpass3.disabled=false;
  } else {
  window.opener.document.user.pass3.disabled=true;  
  window.opener.document.user.cpass3.disabled=true;
  }
   self.close();
   
}
</script>


<? } else if ($_GET['s']=="user") { ?>
<script language="javascript">
function Reseller(stockcode,desc,city,prov){
   sc=stockcode; 
   des=desc;
   cit=city;
   prop=prov;
   
   
   window.opener.document.user.idwh3.value=sc; 
   window.opener.document.user.desc3.value=des;  
    window.opener.document.user.city3.value=cit; 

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
$_SESSION['carius']=$search;
$_SESSION['size1']=$kwsize;
$sesicari1=strtoupper ($_SESSION['carius']);
$sesisize=strtoupper ($_SESSION['size1']);
}
if (isset($_POST['tamall'])) {
unset($_SESSION['cari1']);
unset($_SESSION['size1']);

}
$fungs=$_SESSION['scodex'];
$strSQL = "Select Level,UserName,Password,FullName,User_Address,Contact,useradmin.WHCode,whmaster.WHDescription,whmaster.WHCity from useradmin inner join whmaster on useradmin.WHCode=whmaster.WHCode
where $lev and FullName LIKE '%$_SESSION[carius]%' ORDER BY FullName
";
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
    <td width="74">Full Name</td>
    <td width="8">:</td>
    <td width="434"><input type="text" value="<?=$sesicari1?>" name="cari" style="text-transform:uppercase;" size="30" maxlength="30" > <input type="submit" name="tamcar" value="Search " /> <input type="submit" name="tamall" value="See All " /></td>
  </tr>
</table>
<table width="609" border="1" >
  <tr>
  <th width="59"> UserName </th>
    <th width="210">FullName</th>
    <th width="75"> User Address </th>
	<th width="75"> Contact </th>
	<th width="75"> WHCode </th>
  </tr>
<?
for($i=$Page_Start;$i<$Page_End;$i++)
{
$UserName=trim(mysql_result($objQuery,$i,"UserName")); 
$Password=trim(mysql_result($objQuery,$i,"Password"));
$FullName=trim(mysql_result($objQuery,$i,"FullName"));
$UserAddress=trim(mysql_result($objQuery,$i,"User_Address"));
$Contact=trim(mysql_result($objQuery,$i,"Contact"));
$WHDescription=trim(mysql_result($objQuery,$i,"WHDescription"));  
$WHCity=trim(mysql_result($objQuery,$i,"WHCity")); 
$Level=trim(mysql_result($objQuery,$i,"Level")); 
$WHCode=trim(mysql_result($objQuery,$i,"WHCode"));





$UserName1 = trim(str_replace(" ", "_", $UserName));
$Password1 = trim(str_replace(" ", "_", $Password));
$FullName1 = trim(str_replace(" ", "_", $FullName));
$UserAddress1 = trim(str_replace(" ", "_", $UserAddress));
$Contact1 = trim(str_replace(" ", "_", $Contact));
$WHDescription1 = trim(str_replace(" ", "_", $WHDescription));
$WHCity1 = trim(str_replace(" ", "_", $WHCity));
$WHCode1 = trim(str_replace(" ", "_", $WHCode));


?>
  <tr>
    <td><? echo"<A HREF=javascript:Reseller('$Level','$UserName1','$Password1','$FullName1','$UserAddress1','$Contact1','$WHCode1','$WHDescription1','$WHCity1','$usr') />$UserName"; ?></td>
	<td><?=$FullName?></td>
    <td><?=$UserAddress?></td>
	<td><?=$Contact?></td>
	<td><?=$WHCode?><?=$usr?></td>
  </tr>
<?
}
?>
</table>

<br>
Total <?= $Num_Rows;?> Record : <?=$Num_Pages;?> Page :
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