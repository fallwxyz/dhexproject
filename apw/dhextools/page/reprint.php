<?php

$start = 0;
$limit = 10;

$limit = 10;
$page  = max(1, (int)($_GET['pages'] ?? 1));
$start = ($page - 1) * $limit;

$where = "WHERE stktransactions.TrnType = 'I'";

if (!empty($_POST['search'])) {
    $search = mysqli_real_escape_string($conf, $_POST['trnsearch']);
    $where .= " AND stktransactions.StkTrnNum LIKE '%$search%'";
}

$sql = "
    SELECT *
    FROM stktransactions
    INNER JOIN custmaster 
        ON stktransactions.CustCode = custmaster.CustCode
    $where
    ORDER BY stktransactions.StkTrnNum DESC
    LIMIT $start, $limit
";

$query = mysqli_query($conf, $sql);
?>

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
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
</head>

<body>
    <?php 
    include "header.php";
    ?>
    <main>
        <div class="reprint">
            <form method="post" class="head">
                <input type="text" name="trnsearch" placeholder="No Transaksi">
                <button type="submit" name="search"><img src="assets/images/glass.png"></button>
            </form>

            <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100">
                <table class="table">
                    <!-- head -->
                    <thead>
                        <tr>
                            <th>TRN No</th>
                            <th>Customer</th>
                            <th>Cust. Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = $query->fetch_object()) {
                        ?>
                            <tr>
                                <td><?= $row->StkTrnNum ?></td>
                                <td><?= $row->CustCode ?></td>
                                <td><?= $row->CustName ?></td>
                                <td>
                                    <a href="javascript:void(0)" onClick="window.open('<?= $host . 'print/1?ndx=' . $row->StkTrnNum ?>','mypopup','location=0,toolbar=0,width=650,height=650, scrollbars=yes')">Reprint </a>
                                    /
                                    <a href="javascript:void(0)" onClick="window.open('<?= $host . 'print/2?ndx=' . $row->StkTrnNum ?>','mypopup','location=0,toolbar=0,width=650,height=650, scrollbars=yes')">Reprint 2 </a>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                <?php
                $countSql = "
                    SELECT COUNT(*) AS total
                    FROM stktransactions
                    INNER JOIN custmaster 
                        ON stktransactions.CustCode = custmaster.CustCode
                    $where
                ";

                $countQuery = mysqli_query($conf, $countSql);
                $countData  = mysqli_fetch_assoc($countQuery);

                $totalData  = $countData['total'];
                $totalPage  = ceil($totalData / $limit);
                $prev = ($page > 1) ? "?pages=" . ($page - 1) : "";
                $next = ($page < $totalPage) ? "?pages=" . ($page + 1) : "";
                ?>

                <a href="<?= $prev ?>" class="hover-r-b <?= $prev == '' ? 'disabled' : '' ?>">
                    <span class="material-symbols-outlined">arrow_back</span>
                </a>

                <span><?= $page . ' / ' . $totalPage ?></span>

                <a href="<?= $next ?>" class="hover-l-b <?= $next == '' ? 'disabled' : '' ?>">
                    <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </div>
        </div>
    </main>

    <footer class="footer sm:footer-horizontal footer-center bg-base-300 text-base-content p-4">
        <aside>
            <p>Copyright © 2026 - All right reserved by MainDHEX</p>
        </aside>
    </footer>
    <script src="assets/js/dateTime.js"></script>
    <script src="assets/js/autoClose.js"></script>
</body>

</html>