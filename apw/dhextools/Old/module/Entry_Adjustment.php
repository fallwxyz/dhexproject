<? session_start(); ?>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
  <title>Code Whs</title>
  <style type="text/css">
    .simple-style {
      font-size: 10px;
      border: 1px solid #CFCFCF;
    }

    .simple-style {
      border-top: 1px solid #CFCFCF;
      border-left: 1px solid #CFCFCF;
      border-right: 0;
      border-bottom: 0;
    }

    .simple-style td,
    .simple-style th {
      border-right: 1px solid #CFCFCF;
      border-bottom: 1px solid #CFCFCF;
      text-align: center;
      padding: 5px 0;
    }

    .simple-style th {
      background-color: #dedede;
      font-size: 120%;
      text-shadow: 0 1px 0 #fff;
    }

    .simple-style tr:nth-child(even) {
      background: #fff;
    }

    .simple-style tr:nth-child(odd) {
      background: #F6F6F6;
    }




    #buttonmenu {
      float: left;
      width: 800px;
      height: 36px;
      border: solid 1px #999999;
      border-bottom-right-radius: 30px;
      border-top-right-radius: 30px;
      border-bottom-left-radius: 10px;
      border-top-left-radius: 10px;
      background: -o-linear-gradient(top, #CCCCCC, #F8F8F8);
      background: -ms-linear-gradient(top, #CCCCCC, #F8F8F8);
      background: -webkit-linear-gradient(top, #CCCCCC, #F8F8F8);
      background: -moz-linear-gradient(top, #CCCCCC, #F8F8F8);
      background: linear-gradient(to bottom, #CCCCCC, #F8F8F8);


    }

    #entry {
      width: 700px;
      padding-top: 20px;

    }

    #colmenu {
      float: left;
      width: 32px;
      height: 32px;
      border-right: solid 1px #666666;
      padding-left: 5px;
      padding-right: 5px;
      padding-bottom: 5px;
    }




    .imgClassE {
      margin: 0;
      width: 32px;
      height: 32px;
      padding: 0;
      text-align: right;
      border: none;
      background: url(pic/Editpage.png) no-repeat left top;
      cursor: pointer;
    }

    .imgClassI {
      margin: 0;
      width: 32px;
      height: 32px;
      padding: 0;
      text-align: right;
      border: none;
      background: url(pic/save.png) no-repeat left top;
      cursor: pointer;
    }
  </style>
  <script type="text/javascript">
    function isNumberKey(evt) {
      var charCode = (evt.which) ? evt.which : evt.keyCode;
      // Added to allow decimal, period, or delete
      if (charCode == 190 || charCode == 45)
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
  include "connection/connect.php";
  include "jam.php";
  date_default_timezone_set("Asia/Jakarta");
  $tanggal = date("d", time());
  $bulan   = date("m", time());
  $tahun   = date("Y", time());
  $inpTime = $tahun . '-' . $bulan . '-' . $tanggal;
  $thnreg = substr($tahun, -2);
  //$whcode=trim($_SESSION['loginwhcode']); // harusnya ambil session
  ?>
  <?
  if (isset($_GET['rxc'])) {
    $sqlrefresh = mysqli_query($conn, "Select StkTrnNum from stktransactions where WHCode='$_SESSION[loginwhcode]' and MONTH(ActDate)='$bulan' and TrnType='$kodeentry' and YEAR(ActDate)='$tahun' group by StkTrnNum");
    $trnnum = mysqli_fetch_array($sqlrefresh);
    $_SESSION['NoTransaksi_A'] = trim($trnnum['StkTrnNum']);
  }


  // start post save
  if (isset($_POST['Rsave'])) {
    if (strlen($Atrnno) > 0) {
      $Atrnno = trim($_POST['Atrnno']);
      $update1 = mysqli_query($conn, "UPDATE stktransactions SET TrnType='A' WHERE StkTrnNum='$Atrnno' and TrnType='L'");
      $update2 = mysqli_query($conn, "UPDATE stktrndetails SET TrnType='A' WHERE StkTrnNum='$Atrnno' and TrnType='L'");
      if ($update2) {
        $sqlline = mysqli_query($conn, "Select StkTrnNum,StockCode,WHCode,AltTrnUom,Shade,Bin,SUM(TrnQty) AS Pcs from stktrndetails where TrnType='A' and StkTrnNum='$Atrnno' 
GROUP BY StkTrnNum,StockCode,WHCode,AltTrnUom,Shade,Bin");
        while ($insstkbalance = mysqli_fetch_array($sqlline)) {
          $stockcode = trim($insstkbalance['StockCode']);
          $whcode = trim($insstkbalance['WHCode']);
          $shade = trim($insstkbalance['Shade']);
          $bin = trim($insstkbalance['Bin']);
          $uniquecode = $whcode . '-' . $stockcode . $shade . $bin . $tahun . $bulan;
          $calbalance = mysqli_query($conn, "SELECT `StockCode`,`WHCode`,`StkPeriodMonth`,`StkPeriodYear`,`StkAltUomAdj` FROM `stkbalance` WHERE StkPeriodMonth='$bulan' and StkPeriodYear='$tahun' and WHCode='$whcode' and StockCode='$stockcode' and Shade='$shade' and Bin='$bin'");
          $cekrows = mysqli_num_rows($calbalance);
          $nilaibal = mysqli_fetch_array($calbalance);
          //proses balance
          if ($cekrows > 0) {
            $nilai_upd_bal = $nilaibal['StkAltUomAdj'] + $insstkbalance['Pcs'];
            $updatebalance = mysqli_query($conn, "UPDATE stkbalance SET StkAltUomAdj='$nilai_upd_bal' WHERE StockCode='$stockcode' and WHCode='$whcode' and
StkPeriodMonth='$bulan' and StkPeriodYear='$tahun' and Shade='$shade' and Bin='$bin' ");
          } else {
            $begin = mysqli_fetch_array(mysqli_query($conn, "SELECT 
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
from stktrndetails where TrnType in ('R','I','A') and WHCode='$whcode' and StkTrnNum<>'$Atrnno'
and StockCode='$stockcode' and Shade='$shade' and Bin='$bin'
GROUP BY StockCode,WHCode,TrnType
) AS f
GROUP BY StockCode,WHCode
) AS g"));
            $nilbegin = $begin['Beginn'];
            $updatebalance = mysqli_query($conn, "INSERT INTO stkbalance (StockCode,WHCode,Shade,Bin,StkPeriodMonth,StkPeriodYear,StkAltUomBegin,StkAltUomIn,StkAltUomOut,StkAltUomAdj,StkAltUom,uniquecode) VALUES ('$stockcode','$whcode','$shade','$bin','$bulan','$tahun','$nilbegin','0','0','$insstkbalance[Pcs]','$insstkbalance[AltTrnUom]','$uniquecode')");
          }
          // end proses balance
          // proses stocking
          if ($updatebalance) {
            $stockinv = mysqli_query($conn, "SELECT `StockCode`,`WHCode`,`QtyOnHand`,`Uom`,`LastTrnDate`,`LastTrnTime`,`LastTrnType` FROM `inventory` WHERE StockCode='$stockcode' and WHCode='$whcode' and Shade='$shade' and Bin='$bin'  ");
            $cekinv = mysqli_num_rows($stockinv);
            $nilaistockakhir = mysqli_fetch_array($stockinv);
            $nilaistock = $nilaistockakhir['QtyOnHand'] + $insstkbalance['Pcs'];
            $stkuniq = $whcode . '-' . $stockcode;
            if ($cekinv > 0) {
              $updateinv = mysqli_query($conn, "UPDATE inventory SET QtyOnHand='$nilaistock',LastTrnDate='$inpTime',LastTrnTime='$tampil2',LastTrnType='A' WHERE StockCode='$stockcode' and WHCode='$whcode' and Shade='$shade' and Bin='$bin' ");
            } else {
              $updateinv = mysqli_query($conn, "INSERT INTO inventory (StockCode,WHCode,Shade,Bin,QtyOnHand,Uom,LastTrnDate,LastTrnTime,LastTrnType,uniquecode) VALUES ('$stockcode','$whcode','$shade','$bin','$insstkbalance[Pcs]','$insstkbalance[AltTrnUom]','$inpTime','$tampil2','A','$stkuniq')");
            }
          } // end proses stocking



        } // end while


      }

      if ($update1) {
  ?>
        <script type="text/javascript">
          alert("Data berhasil ditambahkan Nomor transaksi <?= $Atrnno ?>");
          //  self.close();
        </script>
      <?

        unset($_SESSION['NoTransaksi_A']);
        unset($_SESSION['Areference']);
        unset($_SESSION['Anotation']);
        unset($_SESSION['Adate']);
        unset($_SESSION['Adisabled']);
        unset($_SESSION['Acustcode']);
        unset($_SESSION['Acustname']);
        unset($_SESSION['Awhcodess']);
      } // end if insert

    } else {
      ?>
      <script type="text/javascript">
        alert("Session is expired , Try again !");
        //  self.close();
      </script>
      <?
    }
  } // end post save



  if (isset($_POST['Alist'])) {
    $_SESSION['adj'] = "Adjustment";
    $kodeentry = "A";

    $Awhcodex = trim($_POST['Awhcode']);
    $Awhcode = trim(str_replace("_", " ", $Awhcodex));
    $Alotx = trim(strtoupper($_POST['Alot']));
    $Alot = trim(str_replace("_", " ", $Alotx));
    $Abinx = trim(strtoupper($_POST['Abin']));
    $Abin = trim(str_replace("_", " ", $Abinx));

    $_SESSION['Awhcodess'] = $Awhcode;
    $sqlnoreg = mysqli_query($conn, "Select StkTrnNum from stktransactions where WHCode='$Awhcode' and MONTH(ActDate)='$bulan' and TrnType='$kodeentry' and YEAR(ActDate)='$tahun' group by StkTrnNum");
    $jhx = mysqli_num_rows($sqlnoreg);
    $len = strlen($jhx + 1);
    $total1 = $jhx + 1;
    if ($len == 1) {
      $nil = "00";
    } else if ($len == 2) {
      $nil = "0";
    } elseif ($len == 3) {
      $nil = "";
    } else {
      $nil = "000";
    }
    $StkTrnNum = $Awhcode . '/' . $kodeentry . '/' . $thnreg . '/' . $bulan . '/' . $nil . $total1;
    $Atrnno = trim($_POST['Atrnno']);
    $sqlline = mysqli_query($conn, "Select StkTrnNum from stktrndetails where TrnType='L' and StkTrnNum='$Atrnno'");
    $queline = mysqli_num_rows($sqlline);
    $line = $queline + 1;
    $ATrnDate = trim($_POST['Adate']);
    $_SESSION['Adate'] = $ATrnDate;
    $dTime = $_SESSION['Adate'];
    $Atrnboxtest = trim($_POST['Atrnbox']);
    $Atrnpcstest = trim($_POST['Atrnpcs']);
    $Ascodex = trim($_POST['Ascode']);
    $Ruomfact = trim($_POST['uomfact']);
    $Ascode = trim(str_replace("_", " ", $Ascodex));
    if (strlen($Atrnboxtest) == 0) {
      $Atrnbox = 0;
    } else {
      $Atrnbox = $Atrnboxtest;
      $Atrnboxq = $Atrnboxtest * $Ruomfact;
    }

    if (strlen($Atrnpcstest) == 0) {
      $Atrnpcs = 0;
    } else {
      $Atrnpcs = $Atrnpcstest;
    }
    $trnqty = $Atrnboxq + $Atrnpcs;
    $uomboxn = trim($_POST['uombox']);
    $uombox = trim(str_replace("_", " ", $uomboxn));
    $uompcsx = trim($_POST['uompcs']);
    $uompcs = trim(str_replace("_", " ", $uompcsx));
    $inputqty = $Atrnbox + $Atrnpcs;
    $Rcustcodex = trim(strtoupper($_POST['Rcustcode']));
    $Rcustnamex = trim(strtoupper($_POST['Rcustname']));
    $Rcustcode = trim(str_replace("_", " ", $Rcustcodex));
    $Rcustname = trim(str_replace("_", " ", $Rcustnamex));
    $Acustwhcodex = trim(strtoupper($_POST['Acustwhcode']));
    $Acustwhcode = trim(str_replace("_", " ", $Acustwhcodex));
    $_SESSION['Acustcode'] = $Rcustcode;
    $_SESSION['Acustname'] = $Rcustname;
    $Areference = trim(strtoupper($_POST['Areference']));
    $_SESSION['Areference'] = $Areference;
    $Anotation = trim(strtoupper($_POST['Anotation']));
    $_SESSION['Anotation'] = $Anotation;
    if (strlen($Awhcode) > 0  && $inputqty <> 0) {
      //cek stock
      $cekawal = mysqli_query($conn, "SELECT `StockCode`,`WHCode`,SUM(`QtyOnHand`) AS OnHand FROM `inventory` WHERE StockCode='$Ascode' and WHCode='$Awhcode' and Shade='$Alot' and Bin='$Abin' GROUP BY `StockCode`,`WHCode` ");
      $hasilcek = mysqli_fetch_array($cekawal);
      $onhand = $hasilcek['OnHand'];
      // end cek stock
      //cek transaksi
      $hastrans = mysqli_query($conn, "SELECT SUM(TrnQty) AS Trn FROM stktrndetails
where StkTrnNum='$StkTrnNum' and StockCode='$Ascode' and Shade='$Alot' and Bin='$Abin'  and Bin='$Abin' and TrnType='L'");
      $niltrans = mysqli_fetch_array($hastrans);
      $niltrn = $niltrans['Trn'] + $trnqty;
      $nilainol = $onhand + $niltrn;
      //echo"onhand $onhand  $Ascode  $Awhcode|| nilaitrn $niltrn || nilai nol $nilainol";
      //end cek transaksi 
      if ($nilainol >= 0) {


        $cekins1 = mysqli_query($conn, "Select StkTrnNum from stktransactions where StkTrnNum='$Atrnno'");
        $cekins2 = mysqli_num_rows($cekins1);
        if ($cekins2 == 0) {
          $insert1 = mysqli_query($conn, "INSERT INTO stktransactions (StkTrnNum,TrnDate,ActTime,WHCode,Trntype,CustCode,Reference,Narration,Printed,ActDate) VALUES ('$StkTrnNum','$ATrnDate','$tampil2','$Awhcode','L','','$Areference','$Anotation','1','$inpTime')");
          $_SESSION['NoTransaksi_A'] = $StkTrnNum;
        }
        $insert2 = mysqli_query($conn, "INSERT INTO stktrndetails (StkTrnNum,TrnDate,ActTime,WHCode,Trntype,StockCode,Shade,Bin,TrnQty,TrnUom,UomQty,Uom,AltTrnQty,AltTrnUom,UomFactor,Line,ActDate) VALUES ('$_SESSION[NoTransaksi_A]','$ATrnDate','$tampil2','$Awhcode','L','$Ascode','$Alot','$Abin','$trnqty','$uompcs','$Atrnbox','$uombox','$Atrnpcs','$uompcs','$Ruomfact','$line','$inpTime')");

        //$insert=mysqli_query($conn, "INSERT INTO stktrndetails (StkTrnNum,TrnDate,TrnTime,WHCode,Trntype,StockCode,TrnQty,TrnUom,AltTrnQty,AltTrnUom) //VALUES ('$StkTrnNum','$ATrnDate','$tampil2','$Awhcode','$RtrnType','$Rcustcode','$Areference','$Anotation','1','$inpTime')");

      } else {
      ?>
        <script type="text/javascript">
          alert("Stock Tidak Boleh Negatif");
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

  $codetrn = $_SESSION['NoTransaksi_A'];
  $Rcustwhcode = $_SESSION['Rcustwhcode'];
  $reference = $_SESSION['Areference'];
  $notation = $_SESSION['Anotation'];
  $cekdata2 = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM stktrndetails WHERE StkTrnNum='$codetrn'  "));
  $dtime = $inpTime;
  if ($cekdata2 > 0) {
    $_SESSION['Adisabled'] = "disabled='disabled'";
    $dTime = $_SESSION['Adate'];
    $_SESSION['Abtndisabled'] = "";
  } else {
    $_SESSION['Adisabled'] = "";
    $_SESSION['Abtndisabled'] = "Readonly='yes'";
    $dTime = $inpTime;
  }
  ?>

  <?
  if ($_SESSION['Level'] <> 1) {
    $ql = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM whmaster WHERE WhCode='$_SESSION[loginwhcode]'"));
    $desc = $ql['WHDescription'];
    $whcode = $ql['WHCode'];
  }
  if (isset($_SESSION['Awhcodess'])) {
    $qx = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM whmaster WHERE WhCode='$_SESSION[whcodess]'"));
    $desc = $qx['WHDescription'];
    $whcode = $_SESSION['Awhcodess'];
  }
  ?>

  <form method="post" name="adj">
    <div id="buttonmenu">
      <div id="colmenu">
        <input type="submit" <?= $_SESSION['Abtndisabled'] ?> name="Rsave" class="imgClassI" value="" title="save">
      </div>
      <!-- <div id="colmenu"> 
<input type="submit" name="Aedit" class="imgClassE" value="" title="edit">
</div>  -->
    </div>
    <div id="entry">
      <table width="741" height="325" border="0">
        <tr>
          <td height="24">Warehouse to Adjustment </td>
          <td>:</td>
          <td><input type="text" readonly="yes" name="Awhcode" size="25" maxlength="50" value="<?= $whcode ?>"> - <input type="text" name="Amdsesc" readonly="yes" style="border:0; background: transparent;" size="30" maxlength="50" value="<?= $desc ?>"> <input type="hidden" value="A" name="RtrnType" size="5" maxlength="50"> <a href="javascript:void(0)" onClick="window.open('popup_whcode.php?s=adj','mypopup','location=0,toolbar=0,width=600,height=650, scrollbars=yes')"><img src="pic/Find.png" title="Find"></a></td>
        </tr>
        <? if ($cekdata2 > 0) { ?>
          <tr>
            <td width="223" height="26">Trn Number </td>
            <td width="9">:</td>
            <td width="495"><input type="text" name="Atrnno" size="25" maxlength="50" value="<?= $codetrn ?>"> <? if (strlen($codetrn) <> 15) { ?> <a href="index.php?page=inventory&x=receipt$rxc=refresh"><img src="pic/refresh.gif" title="refresh"></a> <? } ?> </td>
          </tr>
        <? } ?>
        <tr>
          <td width="223" height="24">Trn Date </td>
          <td width="9">:</td>
          <td width="495"><input type="text" readonly="yes" <? if ($cekdata2 <= 0) {
                                                              echo "id='popup_container'";
                                                            } else {
                                                              echo "";
                                                            } ?> value="<?= $dTime ?>" style="text-transform:uppercase;" placeholder="yyyy-mm-dd" name="Adate" size="25" /></td>
        </tr>
        <td height="24">Reference</td>
        <td>:</td>
        <td> <input type="text" <?= $_SESSION['Adisabled'] ?> name="Areference" value="<?= $reference ?>" size="25" maxlength="50"></td>
        </tr>
        <tr>
          <td height="90" valign="top">Notation</td>
          <td valign="top">:</td>
          <td valign="top"><textarea <?= $_SESSION['Adisabled'] ?> cols="50" name="Anotation"><?= $notation ?></textarea></td>
        </tr>
        <tr>
          <td>StockCode </td>
          <td>:</td>
          <td><input type="text" name="Ascode" size="25" maxlength="50" readonly=""> <input type="hidden" name="uombox" size="25" maxlength="50" readonly=""> <input type="hidden" name="uompcs" size="25" maxlength="50" readonly=""> <input type="hidden" name="uomfact" size="25" maxlength="50" readonly=""><a href="javascript:void(0)" onClick="window.open('popup_stockcode.php?s=a','mypopup','location=0,toolbar=0,width=600,height=650, scrollbars=yes')"><img src="pic/Find.png" title="Find"></a></td>
        </tr>
        <tr>
          <td>Description </td>
          <td>:</td>
          <td><input type="text" name="Adesc" size="25" maxlength="50" readonly="" value=""> <?php if ($_SESSION['loginwhcode'] <> "PSD") {
                                                                                                $hidd = "hidden"; ?> <?php } else {
                                                                                                                                                            $hidd = "text";
                                                                                                                                                            $pembatas = "||";
                                                                                                                                                            $Lot = "Shade :";
                                                                                                                                                            $Bin = "Bin :";
                                                                                                                                                          } ?> <?= $pembatas ?> <?= $Lot ?> <input type="<?= $hidd ?>" name="Alot" size="6" maxlength="50" readonly="" value=""> <?= $Bin ?> <input type="<?= $hidd ?>" name="Abin" size="5" maxlength="50" readonly="" value=""> </td>
        </tr>
        <tr>
          <td>TrnQty </td>
          <td>:</td>
          <td><input type="text" name="Atrnbox" onKeyPress="return isNumberKey(event)" size="25" maxlength="50" value="" placeholder="0"> Box</td>
        </tr>
        <tr>
          <td>AltQty </td>
          <td>:</td>
          <td><input type="text" name="Atrnpcs" onKeyPress="return isNumberKey(event)" size="25" maxlength="50" value="" placeholder="0"> Pcs </td>
        </tr>
        <tr>
          <td height="46">&nbsp;</td>
          <td>&nbsp;</td>
          <td><input type="submit" name="Alist" value="List" size="25"> </td>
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
        $selectdata = mysqli_query($conn, "SELECT id,StkTrnNum,Line,stktrndetails.StockCode,Shade,Bin,stockmaster.StkDescription,StkSize,StkKw,UomQty,AltTrnQty,stktrndetails.UomFactor from stktrndetails 
INNER JOIN stockmaster on stktrndetails.StockCode=stockmaster.StockCode
where StkTrnNum='$codetrn' and stktrndetails.TrnType='L'");

        $totdata = mysqli_query($conn, "SELECT SUM(UomQty) AS Box,SUM(AltTrnQty) AS Pcs FROM stktrndetails
where StkTrnNum='$codetrn' and stktrndetails.TrnType='L'");
        $nildata = mysqli_fetch_array($totdata);
        while ($tampildata = mysqli_fetch_array($selectdata)) {
        ?>
          <tr>
            <td><?= $tampildata['StockCode'] ?></td>
            <td><?= $tampildata['StkDescription'] ?></td>
            <td><?= $tampildata['Shade'] ?></td>
            <td><?= $tampildata['Bin'] ?></td>
            <td><?= $tampildata['StkSize'] ?></td>
            <td><?= $tampildata['StkKw'] ?></td>
            <td><?= $tampildata['UomQty'] * 1 ?></td>
            <td><?= $tampildata['AltTrnQty'] * 1 ?></td>
            <td><a href="cancel.php?cc=a&trn=<?= $codetrn ?>&sc=<?= $tampildata['StockCode'] ?>&lin=<?= $tampildata['Line'] ?>&id=<?= $tampildata['id'] ?>">Cancel</a></td>
          </tr>
        <? } ?>
        <tr>
          <td colspan="6" align="left"><strong>Total</strong></td>
          <td><strong><?= $nildata['Box'] * 1 ?></strong></td>
          <td><strong><?= $nildata['Pcs'] * 1 ?></strong></td>
          <td>&nbsp;</td>
        </tr>
      </table>


    </div>
  </form>
</body>

</html>