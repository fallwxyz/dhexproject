<?php
session_start();
include "connection/connect.php";
$_SESSION['scodex'] = "";
?>
<html>

<head>
  <title>Customer</title>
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
  <?php if ($_SESSION['Level'] <> 1) {
    $whcode = trim($_SESSION['loginwhcode']);
  } else {
    $whcode = "";
  } ?>
  <?php if ($_GET['s'] == "cust") { ?>
    <script language="javascript">
      function Reseller(cuscode, cusname, custaddr, custcity, custcontact, custaddr2, custtelp, whcode) {

        var str = custaddr;
        var res = str.replace(/%/g, "\n");
        var addrx = res.replace(/_/g, " ");

        var cuscodex = cuscode.replace(/_/g, " ");
        var cusnamex = cusname.replace(/_/g, " ");
        var custcityx = custcity.replace(/_/g, " ");
        var custcontactx = custcontact.replace(/_/g, " ");
        var custtelpx = custtelp.replace(/_/g, " ");
        var whcodex = whcode.replace(/_/g, " ");


        window.opener.document.receipt.Rcustcode.value = cuscode;
        window.opener.document.receipt.Rcustname.value = cusname;
        window.opener.document.receipt.Rcustwhcode.value = whcode;

        self.close();

      }
    </script>

  <?php } else if ($_GET['s'] == "cust_i") { ?>

    <script language="javascript">
      function Reseller(cuscode, cusname, custaddr, custcity, custcontact, custaddr2, custtelp, whcode) {

        var str = custaddr;
        var res = str.replace(/%/g, "\n");
        var addrx = res.replace(/_/g, " ");

        var cuscodex = cuscode.replace(/_/g, " ");
        var cusnamex = cusname.replace(/_/g, " ");
        var custcityx = custcity.replace(/_/g, " ");
        var custcontactx = custcontact.replace(/_/g, " ");
        var custtelpx = custtelp.replace(/_/g, " ");
        var whcodex = whcode.replace(/_/g, " ");


        window.opener.document.issued.Icustcode.value = cuscodex;
        window.opener.document.issued.Icustname.value = cusnamex;
        window.opener.document.issued.Icustaddr.value = addrx;
        window.opener.document.issued.Icity.value = custcityx;
        window.opener.document.issued.Icontact.value = custcontactx;
        window.opener.document.issued.Itelp.value = custtelpx;
        window.opener.document.issued.custwhcodes.value = whcodex;

        self.close();

      }
    </script>


  <?php } else if ($_GET['s'] == "e_cust") {  ?>

    <script language="javascript">
      function Reseller(cuscode, cusname, custaddr, custcity, custcontact, custaddr2, custtelp, whcode, mddesc, mdcity, idprovince) {

        var str = custaddr;
        var res = str.replace(/%/g, "\n");
        var addrx = res.replace(/_/g, " ");

        var cuscodex = cuscode.replace(/_/g, " ");
        var cusnamex = cusname.replace(/_/g, " ");
        var custcityx = custcity.replace(/_/g, " ");
        var custcontactx = custcontact.replace(/_/g, " ");
        var custtelpx = custtelp.replace(/_/g, " ");
        var whcodex = whcode.replace(/_/g, " ");
        var mddescx = mddesc.replace(/_/g, " ");
        var mdcityx = mdcity.replace(/_/g, " ");
        var idprovincex = idprovince.replace(/_/g, " ");



        window.opener.document.customer.custcode2.value = cuscodex; //
        window.opener.document.customer.custcodehidden.value = cuscodex;
        window.opener.document.customer.custname2.value = cusnamex; //
        window.opener.document.customer.addrx12.value = addrx;
        window.opener.document.customer.custcity2.value = custcityx; //
        window.opener.document.customer.home2.value = custcontactx;
        window.opener.document.customer.mobile2.value = custtelpx;

        window.opener.document.customer.idwh2.value = whcodex;
        window.opener.document.customer.desc2.value = mddescx;
        window.opener.document.customer.mdcity2.value = mdcityx;
        // start opener for select name
        var selectedDis = window.opener.document.customer.custprovinsi2.value = idprovincex; //
        // end opener for select nama
        selectedDis.selected = true;
        //  window.location = window.opener.location.reload();
        self.close();

      }
    </script>

  <?php } ?>
  <?php
  // window.location = window.opener.location.reload();
  //$objConnect = mysqli_connect("192.168.10.10\LNFP3","sa","in9-ter(_ac9-_sa") or die("Error Connect to Database");
  //$objDB = mysqli_select_db("APWoktober2008");

  include "connection/secondconnection.php";

  $_SESSION['cari1'] = "";
  $_SESSION['size1'] = "";
  $sesicari1 = "";
  


  if (isset($_POST['tamall'])) {
    unset($_SESSION['cari1']);
    unset($_SESSION['size1']);
  }
  if (isset($_POST['tamcar'])) {
    $search = $_POST['cari'];
    //$kwsize = $_POST['carsize'];
    $kwsize = "";

    $_SESSION['cari1'] = $search;
    $_SESSION['size1'] = $kwsize;
    $sesicari1 = strtoupper($_SESSION['cari1']);
    $sesisize = strtoupper($_SESSION['size1']);
  }

  $fungs = $_SESSION['scodex'];
  $strSQL = "Select custmaster.CustCode,CustName,CustAddr1,CustAddr2,CustCity,CustContact,CustTelp,custmaster.WHCode,Cust_Province_Id,Province,WHDescription,WHCity from custmaster 
LEFT OUTER JOIN province ON custmaster.Cust_Province_Id=province.Id
LEFT OUTER JOIN whmaster on custmaster.WHCode=whmaster.WHCode
where CustName LIKE '%$_SESSION[cari1]%' and custmaster.WHCode LIKE '%$whcode' ORDER BY CustName
";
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
        <td width="74">Customer</td>
        <td width="8">:</td>
        <td width="434">
          <input type="text" value="<?= $sesicari1 ?>" name="cari" style="text-transform:uppercase;" size="30" maxlength="30">
          <input type="submit" name="tamcar" value="Search " />
          <input type="submit" name="tamall" value="See All " />
        </td>
      </tr>
    </table>
    <table width="609" border="1">
      <tr>
        <th width="59"> Cust Code </th>
        <th width="210"> Cust. Name </th>
        <th width="75"> Cust Address </th>
        <th width="75"> Cust Address 2 </th>
        <th width="75"> City </th>
        <th width="75"> Province </th>
      </tr>
      <?php





      for ($i = $Page_Start; $i < $Page_End; $i++) {

        mysqli_data_seek($objQuery, $i); // pindah pointer ke baris ke-$i
        $row = mysqli_fetch_assoc($objQuery);

        $CustCode   = trim($row['CustCode'] ?? '');
        $CustName   = trim($row['CustName'] ?? '');
        $CustAddr   = trim($row['CustAddr1'] ?? '');
        $CustAddr2  = trim($row['CustAddr2'] ?? '');
        $CustCity   = trim($row['CustCity'] ?? '');
        $Province   = trim($row['Province'] ?? '');
        $CustCont   = trim($row['CustContact'] ?? '');
        $CustTelp   = trim($row['CustTelp'] ?? '');
        $WHcode     = trim($row['WHCode'] ?? '');
        $WHDesc     = trim($row['WHDescription'] ?? '');
        $WHcity     = trim($row['WHCity'] ?? '');
        $idprovince = trim($row['Cust_Province_Id'] ?? '');

        // ===== kode lanjutan kamu tetap =====
        $CustCode1 = trim(str_replace(" ", "_", $CustCode));
        $CustName1 = trim(str_replace(" ", "_", $CustName));
        $CustAddrxx = trim(str_replace(" ", "_", $CustAddr));
        $CustAddr1 = trim(str_replace(PHP_EOL, "%", $CustAddrxx));
        $CustAddr2x = trim(str_replace(" ", "_", $CustAddr2));
        $CustCity1 = trim(str_replace(" ", "_", $CustCity));
        $Province1 = trim(str_replace(" ", "_", $Province));
        $CustCont1 = trim(str_replace(" ", "_", $CustCont));
        $CustTelp1 = trim(str_replace(" ", "_", $CustTelp));
        $idprovince = trim(str_replace(" ", "_", $idprovince));

        $WHcode1 = trim(str_replace(" ", "_", $WHcode));
        $WHDesc1 = trim(str_replace(" ", "_", $WHDesc));
        $WHcity1 = trim(str_replace(" ", "_", $WHcity));
      ?>
        <tr>
          <td><?php echo "<A HREF=javascript:Reseller('$CustCode1','$CustName1','$CustAddr1','$CustCity1','$CustCont1','$CustAddr2x','$CustTelp1','$WHcode1','$WHDesc1','$WHcity1','$idprovince') />$CustCode"; ?></td>
          <td><?= $CustName ?></td>
          <td><?= $CustAddr ?></td>
          <td><?= $CustAddr2 ?></td>
          <td><?= $CustCity ?></td>
          <td><?= $Province ?></td>
        </tr>
      <?php
      }
      ?>
    </table>

    <br>
    Total <?= $Num_Rows; ?> Record(s) - <?= $Num_Pages; ?>
    Page(s)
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