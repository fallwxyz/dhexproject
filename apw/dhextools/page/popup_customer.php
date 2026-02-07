<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Pilih Data</title>

  <style>
    * {
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, sans-serif;
      padding: 16px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 12px;
    }

    th,
    td {
      border: 1px solid #ddd;
      padding: 8px;
    }

    th {
      background: #f4f4f4;
    }

    tr {
      cursor: pointer;
    }

    tr:hover {
      background: #e9f3ff;
    }

    form {
      display: flex;
      width: 300px;
      margin-bottom: 10px;
      gap: 5px;
    }

    form input {
      width: 150px;
      height: 23px;
    }
  </style>
</head>
<?php
$query = $conf->query("SELECT * FROM custmaster");
if (isset($_POST['search'])) {
  $query = $conf->query("SELECT * FROM custmaster WHERE CustName LIKE '%$_POST[query]%'");
}
if (isset($_POST['all'])) {
  $query = $conf->query("SELECT * FROM custmaster");
}
?>

<body>
  <h3>Pilih Data</h3>
  <form method="post">
    <input type="text" name="query" placeholder="Cust. Name">
    <button type="submit" name="search">Search</button>
    <button type="submit" name="all">See All</button>
  </form>
  <table id="dataTable">
    <thead>
      <tr>
        <th>Cust Code</th>
        <th>Cust. Name</th>
        <th>Cust Address</th>
        <th>Cust Address 2</th>
        <th>City</th>
        <th>Province</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $query->fetch_object()) { ?>
        <tr>
          <td>
            <a href="javascript:void(0)"
              onclick="selectCustomer(
               '<?= $row->CustCode ?>',
               '<?= addslashes($row->CustName) ?>'
           )">
              <?= $row->CustCode ?>
            </a>
          </td>
          <td><?= $row->CustName ?></td>
          <td><?= $row->CustAddr1 ?></td>
          <td><?= $row->CustAddr2 ?></td>
          <td><?= $row->CustCity ?></td>
          <td>
            <?php
            $province = $row->Cust_Province_Id;
            $querys = $conf->query("SELECT * FROM province WHERE id = '$province'");
            $rows = $querys->fetch_object();
            echo $rows->Province;
            ?>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
  <script>
    function selectCustomer(custCode, custName) {
      window.opener.postMessage({
        type: "customer",
        custCode: custCode,
        custName: custName
      }, "*");

      window.close();
    }
  </script>
</body>

</html>