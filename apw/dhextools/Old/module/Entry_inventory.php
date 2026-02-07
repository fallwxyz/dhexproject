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
  <?php




  if (isset($_POST['msave4'])) {

    $stockcode4x = trim(strtoupper($_POST['stockcode4']));
    $stockcode4 = trim(str_replace("_", " ", $stockcode4x));
    $descr4x = trim(strtoupper($_POST['descr4']));
    $descr4 = trim(str_replace("_", " ", $descr4x));
    $size4x = trim(strtoupper($_POST['size4']));
    $size4 = trim(str_replace("_", " ", $size4x));
    $kw4x = trim(strtoupper($_POST['kw4']));
    $kw4 = trim(str_replace("_", " ", $kw4x));
    $stockuom4x = trim(strtoupper($_POST['stockuom4']));
    $stockuom4 = trim(str_replace("_", " ", $stockuom4x));
    $altuom4x = trim(strtoupper($_POST['altuom4']));
    $altuom4 = trim(str_replace("_", " ", $altuom4x));
    $uomfact4x = trim(strtoupper($_POST['uomfact4']));
    $uomfact4 = trim(str_replace("_", " ", $uomfact4x));
    //cek data 
    $ceksql = mysqli_query($conn, "Select * from stockmaster where StockCode='$stockcode4' group by StockCode");
    $queryrow = mysqli_num_rows($ceksql);
    $tottable2 = trim($queryrow);
    //end cek data
    if ($tottable2 <= 0) {
      if (strlen($stockcode4) > 0 && strlen($descr4) > 0 && strlen($size4) > 0 && strlen($kw4) > 0 && strlen($stockuom4) > 0 && strlen($altuom4) > 0 && strlen($uomfact4) > 0) {

        $insert4 = mysqli_query($conn, "INSERT INTO stockmaster (StockCode,StkDescription,StkSize,StkKw,Uom,AlternateUom,UomFactor) VALUES ('$stockcode4','$descr4','$size4','$kw4','$stockuom4','$altuom4','$uomfact4')");
        if ($insert4) {
  ?>
          <script type="text/javascript">
            location = "#tabs-4";
          </script>
        <?php
        } // end if insert
      } // end if cek nilai
      else {


        ?>
        <script type="text/javascript">
          alert("Pastikan inputan anda benar , Semua Field Harus terisi");
          //  self.close();
          window.location = "#tabs-4";
        </script>
      <?php
      } // end else cek nilai

    } else {
      $update4 = mysqli_query($conn, "UPDATE stockmaster SET StockCode='$stockcode4',StkDescription='$descr4',StkSize='$size4',StkKw='$kw4',Uom='$stockuom4',AlternateUom='$altuom4',UomFactor='$uomfact4' WHERE StockCode='$stockcode4'");
      ?>
      <script type="text/javascript">
        window.location = "#tabs-4";
      </script>
  <?php
    } // end if $totable

  } // end post
  ?>


  <form method="post" name="inventory">
    <div id="buttonmenu">
      <div id="colmenu">
        <input type="submit" name="msave4" class="imgClassI" value="" title="save">
      </div>
      <!--
<div id="colmenu">
<input type="submit" name="meditX" class="imgClassE" value="" title="edit">
</div>
-->
    </div>
    <div id="entry">
      <?php if (isset($update4)) { ?>
        <div class="alert-box success"><span>success: </span>Stockcode <?= $stockcode4 ?> berhasil di update</div>
      <?php } else if (isset($insert4)) { ?>
        <div class="alert-box success"><span>success: </span>Stockcode <?= $stockcode4 ?> berhasil di tambahkan</div>
      <?php } ?>
      <table width="625" height="331" border="0">
        <tr>
          <td width="226" height="41">StockCode </td>
          <td width="10">:</td>
          <td width="382"><input type="text" name="stockcode4" size="25" maxlength="18"> <a href="javascript:void(0)" onClick="window.open('popup_stockcode.php?s=m','mypopup','location=0,toolbar=0,width=700,height=650, scrollbars=yes')"><img src="pic/Find.png" title="Find"></a> &nbsp;&nbsp; <?php if ($_SESSION['Level'] == 1 || $_SESSION['Level'] == 2) { ?><a href="javascript:void(0)" onClick="window.open('invmaster.php','mypopup','location=0,toolbar=0,width=700,height=650, scrollbars=yes')"> <img src="pic/syspro.png" border="0" width="16" title="Download from Syspro"></a><?php } ?></td>
          </td>
        </tr>
        <tr>
          <td width="226">Description</td>
          <td width="10">:</td>
          <td width="382"><input type="text" name="descr4" size="25" maxlength="50"> </td>
        </tr>
        <tr>
          <td width="226">Size</td>
          <td width="10">:</td>
          <td width="382"><input type="text" name="size4" size="25" maxlength="50"></td>
        </tr>
        <tr>
          <td>KW</td>
          <td>:</td>
          <td><input type="text" name="kw4" size="25" maxlength="50"></td>
        </tr>
        <tr>
          <td>StockUom</td>
          <td>:</td>
          <td><input type="text" name="stockuom4" size="25" maxlength="50"></td>
        </tr>
        <tr>
          <td>AlternateUom</td>
          <td>:</td>
          <td><input type="text" name="altuom4" size="25" maxlength="50"></td>
        </tr>
        <tr>
          <td>UomFactor</td>
          <td>:</td>
          <td><input type="text" name="uomfact4" size="25" maxlength="50"></td>
        </tr>
      </table>
    </div>
  </form>
</body>

</html>