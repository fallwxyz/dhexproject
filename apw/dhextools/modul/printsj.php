<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
  <title>Form Surat Jalan</title>
  <style>
    #head {
      width: 595px;
      float: left;
      margin-bottom: 20px;
      padding-bottom: 20px;
      border-bottom: solid 1.5px #000000;
    }

    #logo {
      width: 190px;
      float: left;
    }

    #logox {
      width: 190px;
      float: left;
    }

    .alamat1 {
      width: 150px;
      float: left;
      font-size: 9px;
    }

    .alamat2 {
      width: 150px;
      float: left;
      font-size: 9px;
    }

    #tabel1 {
      border: solid 0.5px #999999;
      border-collapse: collapse;
      border: 1px solid #999;
      font-size: 12px;
    }

    #container {
      margin-left: 30px;
      width: 595px;
      height: 842px;
      font-size: 12px;
      float: left;
    }

    #isi {
      margin-top: 10px;
      width: 570px;
      float: left;
      margin-left: 10px;
    }

    #judul {
      width: 595px;
      float: left;
      border: 2px solid;
      margin-bottom: 3px;
    }

    #judul5 {
      margin-top: 10px;
      width: 500px;
      float: left;
      margin-bottom: 3px;
      margin-left: 10px;
    }

    #jkt {
      width: 500px;
      float: left;
      padding-top: 10px;
      padding-left: 10px;
    }

    #signature {
      width: 500px;
      float: left;
      padding-top: 10px;
      margin-left: 5px;
    }

    #mengajukan {
      border: solid 0.5px;
      width: 400px;
      height: 100px;
    }

    #head1 {
      border: solid 0.5px;
      width: 400px;
      height: 100px;
    }

    #judteng {
      float: left;
      width: 198px;
    }

    #judkan {
      float: left;
      width: 197px;
    }

    .tbl {
      border-collapse: collapse;
      border-spacing: 0;
    }

    .tbl td,
    th {
      border: 1px solid #000000;
    }
  </style>
</head>

<body>
  <?php
  include "conf.php";
  date_default_timezone_set("Asia/Jakarta");
  $tanggal = date("d", time());
  $bulan   = date("m", time());
  $tahun   = date("Y", time());
  $inpTime = $tahun . '-' . $bulan . '-' . $tanggal;
  $inpTimex = $tanggal . '-' . $bulan . '-' . $tahun;

  if (isset($_GET['ndur'])) {
    $notrnx = $_GET['ndur'];
    $_SESSION['transnumber'] = trim($_GET['ndur']);
  } else if (isset($_GET['ndx'])) {
    $notrnx = $_GET['ndx'];
    $_SESSION['transnumber'] = trim($_GET['ndx']);
    echo "$_SESSION[transnumber]";
    $xx = mysqli_query($conf, "SELECT Printed FROM stktransactions WHERE StkTrnNum='$_SESSION[transnumber]'");
    $yy = mysqli_fetch_array($xx);
    $printed = $yy['Printed'] + 1;

    if($printed > 9){
      echo "<script>alert('PRINTED lebih dari 9 kali. Silahkan coba lagi');window.history.back();</script>";
      $nextPrinted = 9;
    }
    else{
      $nextPrinted = $printed;
    }
    $nilaibaru = $nextPrinted;
    $nil = mysqli_query($conf, "UPDATE stktransactions SET Printed='$nilaibaru' WHERE StkTrnNum='$_SESSION[transnumber]'");
  }

  $sql = mysqli_query($conf, "select 
stktrndetails.StkTrnNum,
stktrndetails.StockCode,
stockmaster.StkDescription,
stktrndetails.Shade,
stktrndetails.Bin,
stockmaster.StkKw,
stockmaster.StkSize,
stktransactions.CustName,
stktransactions.Address1,
stktransactions.Address2,
stktransactions.City,
stktransactions.ContactName,
stktransactions.NoPolisi,
stktransactions.TrnDate,
stktransactions.Reference,
stktransactions.Narration,
SUM(stktrndetails.TrnQty/stktrndetails.UomFactor) AS Qty
from stktrndetails
INNER JOIN stktransactions on stktrndetails.StkTrnNum=stktransactions.StkTrnNum and stktrndetails.WHCode=stktransactions.WHCode
INNER JOIN stockmaster on stktrndetails.StockCode=stockmaster.StockCode
INNER JOIN custmaster on stktransactions.CustCode=custmaster.CustCode and stktransactions.WHCode=custmaster.WHCode
WHERE stktrndetails.TrnType='I' and stktrndetails.StkTrnNum='$_SESSION[transnumber]'
GROUP BY
stktrndetails.StkTrnNum,
stktrndetails.StockCode,
stockmaster.StkDescription,
stktrndetails.Shade,
stktrndetails.Bin,
stockmaster.StkKw,
stockmaster.StkSize,
custmaster.CustName,
stktransactions.Address1,
stktransactions.Address2,
stktransactions.City,
stktransactions.ContactName,
stktransactions.NoPolisi,
stktransactions.TrnDate,
stktransactions.Reference,
stktransactions.Narration");
  $query = mysqli_fetch_array($sql);
  ?>
  <div id="container">
    <div id="judul">
      <div id="logo" style="padding-left:10px;"><strong><img src="../Old/module/pic/whs_logo1.png" width="100" height="30" /></strong></div>
      <div id="judteng" align="center">
        <strong>FORM SURAT JALAN <br />
          BARANG TITIPAN </strong>
      </div>
      <div id="judkan" align="center"></div>
    </div>
    <div id="judul">
      <div id="logox" style="padding-left:10px;"><strong>Kepada Yth, <br /></strong><?= $query['CustName'] ?> </div>
      <div id="logox"><strong>Alamat Kirim, <br /></strong><?= $query['Address1'] ?> <?= $query['Address2'] ?><br /><?= $query['City'] ?> </div>
      <div id="logox" style="font-size:12px;">
        <table width="188" border="0">
          <tr>
            <td width="70" scope="col">No SJ </td>
            <td width="8" scope="col">:</td>
            <td width="88" scope="col"><?= $query['StkTrnNum'] ?></td>
          </tr>
          <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td><?= $query['TrnDate'] ?></td>
          </tr>
          <tr>
            <td valign="top">No Polisi </td>
            <td valign="top">:</td>
            <td valign="top"><?= $query['NoPolisi'] ?></td>
          </tr>
          <tr>
            <td valign="top">Notation</td>
            <td valign="top">:</td>
            <td valign="top"><?= $query['Narration'] ?></td>
          </tr>
        </table>
      </div>
      <div id="isi">
        <table width="564" border="1" class="tbl">
          <tr>
            <th width="22" scope="col">No</th>
            <th width="158" scope="col">Description</th>
            <th width="76" scope="col">Shade</th>
            <th width="20" scope="col">KW</th>
            <th width="71" scope="col">Size</th>
            <th width="50" scope="col">Qty</th>
            <th width="77" scope="col">Remark</th>
          </tr>
          <?php
          $dat = mysqli_query($conf, "select 
stktrndetails.StkTrnNum,
stktrndetails.StockCode,
stockmaster.StkDescription,
stktrndetails.Shade,
stktrndetails.Bin,
stockmaster.StkKw,
stockmaster.StkSize,
custmaster.CustName,
stktransactions.Address1,
stktransactions.Address2,
stktransactions.City,
stktransactions.ContactName,
stktransactions.NoPolisi,
stktransactions.TrnDate,
stktransactions.Reference,
stktransactions.Narration,
stktrndetails.Uom,
SUM(stktrndetails.TrnQty/stktrndetails.UomFactor) AS Qty
from stktrndetails
INNER JOIN stktransactions on stktrndetails.StkTrnNum=stktransactions.StkTrnNum and stktrndetails.WHCode=stktransactions.WHCode
INNER JOIN stockmaster on stktrndetails.StockCode=stockmaster.StockCode
INNER JOIN custmaster on stktransactions.CustCode=custmaster.CustCode and stktransactions.WHCode=custmaster.WHCode
WHERE stktrndetails.TrnType='I' and stktrndetails.StkTrnNum='$_SESSION[transnumber]'
GROUP BY
stktrndetails.StkTrnNum,
stktrndetails.StockCode,
stockmaster.StkDescription,
stktrndetails.Shade,
stktrndetails.Bin,
stockmaster.StkKw,
stockmaster.StkSize,
custmaster.CustName,
stktransactions.Address1,
stktransactions.Address2,
stktransactions.City,
stktransactions.ContactName,
stktransactions.NoPolisi,
stktransactions.TrnDate,
stktransactions.Reference,
stktrndetails.Uom,
stktransactions.Narration");
          $no = 1;
          while ($nil = mysqli_fetch_array($dat)) {
          ?>
            <tr>
              <td align="center"><?= $no ?></td>
              <td align="center"><?= $nil['StkDescription'] ?></td>
              <td align="center"><?= $nil['Shade'] ?></td>
              <td align="center"><?= $nil['StkKw'] ?></td>
              <td align="center"><?= $nil['StkSize'] ?></td>
              <td align="center"><?= $nil['Qty'] * 1 ?> <?= $nil['Uom'] ?></td>
              <td>&nbsp;</td>
            </tr>
          <?php $no++;
          } ?>
        </table>

      </div>
      <div id="judul5">
        <table width="412" border="0">
          <tr>
            <td width="125">Diperiksa Oleh </td>
            <td width="136">Disetujui Oleh, </td>
            <td width="129">Diterima Oleh , </td>
          </tr>
          <tr>
            <td height="46">&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td> Tgl : <?= $inpTime ?></td>
          </tr>
        </table>

      </div>
    </div>
  </div>
  <?php
  unset($_SESSION['transnumber']);
  ?>

</body>

<script type="text/javascript">
  setTimeout(function() {
    window.print();
  }, 1500);
  setTimeout(function() {
    self.close();
  }, 5000);
</script>

</html>