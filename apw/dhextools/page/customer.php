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
                    <input type="text" name="query" placeholder="Code / Name / Telephone">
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
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Telephone</th>
                            <th>Address</th>
                            <th>City</th>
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

                            $sql = "SELECT * FROM custmaster 
                                WHERE CustCode = '$q'
                                   OR CustTelp = '$q'
                                   OR CustName LIKE '%$q%'
                                ORDER BY CustCode DESC
                                LIMIT $start, $limit";

                            // hitung total data search
                            $countSql = "SELECT COUNT(*) as total FROM custmaster 
                                     WHERE CustCode = '$q'
                                        OR CustTelp = '$q'
                                        OR CustName LIKE '%$q%'";
                        } else {

                            $sql = "SELECT * FROM custmaster 
                                ORDER BY CustCode DESC
                                LIMIT $start, $limit";

                            // hitung total data normal
                            $countSql = "SELECT COUNT(*) as total FROM custmaster";
                        }

                        $query = $conf->query($sql);
                        $totalData = $conf->query($countSql)->fetch_assoc()['total'];
                        $totalPage = ceil($totalData / $limit);
                        $no = ($page - 1) * $limit + 1;
                        while ($rows = $query->fetch_object()) {
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $rows->CustCode ?></td>
                                <td><?= $rows->CustName ?></td>
                                <td><?= $rows->CustContact ?></td>
                                <td><?= $rows->CustTelp ?></td>
                                <td><?= parseWord($rows->CustAddr1) . " " . parseWord($rows->CustAddr2 ?? '') ?></td>
                                <td>
                                    <?php 
                                        $prov = $conf->query("SELECT * FROM province WHERE id = '$rows->Cust_Province_Id'");
                                        $provs = $prov->fetch_object();
                                        echo $rows->CustCity . ", " . $provs->Province;
                                    ?>
                                </td>
                                <td align="center">
                                    <div style="display: flex;gap:5px;">
                                        <a href="<?= $host . "master/edit?code=" . $rows->CustCode ?>" id="edit">Edit</a>
                                        <a href="<?= $host . "master/delete?code=" . $rows->CustCode ?>" id="delete">Delete</a>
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