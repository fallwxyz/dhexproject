<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
  <title>Code Whs</title>
  <style type="text/css">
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

    .success {
      background: #e9ffd9 url(pic/success.png) no-repeat 10px 50%;
      border: 1px solid #a6ca8a;
    }

    .alert-box {
      margin-top: 10px;
      float: left;
      color: #555;
      border-radius: 10px;
      font-family: Tahoma, Geneva, Arial, sans-serif;
      font-size: 11px;
      padding: 10px 36px;
    }

    .alert-box span {
      font-weight: bold;
      text-transform: uppercase;
    }
  </style>
</head>

<body>
  <?php if ($_SESSION['Level'] <> 1) {
    $whcode = trim($_SESSION['loginwhcode']);
    $sqq = mysqli_fetch_array(mysqli_query($conn, $conn, "SELECT * FROM whmaster WHERE WHCode='$whcode'"));
    $codewh = $sqq['WHCode'];
    $whname = $sqq['WHDescription'];
    $whcity = $sqq['WHCity'];
  } else {
    $whcode = "";
  } ?>


  <?php
  // sebelum posting
  $kodeentry = "C";
  $sesiwhcode = $_SESSION['loginwhcode'];
  $sqlnoreg = mysqli_query($conn, "Select * from custmaster where WHCode='$sesiwhcode' group by CustCode");
  $jhx = mysqli_num_rows($sqlnoreg);
  $len = strlen($jhx + 1);
  $total1 = $jhx + 1;
  if ($len == 1) {
    $nil = "000";
  } else if ($len == 2) {
    $nil = "00";
  } elseif ($len == 3) {
    $nil = "0";
  } elseif ($len == 4) {
    $nil = "";
  } else {
    $nil = "0000";
  }
  $custx = $kodeentry . $sesiwhcode . $nil . $total1;
  // sebelum posting
  $_SESSION['stsx'] = "";
  if (isset($_POST['medit1'])) {
    $_SESSION['stsx'] = "EDIT";
    $_SESSION['disx'] = "";
    $custx = "";
  ?>

    <script type="text/javascript">
      location = "#tabs-2";
    </script>
  <?php
  } else {
    $_SESSION['disx'] = "disabled='disabled'";
  }





  if (isset($_POST['caricus'])) {
    $_SESSION['stsx'] = "EDIT";
    if (strlen($_POST['custcodehidden']) == 8) {
      $custcode = trim(strtoupper($_POST['custcodehidden']));
    } else {
      $custcode = trim(strtoupper($custx));
    }
    $ssx = mysqli_fetch_array(mysqli_query($conn, "SELECT CustCode,CustName,CustAddr1,CustAddr2,CustCity,CustContact,CustTelp,custmaster.WHCode,WHDescription,WHCity,Cust_Province_Id from custmaster 
LEFT OUTER JOIN whmaster ON custmaster.WHCode=whmaster.WHCode WHERE  CustCode='$custcode'"));
    $custcode = trim($ssx['CustCode']);
    $custnamex = trim($ssx['CustName']);
    $custcity = trim($ssx['CustCity']);
    $custprovinsi = trim($ssx['Cust_Province_Id']);
    $addr1 = trim($ssx['CustAddr1']);
    $mobile = trim($ssx['CustTelp']);
    $home = trim($ssx['CustContact']);
    $codewh = trim($ssx['WHCode']);
    $whname = trim($ssx['WHDescription']);
    $whcity = trim($ssx['WHCity']);
  ?>
    <script type="text/javascript">
      location = "#tabs-2";
    </script>

    <?php

  }




  if (isset($_POST['msave2'])) {
    $idwh = trim(strtoupper($_POST['idwh2']));
    $idwh1 = trim(str_replace("_", " ", $idwh));
    // sebelum posting
    $kodeentry = "C";
    $sesiwhcode = $idwh1;
    $sqlnoreg = mysqli_query($conn, "Select * from custmaster where WHCode='$idwh1' group by CustCode");
    $jhx = mysqli_num_rows($sqlnoreg);
    $len = strlen($jhx + 1);
    $total1 = $jhx + 1;
    if ($len == 1) {
      $nil = "000";
    } else if ($len == 2) {
      $nil = "00";
    } elseif ($len == 3) {
      $nil = "0";
    } elseif ($len == 4) {
      $nil = "";
    } else {
      $nil = "0000";
    }
    $custx = $kodeentry . $sesiwhcode . $nil . $total1;
    // sebelum posting
    if (strlen($_POST['custcodehidden']) == 8) {
      $custcode = trim(strtoupper($_POST['custcodehidden']));
    } else {
      $custcode = trim(strtoupper($custx));
    }
    $custnamex = trim(strtoupper($_POST['custname2']));
    $custname = trim(str_replace("_", " ", $custnamex));
    $custcityx = trim(strtoupper($_POST['custcity2']));
    $custcity = trim(str_replace("_", " ", $custcityx));
    $custprovinsi = trim(strtoupper($_POST['custprovinsi2']));
    $addr1xx = trim(strtoupper($_POST['addrx12']));
    $addr1 = trim(str_replace("_", " ", $addr1xx));
    $addr2 = trim(strtoupper($_POST['addrx22']));
    $mobilex = trim(strtoupper($_POST['mobile2']));
    $mobile = trim(str_replace("_", " ", $mobilex));
    $homex = trim(strtoupper($_POST['home2']));
    $home = trim(str_replace("_", " ", $homex));

    //cek data 
    $ceksql = mysqli_query($conn, "Select * from custmaster where CustCode='$custcode' group by CustCode");
    $queryrow = mysqli_num_rows($ceksql);
    $tottable2 = trim($queryrow);
    //end cek data
    if ($tottable2 <= 0) {
      if (strlen($custcode) > 0 && strlen($custname) > 0 && strlen($idwh1) > 0) {

        $insert2 = mysqli_query($conn, "INSERT INTO custmaster (CustCode,CustName,CustAddr1,CustAddr2,CustCity,CustContact,CustTelp,WHCode,Cust_Province_Id) VALUES ('$custcode','$custname','$addr1','$addr2','$custcity','$home','$mobile','$idwh1','$custprovinsi')");
        if ($insert2) {
    ?>
          <script type="text/javascript">
            location = "#tabs-2";
          </script>
        <?php
        } // end if insert
      } // end if cek nilai
      else {
        ?>
        <script type="text/javascript">
          alert("Pastikan inputan anda benar, Cust Code, CustName dan MD tidak  Boleh Kosong !");
          //  self.close();
          location = "#tabs-2";
        </script>
        <?php
      } // end else cek nilai
      unset($_SESSION['sts']);
    } // end if $totable
    else {
      if (strlen($custcode) > 0 && strlen($custname) > 0 && strlen($idwh1) > 0) {
        $update2 = mysqli_query($conn, "UPDATE custmaster SET CustCode='$custcode',CustName='$custname',CustAddr1='$addr1',CustAddr2='$addr2',CustCity='$custcity',CustContact='$home',CustTelp='$mobile',WHCode='$idwh1',Cust_Province_Id='$custprovinsi' WHERE CustCode='$custcode'");
        if ($update2) {
        ?>
          <script type="text/javascript">
            location = "#tabs-2";
          </script>
        <?php
        } // end if insert
      } // end cek nilai
      else {
        ?>
        <script type="text/javascript">
          window.location = "index.php?page=maintenance&#tabs-2";
          alert("Pastikan inputan anda benar, Cust Code, CustName dan MD tidak  Boleh Kosong !");
          location = "#tabs-2";
          //  self.close();
          // window.location = window.opener.location.reload();
        </script>
  <?php
      } // end else cek nilai
    }
  }
  ?>


  <form method="post" name="customer">
    <div id="buttonmenu">
      <div id="colmenu">
        <input type="submit" name="msave2" class="imgClassI" value="" title="save">
      </div>
      <!--
<div id="colmenu">
<input type="submit" name="medit1" class="imgClassE" value="" title="Edit">
</div>
-->
    </div>
    <div id="entry">
      <?php if ($update2) { ?>
        <div class="alert-box success"><span>success: </span>Kode Customer <?= $custcode ?> berhasil di update</div>
      <?php } else if ($insert2) { ?>
        <div class="alert-box success"><span>success: </span>Kode Customer <?= $custcode ?> berhasil di tambahkan</div>
      <?php } ?>
      <table width="625" height="341" border="0">
        <tr>
          <td width="226">Cust. Code </td>
          <td width="10">:</td>
          <td width="382"><input type="text" style="color:#333333;" name="custcode2" <?php if ($_SESSION['sts'] <> "EDIT") {
                                                                                        echo "disabled='disabled'";
                                                                                      } else {
                                                                                        echo "readonly='yes'";
                                                                                      } ?> value="<?= $custcode ?>" size="25" maxlength="8" placeholder="Customer Code"> <input type="hidden" style="color:#333333;" name="custcodehidden" value="<?= $custcode ?>" size="25" maxlength="8"> <a href="javascript:void(0)" onClick="window.open('popup_customer.php?s=e_cust','mypopup','location=0,toolbar=0,width=600,height=650, scrollbars=yes')"><img src="pic/Find.png" title="Find"></a> </td>
        </tr>
        <tr>
          <td width="226">Cust. Name </td>
          <td width="10">:</td>
          <td width="382"><input type="text" value="<?= $custnamex ?>" name="custname2" size="25" maxlength="50"></td>
        </tr>
        <tr>
          <td>Cust. City</td>
          <td>:</td>
          <td><input type="text" value="<?= $custcity ?>" name="custcity2" size="25" maxlength="50"></td>
        </tr>
        <tr>
          <td>Cust. Province</td>
          <td>:</td>
          <td><select name="custprovinsi2" id="provinsi">
              <option value="">- Province -</option>

              <!-- looping data provinsi -->
              <?php
              $sel_prov = "select * from province order by province";
              $q = mysqli_query($conn, $sel_prov);
              while ($data_prov = mysqli_fetch_array($q)) {

              ?>
                <option <?php if ($custprovinsi == $data_prov['id']) {
                          echo "selected='selected'";
                        }  ?> value="<?php echo $data_prov["id"] ?>"><?php echo $data_prov["Province"] ?></option>

              <?php
              }
              ?>
            </select></td>
        </tr>

        <tr>
          <td valign="top">Cust. Address </td>
          <td valign="top">:</td>
          <td><textarea name="addrx12" rows="4" cols="30"><?= $addr1 ?></textarea></td>
        </tr>
        <tr>
          <td>Cust. Telp </td>
          <td>:</td>
          <td><input type="text" name="mobile2" size="25" value="<?= $mobile ?>" maxlength="50"></td>
        </tr>
        <tr>
          <td>Contact Name </td>
          <td>:</td>
          <td><input type="text" name="home2" value="<?= $home ?>" size="25" maxlength="50"></td>
        </tr>
        <tr>
          <td>MD Name </td>
          <td>:</td>
          <td><input type="text" readonly="yes" name="desc2" value="<?= $whname ?>" size="25" maxlength="50"> <input type="hidden" name="idwh2" value="<?= $codewh ?>" size="20"><? if ($_SESSION['Level'] == 1) { ?> <a href="javascript:void(0)" onClick="window.open('popup_whcode.php?s=cust','mypopup','location=0,toolbar=0,width=600,height=650, scrollbars=yes')"><? if ($_SESSION['sts'] <> "EDIT") { ?> <img src="pic/Find.png" title="Find"></a> <? } ?> <? } ?></td>
        </tr>
        <tr>
          <td>MD City </td>
          <td>:</td>
          <td><input type="text" readonly="yes" name="mdcity2" size="25" value="<?= $whcity ?>" maxlength="50"></td>
        </tr>
      </table>
    </div>
  </form>
</body>

</html>