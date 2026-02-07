<?php 
$exclude = [
    '.', '..',
    'dhextools',
    '$RECYCLE.BIN',
    'System Volume Information'
];
$root = $_SERVER['DOCUMENT_ROOT']; // root project
$data = [];

foreach(scandir($root) as $folder){

    if(in_array($folder, $exclude)) continue;

    $fullPath = $root . '/' . $folder;

    if(is_dir($fullPath)){
        $data[] = [
            'name'    => $folder,
            'created' => date('d/m/Y H:i', filectime($fullPath)),
            'updated' => date('d/m/Y H:i', filemtime($fullPath))
        ];
    }
}

if(isset($_GET['trash'])){
    $filename = htmlspecialchars($_GET['trash']);
    $delete = moveFolderToTrash($filename);
    // $delete = restoreFolder('kontol2_1769277579');
    
    if(!$delete){
        echo "<script>alert('ERROR: Unable to delete folder')</script>";
    }
    echo "<script>location.href='/'</script>";
    exit;
}

if(isset($_SESSION['db_config'])){
    $qdb = db()->query("SHOW DATABASES");
    $rowsdb = $qdb->fetch_array();
    $countdb = count($rowsdb);
}
else{
    $countdb = "<span>-No Access-</span><br>
    <a id='signin' href='/authentication?url=/'>signin 
    <i class='fa-solid fa-arrow-right'></i></a>";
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
            <a href='/folder/create' class="create">Create New</a>
        </div>
    </div>

    <div class="main">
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
                <p><?= $countdb ?></p>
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
            <p>Root Folder</p>
            <form method="post">
                <input type="text" placeholder="search" id="searchFolder" placeholder="Cari folder..."
                    autocomplete="off">
                <button type="submit" name="search"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        </div>
        <table class="table">
            <!-- head -->
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th align="center">Created</th>
                    <th align="center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($data)): $no=1; foreach($data as $row): ?>
                <tr>
                    <th><?= $no++ ?></th>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td class="created-cell" align="center">
                        <?= $row['created'] ?>
                        <div class="created-popup">
                            <div><strong>Created</strong>: <?= $row['created'] ?></div>
                            <div><strong>Updated</strong>: <?= $row['updated'] ?></div>
                        </div>
                    </td>
                    <td align="center">
                        <div class="menus">
                            <a href="/view/<?= $row['name'] ?>" id="eye"><i class="fa-solid fa-eye"></i></a>
                            <a href="/folder/rename?rename=<?= $row['name'] ?>" id="pen"><i
                                    class="fa-solid fa-pen"></i></a>
                            <a href="?trash=<?= htmlspecialchars($row['name']) ?>" id="trash">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr>
                    <td colspan="4" style="text-align:center">There are no folders here.</td>
                </tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>
    </div>

    <script>
    document.querySelectorAll('.created-cell').forEach(cell => {
        cell.addEventListener('click', e => {
            e.stopPropagation();
            cell.classList.toggle('active');
        });
    });

    // klik di luar → popup nutup
    document.addEventListener('click', () => {
        document.querySelectorAll('.created-cell')
            .forEach(cell => cell.classList.remove('active'));
    });
    </script>

    <script>
    const input = document.getElementById('searchFolder');
    let timer = null;

    input.addEventListener('keyup', function() {
        clearTimeout(timer);

        timer = setTimeout(() => {
            fetch('dhextools/search.php?q=' + encodeURIComponent(this.value))
                .then(res => res.json())
                .then(data => renderTable(data));
        }, 300);
    });

    function renderTable(data) {
        let tbody = document.querySelector('tbody');
        tbody.innerHTML = '';

        if (data.length === 0) {
            tbody.innerHTML = `<tr><td colspan="4" align="center">Folder not found.</td></tr>`;
            return;
        }

        data.forEach((row, i) => {
            tbody.innerHTML += `
                <tr>
                    <th>${i + 1}</th>
                    <td>${row.name}</td>
                    <td class="created-cell" align="center">
                        ${row.created}
                        <div class="created-popup">
                            <div><strong>Created</strong>: ${row.created}</div>
                            <div><strong>Updated</strong>: ${row.updated}</div>
                        </div>
                    </td>
                    <td align="center">
                        <div class="menus">
                            <a href="/view/${row.name}" id="eye"><i class="fa-solid fa-eye"></i></a>
                            <a href="/folder/rename?rename=${row.name}" id="pen"><i class="fa-solid fa-pen"></i></a>
                            <a href="/?trash=${row.name}" id="trash">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            `;
        });
    }
    </script>

    <footer class="footer sm:footer-horizontal footer-center text-base-content p-4">
        <aside>
            <p>Copyright © 2026 - All right reserved by MainDHEX | V1.0</p>
        </aside>
    </footer>

</body>

</html>