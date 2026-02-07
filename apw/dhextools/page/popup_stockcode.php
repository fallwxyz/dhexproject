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
$sesicari1 = "";
if (isset($_POST['search'])) {
    $sesicari1 = $_POST['query'];
}
if (isset($_POST['all'])) {
    $sesicari1 = "";
}
$query = $conf->query("SELECT * FROM stockmaster left outer join inventory on stockmaster.StockCode = inventory.StockCode where StkDescription LIKE '%$sesicari1%' ORDER BY StkDescription");
?>

<body>
    <h3>Pilih Data</h3>
    <form method="post">
        <input type="text" name="query" placeholder="Decription...">
        <button type="submit" name="search">Search</button>
        <button type="submit" name="all">See All</button>
    </form>
    <table id="dataTable">
        <thead>
            <tr>
                <th>StockCode</th>
                <th>Description</th>
                <th>Shade</th>
                <th>Bin</th>
                <th>Size</th>
                <th>KW</th>
                <th>Box</th>
                <th>Pcs</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $query->fetch_object()) { ?>
                <tr>
                    <td>
                        <a href="javascript:void(0)"
                            onclick="selectStock(
               '<?= $row->StockCode ?>',
               '<?= addslashes($row->StkDescription) ?>',
               '<?= addslashes($row->Shade) ?>',
               '<?= addslashes($row->Bin) ?>',
               '<?= addslashes((int)$row->UomFactor) ?>'
           )">
                            <?= $row->StockCode ?>
                        </a>
                    </td>
                    <td><?= $row->StkDescription ?></td>
                    <td><?= $row->Shade ?></td>
                    <td><?= $row->Bin ?></td>
                    <td><?= $row->StkSize ?></td>
                    <td><?= $row->StkKw ?></td>
                    <td><?= floor($row->QtyOnHand / $row->UomFactor); ?></td>
                    <td>
                        <?php
                        $pcss = (($row->QtyOnHand / $row->UomFactor)
                            - floor($row->QtyOnHand / $row->UomFactor))
                            * $row->UomFactor;
                        echo $pcss;
                        ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>

    </table>
    <script>
        function selectStock(stockCode, description, shade, bin, UomFactor) {
            window.opener.postMessage({
                type: "stock",
                StockCode: stockCode,
                Description: description,
                Shade: shade,
                Bin: bin,
                UomFactor: UomFactor
            }, "*");

            window.close();
        }
    </script>

</body>

</html>