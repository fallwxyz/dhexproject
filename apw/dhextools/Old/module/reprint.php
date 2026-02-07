<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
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
</style>
</head>

<body>
<?php
$ql=mysqli_query($conn, "select TrnDate,StkTrnNum,stktransactions.WHCode,stktransactions.CustCode,CustName from stktransactions 
inner join custmaster on stktransactions.CustCode=custmaster.CustCode
WHERE TrnType='I' ORDER BY StkTrnNum DESC");
?>
<table width="795" border="1" class="simple-style">
  <tr>
    <th width="167" scope="col">Trn No </th>
    <th width="86" scope="col">Customer</th>
    <th width="412" scope="col">Cust. Name </th>
    <th width="102" scope="col">Action</th>
  </tr>
  <?php while($der=mysqli_fetch_array($ql)) { ?>
  <tr>
    <td><?=$der['StkTrnNum']?></td>
    <td><?=$der['CustCode']?></td>
    <td><?=$der['CustName']?></td>
    <td> <a href="javascript:void(0)" onClick="window.open('printsj.php?ndur=<?=$der['StkTrnNum']?>','mypopup','location=0,toolbar=0,width=650,height=650, scrollbars=yes')">Reprint </a> / <a href="javascript:void(0)" onClick="window.open('printsj2.php?ndur=<?=$der['StkTrnNum']?>','mypopup','location=0,toolbar=0,width=650,height=650, scrollbars=yes')">Reprint2 </a> </td>
  </tr>
  <?php } ?>
</table>

</body>
</html>
