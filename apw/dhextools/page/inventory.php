<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warehouse</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="assets/styles/main.css">
    <link rel="stylesheet" href="assets/styles/animation.css">
    <link rel="stylesheet" href="assets/styles/component.css">

    <link rel="stylesheet" href="../assets/styles/main.css">
    <link rel="stylesheet" href="../assets/styles/animation.css">
    <link rel="stylesheet" href="../assets/styles/component.css">
</head>

<style>
    .page {
        width: 100%;
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: center;
    }

    .page a {
        padding: 5px 10px;
        border: 1px solid #000;
        text-decoration: none;
    }

    .page span {
        padding: 5px 10px;
        color: #999;
        border: 1px solid #ccc;
    }
</style>

<body>
    <?php
    include "header.php";
    ?>
    <main>
        <div class="table_customer">
            <form method="post">
                <div class="inputs">
                    <input type="text" name="query" placeholder="Description...">
                    <button type="submit" name="search">Search</button>
                </div>
                <div class="new">
                    <a href="<?= $host . "master/create?code=create" ?>">Create New</a>
                </div>
            </form>
            <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100">
                <table class="table">
                    <!-- head -->
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Code</th>
                            <th>Description</th>
                            <th>Shade</th>
                            <th>Bin</th>
                            <th>Size</th>
                            <th>KW</th>
                            <th>Box</th>
                            <th>Pcs</th>
                            <th align="center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $limit = 10; // jumlah data per halaman
                        $page  = isset($_GET['part']) ? (int)$_GET['part'] : 1;
                        $page  = ($page < 1) ? 1 : $page;
                        $start = ($page - 1) * $limit;
                        if (isset($_POST['search']) && !empty($_POST['query'])) {

                            $q = mysqli_real_escape_string($conf, $_POST['query']);

                            $sql = "SELECT * FROM stockmaster LEFT OUTER JOIN inventory
                                ON stockmaster.StockCode = inventory.StockCode WHERE stockmaster.StkDescription LIKE '%$q%'
                                LIMIT $start, $limit";

                            // hitung total data search
                            $countSql = "SELECT COUNT(*) as total FROM stockmaster LEFT OUTER JOIN inventory
                                ON stockmaster.StockCode = inventory.StockCode WHERE stockmaster.StkDescription LIKE '%$q%'";
                        } else {

                            $sql = "SELECT * FROM stockmaster LEFT OUTER JOIN inventory
                                ON stockmaster.StockCode = inventory.StockCode
                                ORDER BY stockmaster.StkDescription DESC
                                LIMIT $start, $limit";

                            // hitung total data normal
                            $countSql = "SELECT COUNT(*) as total FROM stockmaster LEFT OUTER JOIN inventory
                                ON stockmaster.StockCode = inventory.StockCode
                                ORDER BY stockmaster.StkDescription DESC";
                        }

                        $query = $conf->query($sql);
                        $totalData = $conf->query($countSql)->fetch_assoc()['total'];
                        $totalPage = ceil($totalData / $limit);
                        $no = ($page - 1) * $limit + 1;
                        while ($rows = $query->fetch_object()) {
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $rows->StockCode ?></td>
                                <td><?= $rows->StkDescription ?></td>
                                <td><?= $rows->Shade ?></td>
                                <td><?= $rows->Bin ?></td>
                                <td><?= $rows->StkSize ?></td>
                                <td><?= $rows->StkKw ?></td>
                                <td><?= floor($rows->QtyOnHand / $rows->UomFactor); ?></td>
                                <td>
                                    <?php
                                    $pcss = (($rows->QtyOnHand / $rows->UomFactor)
                                        - floor($rows->QtyOnHand / $rows->UomFactor))
                                        * $rows->UomFactor;
                                    echo $pcss;
                                    ?>
                                </td>
                                <td align="center">
                                    <div style="display: flex;gap:5px;">
                                        <a href="<?= $host . "inventory/edit?code=" . $rows->CustCode ?>" id="edit">Edit</a>
                                    </div>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
                <div class="page">
                    <?php if ($page > 1): ?>
                        <a href="?part=<?= $page - 1 ?>">Prev</a>
                    <?php else: ?>
                        <span>Prev</span>
                    <?php endif; ?>

                    <p>Page <?= $page ?></p>

                    <?php if ($page < $totalPage): ?>
                        <a href="?part=<?= $page + 1 ?>">Next</a>
                    <?php else: ?>
                        <span>Next</span>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </main>
    <footer class="footer sm:footer-horizontal footer-center bg-base-300 text-base-content p-4">
        <aside>
            <p>Copyright © 2026 - All right reserved by MainDHEX</p>
        </aside>
    </footer>
    <script src="../../assets/js/autoClose.js"></script>
</body>

</html>