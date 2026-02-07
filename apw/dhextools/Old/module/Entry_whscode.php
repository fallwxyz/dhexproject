<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Code Whs</title>
<style type="text/css">
#buttonmenu{
float:left;
width:800px;
height:36px;
border:solid 1px #999999;
border-bottom-right-radius: 30px;
border-top-right-radius: 30px;
border-bottom-left-radius:10px;
border-top-left-radius:10px;
background: -o-linear-gradient(top, #CCCCCC, #F8F8F8);
  background: -ms-linear-gradient(top, #CCCCCC, #F8F8F8);
  background: -webkit-linear-gradient(top, #CCCCCC, #F8F8F8);
  background: -moz-linear-gradient(top, #CCCCCC, #F8F8F8);
  background: linear-gradient(to bottom, #CCCCCC, #F8F8F8);


}
#entry{
width:700px;
padding-top:20px;

}
#colmenu{
float:left;
width:32px;
height:32px;
border-right:solid 1px #666666;
padding-left:5px;
padding-right:5px;
padding-bottom:5px;
}




.imgClassE { 
  margin: 0;
  width:32px;
  height:32px;
  padding: 0;
  text-align: right;
  border: none;
  background:url(pic/Editpage.png) no-repeat left top;
  cursor: pointer; }
  
  .imgClassI { 
  margin: 0;
  width:32px;
  height:32px;
  padding: 0;
  text-align: right;
  border: none;
  background:url(pic/save.png) no-repeat left top;
  cursor: pointer; }
  .success {
		background:#e9ffd9 url(pic/success.png) no-repeat 10px 50%;
		border:1px solid #a6ca8a;
	}
	.alert-box {
	margin-top:10px;
	float:left;
	color:#555;
	border-radius:10px;
	font-family:Tahoma,Geneva,Arial,sans-serif;font-size:11px;
	padding:10px 36px;
}
.alert-box span {
	font-weight:bold;
	text-transform:uppercase;
}
</style>
 <script type="text/javascript">
function isNumberKey(evt) {
	var charCode = (evt.which) ? evt.which : evt.keyCode;
	// Added to allow decimal, period, or delete
	if (charCode == 13  ) 
		return false;
	
	return true;
} 
</script>
</head>

<body>
<?
if(isset($_POST['carisc'])){
$wwhcd=trim($_POST['initialcode1']);
$wwhcdx = trim(str_replace("_", " ", $wwhcd));
$ssx=mysql_fetch_array(mysql_query("Select province.Id,WHCode,WHAddress,WHCity,WHDescription,Province from whmaster 
LEFT OUTER JOIN province ON whmaster.Province_Id=province.Id WHERE WHCode='$wwhcdx' "));
$initialcode=trim($ssx['WHCode']);
$desc1=trim($ssx['WHDescription']);
$city1=trim($ssx['WHCity']);
$provinsi=trim($ssx['Id']);
$addrx1=trim($ssx['WHAddress']);

}

?>


<?
if(isset($_POST['msave1'])){
$provinsix=trim($_POST['provinsi']);
$provinsi = trim(str_replace("_", " ", $provinsix));
$initialcodex=trim(strtoupper($_POST['initialcode1']));
$initialcode = trim(str_replace("_", " ", $initialcodex));
$descx=trim(strtoupper($_POST['desc1']));
$desc = trim(str_replace("_", " ", $descx));
$cityx=trim(strtoupper($_POST['city1']));
$city = trim(str_replace("_", " ", $cityx));
$addrx=trim(strtoupper($_POST['addrx1']));
$addr = trim(str_replace("_", " ", $addrx));
//cek data 
$ceksql=mysql_query("Select * from whmaster where WHCode='$initialcode' group by WHCode");
$queryrow=mysql_num_rows($ceksql);
$tottable=trim($queryrow);
//end cek data
if($tottable<=0){
//echo"$desc || $city || $initialcode || $provinsi ";
if (strlen($desc)>0 && strlen($city)>0 && strlen($initialcode)>0 && strlen($provinsi)>0 ) {
$insert=mysql_query("INSERT INTO whmaster (WHCode,WHAddress,WHCity,WHDescription,Province_Id) VALUES ('$initialcode','$addr','$city','$desc','$provinsi')");
if($insert) {
$notific="<div class='alert-box success'><span>success: </span>Warehouse $initialcode berhasil ditambahkan</div>";
} // end if insert
} // end if cek nilai
else {
?>
<script type="text/javascript">
alert("Pastikan inputan anda benar dan tidak Kosong !");
    //  self.close();
     // window.location = window.opener.location.reload();
	  </script>
	  <?
} // end else cek nilai
}// end if $totable
else {
if (strlen($desc)>0 && strlen($city)>0 && strlen($initialcode)>0 && strlen($provinsi)>0 ) {
$update=mysql_query("UPDATE whmaster SET WHCode='$initialcode',WHAddress='$addr',WHCity='$city',WHDescription='$desc',Province_Id='$provinsi' WHERE WHCode='$initialcode'");
if($update) {
$notific="<div class='alert-box success'><span>success: </span>Warehouse $initialcode berhasil di update</div>";
$initialcode="";
$desc1="";
$city1="";
$provinsi="";
$addrx1="";
} // end if insert
} // end cek nilai
else {
?>
<script type="text/javascript">
alert("Pastikan inputan anda benar dan tidak Kosong !");
    //  self.close();
     // window.location = window.opener.location.reload();
	  </script>
	  <?
} // end else cek nilai
}
}
?>


<form method="post" name="whscode">
<div id="buttonmenu">
<div id="colmenu">
<input type="submit" name="msave1" class="imgClassI" value="" title="save">
</div>
<!--
<div id="colmenu">
<input type="submit" name="medit1" class="imgClassE" value="" title="edit">
</div>
-->
</div>
<div id="entry">
<?=$notific?>
<table width="625" height="226" border="0">
  <tr>
    <td width="226">Warehouse Code </td>
    <td width="10">:</td>
    <td width="382"><input type="text" name="initialcode1" value="<?=$initialcode?>" size="25" maxlength="3"> <a href="javascript:void(0)" onClick="window.open('popup_whcode.php?s=whc','mypopup','location=0,toolbar=0,width=600,height=650, scrollbars=yes')"><img src="pic/Find.png" title="Find"></a></td>
  </tr>
  <tr>
    <td width="226">Warehouse Name </td>
    <td width="10">:</td>
    <td width="382"><input type="text" value="<?=$desc1?>" name="desc1" size="25" maxlength="50"></td>
  </tr>
  <tr>
    <td>City</td>
    <td>:</td>
    <td><input type="text" value="<?=$city1?>" name="city1" size="25" maxlength="50"></td>
  </tr>
  <tr>
    <td>Province</td>
    <td>:</td>
    <td><select name="provinsi" id="provinsi1">
	<option value="">- Province -</option>
	
	<!-- looping data provinsi -->
	<?php 
	$sel_prov="select * from province order by province";
	$q=mysql_query($sel_prov);
	while($data_prov=mysql_fetch_array($q)){
	
	?>
	<option <? if($provinsi==$data_prov['id']) { echo"selected='selected'"; } ?> value="<?php echo $data_prov["id"] ?>"><?php echo $data_prov["Province"] ?></option>
	
	<?php
	}
	?>
</select></td>
  </tr>
  
  <tr>
    <td height="67" valign="top">Address</td>
    <td valign="top">:</td>
    <td valign="top"><textarea name="addrx1"  rows="3" cols="50"><?=$addrx1?></textarea></td> <!-- onKeyDown="if(event.keyCode == 13) { event.returnValue = false; return false; }" -->
  </tr>
</table>
</div>
</form>
</body>
</html>
