<html xmlns="http://www.w3.org/1999/xhtml">

<head>

  <style type="text/css">
    #content {
      width: 900px;
      margin: 0 auto;
      font-family: Arial, Helvetica, sans-serif;
    }

    .page {
      float: right;
      margin: 0;
      padding: 0;
    }

    .page li {
      list-style: none;
      display: inline-block;
    }

    .page li a,
    .current {
      display: block;
      padding: 5px;
      text-decoration: none;
      color: #8A8A8A;
    }

    .current {
      font-weight: bold;
      color: #000;
    }

    .button {
      margin: auto;
      width: 50px;
      padding: 5px 15px;
      text-decoration: none;
      background: #FFFFFF;
      color: #F3F3F3;
      font-size: 13PX;
      margin: 0 4PX;
      display: block;
      float: left;
      border: solid 1px #666666;
      border-bottom-right-radius: 10px;
      border-top-right-radius: 10px;
      border-bottom-left-radius: 10px;
      border-top-left-radius: 10px;
    }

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
  </style>


</head>

<body>
  <?php
  if (isset($_POST['reset'])) {
    unset($_SESSION['find']);
  }

  if (isset($_POST['find'])) {
    $_SESSION['find'] = trim(strtoupper($_POST['trnsearch']));
  } else {
    $_SESSION['find'] = '';
  }
  ?>
  <form method="post" name="reprint">
    <table width="465" border="0">
      <tr>
        <td width="93">Trn # </td>
        <td width="12">:</td>
        <td width="198"><input type="" name="trnsearch" size="25" value="<?= $_SESSION['find'] ?>" placeholder="No Transaksi"></td>
        <td width="144"><input type="submit" name="find" value="find"> <input type="submit" name="reset" value="Select all"></td>
      </tr>
    </table>

    <hr>
    <div id="content">


      <?php
      //$query1=mysql_connect("localhost","root","");
      //mysql_select_db("freeze_demo",$query1);

      $start = 0;
      $limit = 10;

      if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $start = ($id - 1) * $limit;
      } else {
        $id = 1;
      }
      $query = mysqli_query($conn, "select TrnDate,StkTrnNum,stktransactions.WHCode,stktransactions.CustCode,stktransactions.CustName from stktransactions 
inner join custmaster on stktransactions.CustCode=custmaster.CustCode
WHERE TrnType='I' and StkTrnNum LIKE '%$_SESSION[find]%' ORDER BY StkTrnNum DESC LIMIT $start, $limit");
      ?>
      <font size="-4">Page : <?= $id ?></font>
      <table width="795" border="0" class="simple-style">
        <tr>
          <th width="187" scope="col">Trn No </th>
          <th width="113" scope="col">Customer</th>
          <th width="336" scope="col">Cust. Name </th>
          <th width="94" scope="col">Action</th>
        </tr>
        <?php
        $no = 1;
        while ($query2 = mysqli_fetch_array($query)) {
        ?>
          <tr>
            <td><?= $query2['StkTrnNum'] ?></td>
            <td><?= $query2['CustCode'] ?></td>
            <td><?= $query2['CustName'] ?></td>
            <td><a href="javascript:void(0)" onClick="window.open('printsj.php?ndx=<?= $query2['StkTrnNum'] ?>','mypopup','location=0,toolbar=0,width=650,height=650, scrollbars=yes')">Reprint </a> / <a href="javascript:void(0)" onClick="window.open('printsj2.php?ndx=<?= $query2['StkTrnNum'] ?>','mypopup','location=0,toolbar=0,width=650,height=650, scrollbars=yes')">Reprint 2 </a> </td>
          </tr>
        <?php $no++;
        } ?>
      </table>

      <p></p>
      <?php

      $rows = mysqli_num_rows(mysqli_query($conn, "select * from stktransactions where TrnType='I'"));
      $total = ceil($rows / $limit);

      if ($id > 1) {
        echo "<a href='index.php?page=print&id=" . ($id - 1) . "' class='button'>&laquo; PREV</a>";
      }
      if ($id != $total) {
        echo "<a href='index.php?page=print&id=" . ($id + 1) . "' class='button'>NEXT &raquo;</a>";
      }
      ?>
    </div>
  </form>
</body>

</html>