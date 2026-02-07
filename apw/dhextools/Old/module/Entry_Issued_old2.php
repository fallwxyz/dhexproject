<? session_start(); ?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Code Whs</title>
<style type="text/css">
.simple-style{
font-size:10px;
border:1px solid #CFCFCF;
}
.simple-style {border-top:1px solid #CFCFCF; border-left:1px solid #CFCFCF; border-right:0; border-bottom:0;}
.simple-style td, .simple-style th {border-right:1px solid #CFCFCF; border-bottom:1px solid #CFCFCF; text-align:center; padding:5px 0;}
.simple-style th {background-color:#dedede; font-size:120%;text-shadow: 0 1px 0 #fff;}
.simple-style tr:nth-child(even) {background: #fff;}
.simple-style tr:nth-child(odd) {background: #F6F6F6;}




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
	if (charCode == 190 ) 
		return true;
	
	if (charCode > 31 && (charCode < 48 || charCode > 57)) 
		return false;
	//onKeyPress="return isNumberKey(event)"
	return true;
} 
</script>
</head>

<body>
<?
include"connection/connect.php";
include"jam.php";
date_default_timezone_set("Asia/Jakarta");
 $tanggal = date(d, time());
 $bulan   = date(m, time());
 $tahun   = date(Y, time());
 $inpTime=$tahun.'-'.$bulan.'-'.$tanggal;
 $thnreg=substr($tahun,-2);
 // $whcode=trim($_SESSION['loginwhcode']); // harusnya ambil session
?>
<?
if(isset($_GET['ixc'])){
$sqlrefresh=mysql_query("Select StkTrnNum from stktransactions where WHCode='$_SESSION[loginwhcode]' and MONTH(ActDate)='$bulan' and TrnType='$kodeentry' and YEAR(ActDate)='$tahun' group by StkTrnNum");
$trnnum=mysql_fetch_array('$sqlrefresh');
$_SESSION['NoTransaksi_I']=trim($trnnum['StkTrnNum']);
}


// start post save
if(isset($_POST['Isave'])){
$Itrnno=trim($_POST['Itrnno']);
$update1=mysql_query("UPDATE stktransactions SET TrnType='I' WHERE StkTrnNum='$Itrnno' and TrnType='L'");
$update2=mysql_query("UPDATE stktrndetails SET TrnType='I' WHERE StkTrnNum='$Itrnno' and TrnType='L'");

if($update2){
$sqlline=mysql_query("Select StkTrnNum,StockCode,WHCode,Shade,Bin,AltTrnUom ,SUM(TrnQty) AS Pcs from stktrndetails where TrnType='I' and StkTrnNum='$Itrnno'
GROUP BY StkTrnNum,StockCode,WHCode,AltTrnUom,Shade,Bin");
while($insstkbalance=mysql_fetch_array($sqlline)){
$stockcode=trim($insstkbalance['StockCode']);
$whcode=trim($insstkbalance['WHCode']);
$shade=trim($insstkbalance['Shade']);
$bin=trim($insstkbalance['Bin']);
$uniquecode=$whcode.'-'.$stockcode.$shade.$bin.$tahun.$bulan;
$calbalance=mysql_query("SELECT `StockCode`,`WHCode`,`StkPeriodMonth`,`StkPeriodYear`,`StkAltUomOut` FROM `stkbalance` WHERE StkPeriodMonth='$bulan' and StkPeriodYear='$tahun' and WHCode='$whcode' and StockCode='$stockcode' and Shade='$shade' and Bin='$bin'");
$cekrows=mysql_num_rows($calbalance);
$nilaibal=mysql_fetch_array($calbalance);
//proses balance
if($cekrows>0) {
$nilai_upd_bal=$nilaibal['StkAltUomOut'] + $insstkbalance['Pcs'];
$updatebalance=mysql_query("UPDATE stkbalance SET StkAltUomOut='$nilai_upd_bal' WHERE StockCode='$stockcode' and WHCode='$whcode' and
StkPeriodMonth='$bulan' and StkPeriodYear='$tahun' and Shade='$shade' and Bin='$bin' ");
} else {

$begin=mysql_fetch_array(mysql_query("SELECT 
StockCode,
WHCode ,
R_Pcs+ A_Pcs-I_Pcs AS Beginn
FROM (

SELECT 
StockCode,
WHCode ,
SUM(R_Pcs) AS R_Pcs,
SUM(I_Pcs) AS I_Pcs,
SUM(A_Pcs) AS A_Pcs
FROM (
Select 
StockCode,
WHCode ,
CASE WHEN TrnType='R' THEN SUM(TrnQty) ELSE 0 END AS R_Pcs ,
CASE WHEN TrnType='I' THEN SUM(TrnQty) ELSE 0 END AS I_Pcs ,
CASE WHEN TrnType='A' THEN SUM(TrnQty) ELSE 0 END AS A_Pcs 
from stktrndetails where TrnType in ('R','I','A') and WHCode='$whcode' and StkTrnNum<>'$Itrnno' 
and StockCode='$stockcode' and Shade='$shade' and Bin='$bin'
GROUP BY StockCode,WHCode,TrnType
) AS f
GROUP BY StockCode,WHCode
) AS g"));
$nilbegin=$begin['Beginn'];
$updatebalance=mysql_query("INSERT INTO stkbalance (StockCode,WHCode,Shade,Bin,StkPeriodMonth,StkPeriodYear,StkAltUomBegin,StkAltUomIn,StkAltUomOut,StkAltUomAdj,StkAltUom,uniquecode) VALUES ('$stockcode','$whcode','$shade','$bin','$bulan','$tahun','$nilbegin','0','$insstkbalance[Pcs]','0','$insstkbalance[AltTrnUom]','$uniquecode')"); 
}
// end proses balance
// proses stocking
if($updatebalance) {
$stockinv=mysql_query("SELECT `StockCode`,`WHCode`,`QtyOnHand`,`Uom`,`LastTrnDate`,`LastTrnTime`,`LastTrnType` FROM `inventory` WHERE StockCode='$stockcode' and WHCode='$whcode' and Shade='$shade' and Bin='$bin' ");
$cekinv=mysql_num_rows($stockinv);
$nilaistockakhir=mysql_fetch_array($stockinv);
$nilaistock=$nilaistockakhir['QtyOnHand'] - $insstkbalance['Pcs'];
$stkuniq=$whcode.'-'.$stockcode;
if($cekinv>0) {
$updateinv=mysql_query("UPDATE inventory SET QtyOnHand='$nilaistock',LastTrnDate='$inpTime',LastTrnTime='$tampil2',LastTrnType='R' WHERE StockCode='$stockcode' and WHCode='$whcode' and Shade='$shade' and Bin='$bin' ");
} else {
?>
<script type="text/javascript">
alert("StockCode <?=$stockcode?> Tidak Tersedia, Data Gagal di Simpan");
    //  self.close();
	  </script>
	  <?
$delete=mysql_query("DELETE FROM stktransactions WHERE StkTrnNum='$Itrnno' and TrnType='I'");
$delete=mysql_query("DELETE FROM stktrndetails WHERE TrnType='I' and StkTrnNum='$Itrnno'");	  
}
}// end proses stocking



} // end while


}

if($update1) {
$_SESSION['transnumber']=$Itrnno;
?>
<script>
window.open('printsj.php?ndur=<?=$Itrnno?>','mypopup','location=0,toolbar=0,width=650,height=650, scrollbars=yes')
</script> 
	  <?
	  unset($_SESSION['NoTransaksi_I']);
	  unset($_SESSION['Ireference']);
	  unset($_SESSION['Inotation']);
	  unset($_SESSION['Idate']);
	  unset($_SESSION['Idisabled']);
	  unset($_SESSION['Icustcode']);
	  unset($_SESSION['Icustname']);
	   unset($_SESSION['Icustaddr']);
	   unset($_SESSION['Icustaddr2']);
	   unset($_SESSION['Icity']);
	   unset($_SESSION['Icontact']);
	   unset($_SESSION['Iplat']);
	    unset($_SESSION['Itelp']);
		unset($_SESSION['custwhcodex']);
	  
} // end if insert


} // end post save


$quxx=mysql_query("SELECT StkTrnNum FROM stktransactions where TrnType='L' and Operator='$_SESSION[username]'");
$jmlpending=mysql_num_rows($quxx);
$querypending=mysql_fetch_array($quxx);
$trnpending=$querypending['StkTrnNum'];
if(isset($_POST['Ilist'])){
$custwhcodex=trim($_POST['custwhcodes']);
$custwhcode = trim(str_replace("_", " ", $custwhcodex));
$shadex=strtoupper(trim($_POST['Ilot']));
$shade = trim(str_replace("_", " ", $shadex));
$binx=strtoupper(trim($_POST['Ibin']));
$bin = trim(str_replace("_", " ", $binx));
$Iscodex=trim($_POST['Iscode']);
$Iscode = trim(str_replace("_", " ", $Iscodex));
$Itrnboxtest=trim($_POST['Itrnbox']);
$Itrnpcstest=trim($_POST['Itrnpcs']);
$Iuomfact=trim($_POST['uomfact']);
if(strlen($Itrnboxtest)==0) {
$Itrnbox=0;
} else {
$Itrnbox=$Itrnboxtest;
$Itrnbox2=$Itrnboxtest*$Iuomfact;
}

if(strlen($Itrnpcstest)==0) {
$Itrnpcs=0;
} else {
$Itrnpcs=$Itrnpcstest;
}
$trnqty=$Itrnbox2+$Itrnpcs;
$_SESSION['issued']="issued";
$kodeentry="I";
$sqlnoreg=mysql_query("Select StkTrnNum from stktransactions where WHCode='$custwhcode' and MONTH(ActDate)='$bulan' and TrnType='$kodeentry' and YEAR(ActDate)='$tahun' group by StkTrnNum");
$jhx=mysql_num_rows($sqlnoreg);
$len=strlen($jhx+1);
$total1=$jhx+1;
if($len==1){
$nil="00";
}
else if ($len==2){
$nil="0";
}
elseif ($len==3){
$nil="";
}
else{
$nil="000";
}
if($jmlpending<=0) {
$StkTrnNum=$custwhcode.'/'.$kodeentry.'/'.$thnreg.'/'.$bulan.'/'.$nil.$total1;
} else {
$StkTrnNum=$trnpending;
}
$_SESSION['NoTransaksi_I']=$StkTrnNum;
$Itrnno=trim($_POST['Itrnno']);
$sqlline=mysql_query("Select StkTrnNum from stktrndetails where TrnType='L' and StkTrnNum='$Itrnno'");
$queline=mysql_num_rows($sqlline);
$line=$queline+1;
$ITrnDate=trim($_POST['Idate']);
$_SESSION['Idate']=$ITrnDate;
$dTime=$_SESSION['Idate'];
$Iwhcodex=trim($_POST['Iwhcode']);
$Iwhcode = trim(str_replace("_", " ", $Iwhcodex));
$Icustaddrx=trim($_POST['Icustaddr']);
$Icustaddr = trim(str_replace("_", " ", $Icustaddrx));
$Icustaddr2x=trim($_POST['Icustaddr2']);
$Icustaddr2 = trim(str_replace("_", " ", $Icustaddr2x));
$_SESSION['Icustaddr']=$Icustaddr;
$_SESSION['Icustaddr2']=$Icustaddr2;
$Icityx=trim($_POST['Icity']);
$Icity = trim(str_replace("_", " ", $Icityx));
$_SESSION['Icity']=$Icity;
$_SESSION['custwhcodex']=$custwhcode;
$Icontact=trim($_POST['Icontact']);
$_SESSION['Icontact']=$Icontact;
$Iplat=trim($_POST['Iplat']);
$_SESSION['Iplat']=$Iplat;
$Itelpx=trim($_POST['Itelp']);
$Itelp = trim(str_replace("_", " ", $Itelpx));
$_SESSION['Itelp']=$Itelp;
$uomboxn=trim($_POST['uombox']);
$uombox =trim(str_replace("_", " ", $uomboxn));
$uompcsx=trim($_POST['uompcs']);
$uompcs =trim(str_replace("_", " ", $uompcsx));
$Auomfact=trim($_POST['uomfact']);
$inputqty=$Itrnbox+$Itrnpcs;
$Icustcodex=trim(strtoupper($_POST['Icustcode']));
$Icustnamex=trim(strtoupper($_POST['Icustname']));
$Icustcode = trim(str_replace("_", " ", $Icustcodex));
$Icustname = trim(str_replace("_", " ", $Icustnamex));
$_SESSION['Icustcode']=$Icustcode;
$_SESSION['Icustname']=$Icustname;
$Ireference=trim(strtoupper($_POST['Ireference']));
$_SESSION['Ireference']=$Ireference;
$Inotation=trim(strtoupper($_POST['Inotation']));
$_SESSION['Inotation']=$Inotation;
$Imemo=trim(strtoupper($_POST['Imemo']));
$_SESSION['Imemo']=$Imemo;
if (strlen($Iwhcode)>0  && $inputqty<>0 && strlen($Iscode)>0 && strlen($custwhcode)>0) {
//cek stock
$cekawal=mysql_query("SELECT `StockCode`,`WHCode`,Shade,Bin,SUM(`QtyOnHand`) AS OnHand FROM `inventory` WHERE StockCode='$Iscode' and WHCode='$custwhcode' and Shade='$shade' and Bin='$bin' GROUP BY `StockCode`,`WHCode`,Shade,Bin ");
$hasilcek=mysql_fetch_array($cekawal);
$onhand=$hasilcek['OnHand'];
// end cek stock
//cek transaksi
$hastrans=mysql_query("SELECT SUM(TrnQty) AS Trn FROM stktrndetails
where StkTrnNum='$StkTrnNum' and StockCode='$Iscode' and WHCode='$custwhcode' and TrnType='L' and Shade='$shade' and Bin='$bin'");
$niltrans=mysql_fetch_array($hastrans);
$niltrn=$niltrans['Trn']+$trnqty;
//end cek transaksi
if($onhand>=$niltrn) {

$cekins1=mysql_query("Select StkTrnNum from stktransactions where StkTrnNum='$StkTrnNum'");
$cekins2=mysql_num_rows($cekins1);
if($cekins2==0) {
$insert1=mysql_query("INSERT INTO stktransactions (StkTrnNum,TrnDate,ActTime,WHCode,Trntype,CustCode,CustName,Reference,Narration,Operator,Printed,ActDate,Address1,Address2,City,ContactName,Telephone,NoPolisi,Memo) VALUES ('$StkTrnNum','$ITrnDate','$tampil2','$custwhcode','L','$Icustcode','$Icustname','$Ireference','$Inotation','$_SESSION[username]','1','$inpTime','$Icustaddr','$Icustaddr2','$Icity','$Icontact','$Itelp','$Iplat','$Imemo')");

}
$insert2=mysql_query("INSERT INTO stktrndetails (StkTrnNum,TrnDate,ActTime,WHCode,Trntype,StockCode,Shade,Bin,TrnQty,TrnUom,UomQty,Uom,AltTrnQty,AltTrnUom,UomFactor,Line,ActDate) VALUES ('$_SESSION[NoTransaksi_I]','$ITrnDate','$tampil2','$custwhcode','L','$Iscode','$shade','$bin','$trnqty','$uompcs','$Itrnbox','$uombox','$Itrnpcs','$uompcs','$Auomfact','$line','$inpTime')");

//$insert=mysql_query("INSERT INTO stktrndetails (StkTrnNum,TrnDate,TrnTime,WHCode,Trntype,StockCode,TrnQty,TrnUom,AltTrnQty,AltTrnUom) //VALUES ('$StkTrnNum','$ITrnDate','$tampil2','$Iwhcode','$RtrnType','$Icustcode','$Ireference','$Inotation','1','$inpTime')");
} else {
?>
<script type="text/javascript">
alert("Stock Tidak Mencukupi");
    //  self.close();
     // window.location = window.opener.location.reload();
	  </script>
	  <?
} // end cek stock
} // end if cek nilai 
else {
?>
<script type="text/javascript">
alert("isilah data dengan lengkap");
    //  self.close();
     // window.location = window.opener.location.reload();
	  </script>
	  <?
}
}
//membaca no trn pada saat sesi habis
// end membaca

// cek sebelum posting

$infomd=mysql_fetch_array(mysql_query("select WHDescription from whmaster where WHCode='$_SESSION[loginwhcode]'"));
$dTime=$_SESSION['Idate'];
$reference=$_SESSION['Ireference'];
$notation=$_SESSION['Inotation'];
$cuscode=$_SESSION['Icustcode'];
$cuswhcodes=$_SESSION['custwhcodex'];
$custname=$_SESSION['Icustname'];
$addr=$_SESSION['Icustaddr'];
$addr2=$_SESSION['Icustaddr2'];
$city=$_SESSION['Icity'];
$cont=$_SESSION['Icontact'];
$plat=$_SESSION['Iplat'];
$telp=$_SESSION['Itelp'];
$memo=$_SESSION['Imemo'];
if(isset($_SESSION['NoTransaksi_I'])){
$codetrn=$_SESSION['NoTransaksi_I'];
}
$cekdata1=mysql_query("Select StkTrnNum from stktrndetails where TrnType='L' and StkTrnNum='$codetrn'");
$cekdata2=mysql_num_rows($cekdata1);
$dTime=$inpTime;
//disabled field
if($cekdata2>0){
$_SESSION['Idisabled']="Readonly='yes'";
$dTime=$_SESSION['Idate'];
} else {
$_SESSION['Idisabled']="";
}
//end disabled field
//disabled save
$pjgnotrans=strlen($codetrn);
if($cekdata2==0) {
if($pjgnotrans<=0){
$_SESSION['btndisabled_I']="disabled='disabled'";
}
} else {
$_SESSION['btndisabled_I']="";
}
if(!isset($_SESSION['NoTransaksi_I'])){
$_SESSION['btndisabled_I']="disabled='disabled'";
}
//end disabled save


// end cek sebelum posting



?>



<form method="post" name="issued">
<div id="buttonmenu">
<div id="colmenu">
<input type="submit" <?=$_SESSION['btndisabled_I']?> name="Isave"  class="imgClassI" value="" title="save">
</div>
<!-- <div id="colmenu"> 
<input type="submit" name="Iedit" class="imgClassE" value="" title="edit">
</div> -->
</div> 
<div id="entry">
<table width="742" height="556" border="0">
<tr>
    <td height="24">Warehouse</td>
    <td>:</td>
    <td><input type="text" readonly="yes" name="Iwhcode" size="25" maxlength="50" value="<?=$_SESSION['loginwhcode']?>" >
    <?=$infomd['WHDescription']?> <input type="hidden" name="Imdsesc" readonly="yes" size="25" maxlength="50" value="<?=$infomd['WHDescription']?>"> <input type="hidden" value="R" name="RtrnType" size="5" maxlength="50"></td>
  </tr>
    <? if($cekdata2>0) { ?>
  <tr>
    <td width="202" height="26">Trn Number </td>
    <td width="8">:</td>
    <td width="518"><input type="text" readonly="yes" name="Itrnno" size="25" maxlength="50" value="<?=$codetrn?>"> <? if(strlen($codetrn)<>15) { ?> <a href="index.php?page=inventory&x=receipt$ixc=refresh"><img src="pic/refresh.gif" title="refresh"></a> <? } ?> </td>
  </tr>
  <? } ?>
   <tr>
    <td width="202" height="24">Trn Date	 </td>
    <td width="8">:</td>
    <td width="518"><input type="text" readonly="yes" <? if($cekdata2<=0){ echo"id='popup_container'"; } else { echo""; } ?>  value="<?=$dTime?>" style="text-transform:uppercase;" placeholder="yyyy-mm-dd" name="Idate" size="25" /></td>
  </tr>
      <td height="26">Customer</td>
        <td>:</td> 
    <td> <input type="text" name="custwhcodes" readonly="yes" size="4" value="<?=$cuswhcodes?>" maxlength="50">  <input type="text" name="Icustcode" readonly="yes" size="10" value="<?=$cuscode?>" maxlength="50">  
	<? if($cekdata2<=0) { ?>
	<a href="javascript:void(0)" onClick="window.open('popup_customer.php?s=cust_i','mypopup','location=0,toolbar=0,width=700,height=650, scrollbars=yes')"><img src="pic/Find.png" title="Find"></a>
	<? } else { ?>
	<a href="javascript:void(0)" onClick="alert('Access Denied')"><img src="pic/Find.png" title="Find"></a>
	<? } ?>&nbsp;&nbsp;&nbsp;
	<input type="text" style="border:0; background: transparent;" name="Icustname" readonly="yes" value="<?=$custname?>" size="40" maxlength="50"></td>
  </tr>
  <tr>
    <td height="85" valign="top">Cust Address </td>
    <td valign="top">:</td>
    <td><textarea name="Icustaddr" <?=$_SESSION['Idisabled']?> cols="50" rows="5"><?=$addr?></textarea></td>
  </tr>
  <tr>
    <td height="24">City </td>
    <td>:</td>
    <td> <input type="text" name="Icity" <?=$_SESSION['Idisabled']?>  value="<?=$city?>" size="40" maxlength="50"></td>
  </tr>
  <tr>
    <td height="24">Contact Name </td>
    <td>:</td>
    <td> <input type="text" <?=$_SESSION['Idisabled']?> name="Icontact"  value="<?=$cont?>" size="40" maxlength="50"></td>
  </tr>
  <tr>
    <td height="24">Telp </td>
    <td>:</td>
    <td> <input type="text" <?=$_SESSION['Idisabled']?> name="Itelp"  value="<?=$telp?>" size="40" maxlength="50"></td>
  </tr>
  <tr>
    <td height="24">Car Number</td>
    <td>:</td>
    <td> <input type="text" name="Iplat" value="<?=$plat?>" size="25" maxlength="50"></td>
  </tr>
  <tr>
    <td height="24">Reference Number </td>
    <td>:</td>
    <td> <input type="text" <?=$_SESSION['Idisabled']?> name="Ireference" value="<?=$reference?>" size="25" maxlength="50"></td>
  </tr>
  <tr>
    <td height="24">Memo </td>
    <td>:</td>
    <td> <input type="text" <?=$_SESSION['Idisabled']?> name="Imemo" value="<?=$memo?>" size="40" maxlength="200"></td>
  </tr>
  <tr>
    <td height="99" valign="top">Notation</td>
    <td valign="top">:</td>
    <td valign="top"><textarea <?=$_SESSION['Idisabled']?> cols="50" name="Inotation"><?=$notation?></textarea></td>
  </tr>
  <tr>
    <td height="26">StockCode </td>
    <td>:</td>
    <td><input type="text" name="Iscode" size="25" maxlength="50" readonly="" >  <input type="hidden" name="uomfact" size="25" maxlength="50" readonly="" ><a href="javascript:void(0)" onClick="window.open('popup_stockcode.php?s=i','mypopup','location=0,toolbar=0,width=700,height=650, scrollbars=yes')"><img src="pic/Find.png" title="Find"></a>
	&nbsp;&nbsp;&nbsp;<input type="text" style="border:0; background: transparent;" name="Idesc" size="35" maxlength="50" readonly="yes" value="">	</td>
  </tr>
   <tr>
    <td height="24">TrnQty </td>
    <td>:</td>
    <td><input type="text" onKeyPress="return isNumberKey(event)" name="Itrnbox" size="25" maxlength="50" value="" placeholder="0"> <input type="text" style="border:0; background: transparent;" name="uombox" size="5" maxlength="50" readonly="" > <?php if($_SESSION['loginwhcode']<>"PSD") { $hidd="hidden";  ?>  <?php }else { $hidd="text"; $pembatas="||"; $Lot="Shade :"; $Bin="Bin :"; } ?> <?=$pembatas?> <?=$Lot?> <input type="<?=$hidd?>" name="Ilot" size="6" maxlength="50" readonly="" value=""> <?=$Bin?> <input type="<?=$hidd?>" name="Ibin" size="5" maxlength="50" readonly="" value=""></td>
  </tr>
  <tr>
    <td height="24">AltQty </td>
    <td>:</td>
    <td><input type="text" onKeyPress="return isNumberKey(event)" name="Itrnpcs" size="25" maxlength="50" value="" placeholder="0"> <input type="text" style="border:0; background: transparent;" name="uompcs" size="5" maxlength="50" readonly="" > </td>
  </tr>
  <tr>
    <td height="46">&nbsp;</td>
    <td>&nbsp;</td>
    <td><input type="submit" name="Ilist" value="List" size="25"> </td>
  </tr>
</table>

<table width="758" border="0" class="simple-style">
  <tr>
    <th width="17%" scope="col">StockCode</th>
    <th width="29%" scope="col">Description</th>
	<th width="8%" scope="col">Shade</th>
	 <th width="8%" scope="col">Bin</th>
	 <th width="10%" scope="col">Size</th>
	 <th width="3%" scope="col">KW</th>
    <th width="9%" scope="col">Box</th>
	<th width="11%" scope="col">Pcs</th>
	<th width="5%" scope="col">Action</th>
  </tr>
  <?
$selectdata=mysql_query("SELECT id,StkTrnNum,Line,stktrndetails.StockCode,Shade,Bin,stockmaster.StkDescription,StkSize,StkKw,UomQty,AltTrnQty,stktrndetails.UomFactor from stktrndetails 
INNER JOIN stockmaster on stktrndetails.StockCode=stockmaster.StockCode
where StkTrnNum='$codetrn' and stktrndetails.TrnType='L'");

$totdata=mysql_query("SELECT SUM(UomQty) AS Box,SUM(AltTrnQty) AS Pcs FROM stktrndetails
where StkTrnNum='$codetrn' and stktrndetails.TrnType='L'");
$nildata=mysql_fetch_array($totdata);
while($tampildata=mysql_fetch_array($selectdata)) {
?>
  <tr>
    <td><?=$tampildata['StockCode']?></td>
    <td><?=$tampildata['StkDescription']?></td>
	<td><?=$tampildata['Shade']?></td>
	<td><?=$tampildata['Bin']?></td>
    <td><?=$tampildata['StkSize']?></td>
	<td><?=$tampildata['StkKw']?></td>
	<td><?=$tampildata['UomQty']*1?></td>
	<td><?=$tampildata['AltTrnQty']*1?></td>
	<td><a href="cancel.php?cc=i&trn=<?=$codetrn?>&sc=<?=$tampildata['StockCode']?>&lin=<?=$tampildata['Line']?>&id=<?=$tampildata['id']?>">Cancel</a></td>
  </tr>
  <? } ?>
  <tr>
    <td colspan="6" align="left"><strong>Total</strong></td>
    <td><strong><?=$nildata['Box']*1?></strong></td>
	<td><strong><?=$nildata['Pcs']*1?></strong></td>
	<td>&nbsp;</td>
  </tr>
</table>


</div>
</form>
</body>
</html>

