<?php session_start(); ?>
<html>

<head>
  <title>Data Tipe Barang</title>
  <style type="text/css">
    table[border="1"] {
      border-collapse: collapse;
      font: normal normal 11px Trebuchet, "Trebuchet MS", Arial, Sans-Serif;
      color: #3366CC;
    }

    table[border="1"] tr {
      background: #E1D4C1;
      overflow: auto;
    }

    table[border="1"] th,
    table[border="1"] td {
      vertical-align: top;
      padding: 5px 15px;
      border: 1px solid #fff;
    }

    table[border="1"] td:nth-child(odd) {
      background: #F5EDE3;
    }

    table[border="1"] th {
      background: #333333;
      color: #FFFFFF;
      font-weight: bold;
    }
  </style>
</head>

<body>
  <?php if ($_GET['s'] == "r") { ?>
    <script language="javascript">
      function Reseller(cuscode, cusname, box, pcs, factor, size, kw, shade, bin) {

        var cuscodex = cuscode.replace(/_/g, " ");
        var cusnamex = cusname.replace(/_/g, " ");


        window.opener.document.receipt.Rscode.value = cuscodex;
        window.opener.document.receipt.Rdesc.value = cusnamex;
        window.opener.document.receipt.uombox.value = box;
        window.opener.document.receipt.uompcs.value = pcs;
        window.opener.document.receipt.uomfact.value = factor;
        window.opener.document.receipt.Rlot.value = shade;
        window.opener.document.receipt.Rbin.value = bin;

        self.close();

      }
    </script>

  <?php } else if ($_GET['s'] == "i") { ?>
    <script language="javascript">
      function Reseller(cuscode, cusname, box, pcs, factor, size, kw, shade, bin) {

        var cuscodex = cuscode.replace(/_/g, " ");
        var cusnamex = cusname.replace(/_/g, " ");
        var shadex = shade.replace(/_/g, " ");
        var binx = bin.replace(/_/g, " ");
        window.opener.document.issued.Iscode.value = cuscodex;
        window.opener.document.issued.Idesc.value = cusnamex;
        window.opener.document.issued.uombox.value = box;
        window.opener.document.issued.uompcs.value = pcs;
        window.opener.document.issued.uomfact.value = factor;
        window.opener.document.issued.Ilot.value = shadex;
        window.opener.document.issued.Ibin.value = binx;
        self.close();

      }
    </script>
  <?php } else if ($_GET['s'] == "a") { ?>
    <script language="javascript">
      function Reseller(cuscode, cusname, box, pcs, factor, size, kw, shade, bin) {

        var cuscodex = cuscode.replace(/_/g, " ");
        var cusnamex = cusname.replace(/_/g, " ");
        var shadex = shade.replace(/_/g, " ");
        var binx = bin.replace(/_/g, " ");
        window.opener.document.adj.Ascode.value = cuscode;
        window.opener.document.adj.Adesc.value = cusnamex;
        window.opener.document.adj.uombox.value = box;
        window.opener.document.adj.uompcs.value = pcs;
        window.opener.document.adj.uomfact.value = factor;
        window.opener.document.adj.Alot.value = shadex;
        window.opener.document.adj.Abin.value = binx;
        self.close();

      }
    </script>
  <?php } else if ($_GET['s'] == "m") { ?>
    <script language="javascript">
      function Reseller(cuscode, cusname, box, pcs, factor, size, kw, shade, bin) {
        var cuscodex = cuscode.replace(/_/g, " ");
        var cusnamex = cusname.replace(/_/g, " ");

        window.opener.document.inventory.stockcode4.value = cuscodex;
        window.opener.document.inventory.descr4.value = cusnamex;
        window.opener.document.inventory.stockuom4.value = box;
        window.opener.document.inventory.altuom4.value = pcs;
        window.opener.document.inventory.uomfact4.value = factor * 1;

        window.opener.document.inventory.size4.value = size;
        window.opener.document.inventory.kw4.value = kw;
        self.close();

      }
    </script>
  <?php } ?>
  <?php
  //$objConnect = mysqli_connect("192.168.10.10\LNFP3","sa","in9-ter(_ac9-_sa") or die("Error Connect to Database");
  //$objDB = mysqli_select_db("APWoktober2008");

  include "connection/connect.php";

  $_SESSION['cari1'] = "";
  $_SESSION['size1'] = "";
  $sesicari1 = "";

  if (isset($_POST['tamcar'])) {
    $search = $_POST['cari'];
    //$kwsize = $_POST['carsize'];
    $kwsize = "";
    $_SESSION['cari1'] = $search;
    $_SESSION['size1'] = $kwsize;
    $sesicari1 = strtoupper($_SESSION['cari1']);
    $sesisize = strtoupper($_SESSION['size1']);
  }
  if (isset($_POST['tamall'])) {
    unset($_SESSION['cari1']);
    unset($_SESSION['size1']);
  }
  
  $strSQL = "Select * from stockmaster left outer join inventory on stockmaster.StockCode = inventory.StockCode where StkDescription LIKE '%$sesicari1%' ORDER BY StkDescription";
  $objQuery = mysqli_query($conn, $strSQL) or die(" Error Query [" . $strSQL . "]");
  $Num_Rows = mysqli_num_rows($objQuery);

  $Per_Page = 300;   // Per Page

  if (isset($_GET['Page'])) {
    $Page = $_GET["Page"];
  } else {
    $Page = 1;
  }

  $Prev_Page = $Page - 1;
  $Next_Page = $Page + 1;

  $Page_Start = (($Per_Page * $Page) - $Per_Page);
  if ($Num_Rows <= $Per_Page) {
    $Num_Pages = 1;
  } else if (($Num_Rows % $Per_Page) == 0) {
    $Num_Pages = ($Num_Rows / $Per_Page);
  } else {
    $Num_Pages = ($Num_Rows / $Per_Page) + 1;
    $Num_Pages = (int)$Num_Pages;
  }
  $Page_End = $Per_Page * $Page;
  if ($Page_End > $Num_Rows) {
    $Page_End = $Num_Rows;
  }

  ?>
  <form name="deptcar" method="post">

    <table width="538" border="0">
      <tr>
        <td width="74">Desc</td>
        <td width="8">:</td>
        <td width="434"><input type="text" value="<?= $sesicari1 ?>" name="cari" style="text-transform:uppercase;" size="30" maxlength="30"> <input type="submit" name="tamcar" value="Search " /> <input type="submit" name="tamall" value="See All " /></td>
      </tr>
    </table>
    <table width="609" border="1">
      <tr>
        <th width="90"> StockCode </th>
        <th width="112"> Description </th>
        <th width="69"> Shade </th>
        <th width="55"> Bin </th>
        <th width="66"> Size </th>
        <th width="49"> KW </th>
        <th width="58"> Box </th>
        <th width="58"> Pcs </th>
      </tr>
      <?php
      for ($i = $Page_Start; $i < $Page_End; $i++) {

        mysqli_data_seek($objQuery, $i); // pindah pointer ke baris ke-$i
        $row = mysqli_fetch_assoc($objQuery);

        $StockCode = trim($row["StockCode"] ?? '');
        $StkDescription = trim($row["StkDescription"] ?? '');
        $StkSize = trim($row["StkSize"] ?? '');
        $StkKw = trim($row["StkKw"] ?? '');
        $Shade = trim($row["Shade"] ?? '');
        $Bin = trim($row["Bin"] ?? '');
        $Uom = trim($row["Uom"] ?? '');
        $AltUom = trim($row["AlternateUom"] ?? '');
        $QtyOnHand = (float) ($row["QtyOnHand"] ?? 0);
        $UomFactor = (float) ($row["UomFactor"] ?? 1);

        if ($UomFactor > 0) {
          $boxxx = floor($QtyOnHand / $UomFactor);
          $pcsxx = ($QtyOnHand % $UomFactor);
        } else {
          $boxxx = 0;
          $pcsxx = 0;
        }



        $StockCode1 = trim(str_replace(" ", "_", $StockCode));
        $StkDescription1 = trim(str_replace(" ", "_", $StkDescription));
        $StkSize1 = trim(str_replace(" ", "_", $StkSize));
        $StkKw1 = trim(str_replace(" ", "_", $StkKw));
        $Uom1 = trim(str_replace(" ", "_", $Uom));
        $AltUom1 = trim(str_replace(" ", "_", $AltUom));
        $Shade1 = trim(str_replace(" ", "_", $Shade));
        $Bin1 = trim(str_replace(" ", "_", $Bin));

        $boxxx = floor($QtyOnHand / $UomFactor);
        $pcsxx = (($QtyOnHand / $UomFactor) - floor($QtyOnHand / $UomFactor)) * $UomFactor;
        $qtyall = $boxxx + $pcsxx;
      ?>
        <tr>
          <td><?php if ($_GET['s'] == "i" && $qtyall > 0) {
                echo "<A HREF=javascript:Reseller('$StockCode1','$StkDescription1','$Uom1','$AltUom1','$UomFactor','$StkSize1','$StkKw1','$Shade1','$Bin1') />$StockCode";
              } else if ($_GET['s'] == "i" && $qtyall <= 0) {
                echo "$StockCode";
              } else {
                echo "<A HREF=javascript:Reseller('$StockCode1','$StkDescription1','$Uom1','$AltUom1','$UomFactor','$StkSize1','$StkKw1','$Shade1','$Bin1') />$StockCode";
              } ?></td>
          <td><?= $StkDescription ?></td>
          <td><?= $Shade ?></td>
          <td><?= $Bin ?></td>
          <td><?= $StkSize ?></td>
          <td><?= $StkKw ?></td>
          <td><?= floor($QtyOnHand / $UomFactor); ?></td>
          <td><?php $pcss = (($QtyOnHand / $UomFactor) - floor($QtyOnHand / $UomFactor)) * $UomFactor;
              echo "$pcss"; ?></td>
        </tr>
      <?php
      }
      ?>
    </table>

    <br>
    Total <?= $Num_Rows; ?> Record(s) - <?= $Num_Pages; ?> Page(s)
    <?php
    if ($Prev_Page) {
      echo " <a href='$_SERVER[SCRIPT_NAME]?Page=$Prev_Page'><< Back</a> ";
    }

    for ($i = 1; $i <= $Num_Pages; $i++) {
      if ($i != $Page) {
        $page = "[ <a href='$_SERVER[SCRIPT_NAME]?Page=$i'>$i</a> ]";
      } else {
        $page = "<b> $i </b>";
      }
    }
    if ($Page != $Num_Pages) {
      echo " <a href ='$_SERVER[SCRIPT_NAME]?Page=$Next_Page'>Next>></a> ";
    }
    ?>
  </form>
</body>

</html>