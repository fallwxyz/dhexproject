<?php

if(!isset($_SESSION['db_config'])){
    header("Location: /authentication?url=/database");   
}
$conn = db();
if ($conn->connect_error) {
    die("Koneksi gagal");
}
$exclude = [
    'information_schema',
    'mysql',
    'performance_schema',
    'sys'
];

$result = $conn->query("SHOW DATABASES");
$rowsdb = $result->fetch_array();

$excludes = [
    '.',
    '..',
    'dhextools',
    '$RECYCLE.BIN',
    'System Volume Information'
];
$root = $_SERVER['DOCUMENT_ROOT']; // root project
$data = [];

foreach (scandir($root) as $folder) {

    if (in_array($folder, $excludes)) continue;

    $fullPath = $root . '/' . $folder;

    if (is_dir($fullPath)) {
        $data[] = [
            'name'    => $folder,
            'created' => date('d/m/Y H:i', filectime($fullPath)),
            'updated' => date('d/m/Y H:i', filemtime($fullPath))
        ];
    }
}

if(isset($_GET['trash'])){
    $delete = deleteDatabase($conn, htmlspecialchars($_GET['trash']));
    // $delete = restoreFolder('kontol2_1769277579');
    
    if($delete['status'] != true){
        echo "<script>alert('ERROR: Unable to delete database')</script>";
    }
    echo "<script>location.href='/database'</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/cc8eb8fa05.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="style.css">
    <title>DHEX Tools</title>
</head>

<body>
    <div class="navbar shadow-sm">
        <div class="navbar-start">
            <div class="dropdown">
                <div tabindex="0" role="button" class="btn btn-ghost btn-sm lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h8m-8 6h16" />
                    </svg>
                </div>
                <ul tabindex="-1"
                    class="menu menu-sm dropdown-content bg-base-100 rounded-box z-1 mt-3 w-52 p-2 shadow drop">
                    <li><a href='/'>Root Folder</a></li>
                    <li><a href='/folder/recycle'>Recycle Bin</a></li>
                    <li><a href="/database">Database</a></li>
                    <li><a href="/phpmyadmin">phpMyAdmin</a></li>
                </ul>
            </div>
            <a href="/" class="logo">
                <img src="../dhextools/images/dhex_logo_only.jpeg">
                <p>DHEX Tools</p>
            </a>
        </div>
        <div class="navbar-center hidden lg:flex">
            <ul class="menu menu-horizontal px-1 pc">
                <li><a href='/'>Root Folder</a></li>
                <li><a href='/folder/recycle'>Recycle Bin</a></li>
                <li><a href="/database">Database</a></li>
                <li><a href="/phpmyadmin">phpMyAdmin</a></li>
            </ul>
        </div>
        <div class="navbar-end">
            <a href='/database/create' class="create">Create New</a>
        </div>
    </div>

    <header>
        <div class="data">
            <div class="text">
                <p>Root Folder</p>
                <p><?= count($data) ?? 0 ?></p>
            </div>
            <img src="dhextools/images/folder.png">
        </div>
        <div class="data">
            <div class="text">
                <p>Database</p>
                <p><?= count($rowsdb) ?? 0 ?></p>
            </div>
            <img src="dhextools/images/database.png">
        </div>
        <div class="data">
            <div class="text">
                <p>phpMyAdmin</p>
                <p>-</p>
            </div>
            <img src="dhextools/images/phpmyadmin.png">
        </div>
    </header>

    <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100">
        <div class="header">
            <p>Database</p>
            <form method="post">
                <input type="text" placeholder="search" id="searchDb" placeholder="Cari database..." autocomplete="off">
                <button type="submit" name="search"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        </div>
        <table class="table">
            <!-- head -->
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th align="center">Action</th>
                </tr>
            </thead>
            <tbody id="dbTable">
    <?php
    $no = 1;
    $hasData = false;

    while ($row = $result->fetch_assoc()) {
        if (!in_array($row['Database'], $exclude)) {
            $hasData = true;
        ?>
            <tr class='db-row'>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['Database']) ?></td>
                <td align="center">
                    <div class="menus">
                        <a href="/phpmyadmin/index.php?route=/database/structure&db=<?= htmlspecialchars($row['Database']) ?>" id="eye"><i class="fa-solid fa-eye"></i></a>
                        <a href="/database/rename?rename=<?= htmlspecialchars($row['Database']) ?>" id="pen"><i class="fa-solid fa-pen"></i></a>
                        <a href="?trash=<?= htmlspecialchars($row['Database']) ?>" id="trash">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
        <?php
        }
    }

    if (!$hasData) {
        echo "<tr id='emptyDb'>";
        echo "<td colspan='3' style='text-align:center;color:#888;'>";
        echo "Empty database";
        echo "</td>";
        echo "</tr>";
    }
    ?>
    
    <!-- pesan search kosong -->
    <tr id="notFound" style="display:none;">
        <td colspan="3" style="text-align:center;color:#999;">
            Database not found
        </td>
    </tr>
</tbody>

        </table>
    </div>

    <script>
        const searchInput = document.getElementById('searchDb');
        const rows = document.querySelectorAll('.db-row');
        const notFoundRow = document.getElementById('notFound');

        searchInput.addEventListener('keyup', function() {
            const keyword = this.value.toLowerCase();
            let visibleCount = 0;

            rows.forEach(row => {
                const text = row.cells[1].textContent.toLowerCase();
                if (text.includes(keyword)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // tampilkan pesan jika hasil kosong
            notFoundRow.style.display = visibleCount === 0 ? '' : 'none';
        });
    </script>


</body>

</html>