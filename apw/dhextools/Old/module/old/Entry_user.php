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
</style>

<script type="text/javascript">
function isNumberKey(evt) {
	var charCode = (evt.which) ? evt.which : evt.keyCode;
	// Added to allow decimal, period, or delete
	
	if ((charCode > 31 && charCode < 48) ) 
		return false;
	if ((charCode > 57 && charCode < 65) ) 
		return false;
	if ((charCode > 90 && charCode < 97) ) 
		return false;
	if ((charCode > 122 && charCode < 128) ) 
		return false;
	//onKeyPress="return isNumberKey(event)"
	return true;
} 
</script>
</head>

<body>

<?
$pas="text";
$_SESSION['stsx']="";
if(isset($_POST['medit5'])){
$pas="password";
$pasreadonly="readonly='yes'";
$_SESSION['stsx']="EDIT";
$_SESSION['disx']="";
?> <script type="text/javascript">location = "#tabs-3";</script> <?
} else {
$_SESSION['disx']="disabled='disabled'";
}
?>

<? if($_SESSION['Level']<>1) { 
$whcode=trim($_SESSION['loginwhcode']);
$sqq=mysql_fetch_array(mysql_query("SELECT * FROM whmaster WHERE WHCode='$whcode'"));
$codewh=$sqq['WHCode'];
$whname=$sqq['WHDescription'];
$whcity=$sqq['WHCity'];
}else {
$whcode="";
} ?>


<?



if(isset($_POST['msave3'])){


$auth3x=trim(strtoupper($_POST['auth3'])); 
$auth3 = trim(str_replace("_", " ", $auth3x));
$username3x=trim(strtoupper($_POST['username3'])); 
$username3 = trim(str_replace("_", " ", $username3x));
$pass3x=trim(strtoupper($_POST['pass3'])); 
$pass3 = trim(str_replace("_", " ", $pass3x));
$name3x=trim(strtoupper($_POST['name3'])); 
$name3 = trim(str_replace("_", " ", $name3x));
$addrx13x=trim(strtoupper($_POST['addrx13'])); 
$addrx13 = trim(str_replace("_", " ", $addrx13x));
$contact3x=trim(strtoupper($_POST['contact3'])); 
$contact3 = trim(str_replace("_", " ", $contact3x));
$idwh3x=trim(strtoupper($_POST['idwh3'])); 
$idwh3 = trim(str_replace("_", " ", $idwh3x));

//cek data 
$ceksql=mysql_query("Select * from useradmin where UserName='$username3' and WHCode='$idwh3' group by UserName");
$queryrow=mysql_num_rows($ceksql);
$tottable2=trim($queryrow);
//end cek data

echo " $a  $b  $c  $d";
if($tottable2<=0){
if ( strlen($auth3)>0 && strlen($username3)>0 && strlen($idwh3)>0) {

$insert2=mysql_query("INSERT INTO useradmin (Level,UserName,Password,FullName,User_Address,Contact,WHCode) VALUES ('$auth3','$username3','$pass3','$name3','$addrx13','$contact3','$idwh3')");
if($insert2) {
?>
<script type="text/javascript">
window.location = "index.php?page=maintenance&#tabs-3";
alert("User <?=$username3?> berhasil ditambahkan ");
    //  self.close();
    window.location = "index.php?page=maintenance&#tabs-3";
	  </script>
	  <?
} // end if insert
} // end if cek nilai
else {
?>
<script type="text/javascript">

alert("Pastikan inputan anda benar, Admin Code, Auth, UserName & DescMD tidak  Boleh Kosong x!");
    //  self.close();
     window.location = "index.php?page=maintenance&tab=3&#tabs-3";
	  </script>
	  <?
} // end else cek nilai
}// end if $totable
else {

}
}
?>

<? if($_SESSION['Level']<>1) { 
$nilai=mysql_fetch_array(mysql_query("SELECT * FROM useradmin WHERE UserName='$_SESSION[username]'"));

}
?> 
<? echo" LEVELLL $_SESSION[Level]"; ?>
<form method="post" name="user">
<div id="buttonmenu">
<div id="colmenu">
<input type="submit" name="msave3" class="imgClassI" value="" title="save">
</div>
<? if($_SESSION['Level']==1) { ?>
<div id="colmenu">
<input type="submit" name="medit5" class="imgClassE" value="" title="edit">
</div>
<? } ?>
</div>
<div id="entry">
<table width="625" height="328" border="0">
  <tr>
    <td width="226">Authorization</td>
    <td width="10">:</td>
    <td width="382"><select name="auth3">
	<option value="" selected="selected">- Authorization -</option>
	<? if($_SESSION['Level']==1) { ?> <option value="1">Super Admin</option> <? } ?>
	<option value="2">User Admin</option>
	<option value="3">User Entry</option>
	</select> <? if(isset($_POST['medit5'])) { ?>&nbsp;&nbsp;  <a href="javascript:void(0)" onClick="window.open('popup_user.php?s=user','mypopup','location=0,toolbar=0,width=600,height=650, scrollbars=yes')"><img src="pic/Find.png" title="Find"></a>  <? } ?>	</td>
  </tr>
  <tr>
    <td width="226">User Name</td>
    <td width="10">:</td>
    <td width="382"><input type="text" name="username3" onKeyPress="return isNumberKey(event)" size="25" maxlength="50"></td>
  </tr>
  <tr>
    <td>Password</td>
    <td>:</td>	
    <td><? if($_SESSION['Level']==1) { ?> <input type="<?=$pas?>" name="pass3" <?=$pasreadonly?> size="25" maxlength="50"> <? } else { ?>
	<a href="">Change Password</a>
	<? } ?></td>
  </tr>
   <tr>
    <td>Full Name</td>
    <td>:</td>
    <td><input type="text" name="name3" size="25" maxlength="50"></td>
  </tr>
  <tr>
    <td valign="top">User Address</td>
    <td valign="top">:</td>
    <td><textarea name="addrx13" rows="4" cols="30"></textarea></td>
  </tr>
  <tr>
    <td>Contact</td>
    <td>:</td>
    <td><input type="text" name="contact3" size="25" maxlength="50"></td>
  </tr>
  <tr>
    <td>MD Name </td>
    <td>:</td> 
    <td><input type="text" readonly="yes" name="desc3" size="25" value="<?=$whname?>"  maxlength="50"> <input type="hidden" name="idwh3" value="<?=$codewh?>" size="20"> <? if($_SESSION['Level']==1) { ?> <a href="javascript:void(0)" onClick="window.open('popup_whcode.php?s=user','mypopup','location=0,toolbar=0,width=600,height=650, scrollbars=yes')"><img src="pic/Find.png" title="find"></a> <? } ?></td>
  </tr>
  <tr>
    <td>MD City </td>
    <td>:</td>
    <td><input type="text" readonly="yes" value="<?=$whcity?>" name="city3" size="25" maxlength="50"></td>
  </tr>
</table>
</div>
</form>
</body>
</html>
