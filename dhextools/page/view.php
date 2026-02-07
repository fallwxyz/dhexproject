<?php 
    if(empty($path2) || $path2 == null){
        echo "<script>location.href='/'</script>";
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
            <a href='/folder/create' class="create">Create New</a>
        </div>
    </div>

    <div class="main" style="align-items: center;">
        <header id="view">
            <a href="vscode://file/<?= $dir ?>">VSCode</a>
            <a href="/<?= $path2 ?>">Website</a>
        </header>
    </div>

    <script>
        document.querySelectorAll('.created-cell').forEach(cell => {
            cell.addEventListener('click', e => {
                e.stopPropagation();
                cell.classList.toggle('active');
            });
        });

        document.addEventListener('click', () => {
            document.querySelectorAll('.created-cell')
                .forEach(cell => cell.classList.remove('active'));
        });
        const input = document.getElementById('searchFolder');
        let timer = null;

        input.addEventListener('keyup', function () {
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
                            <a href="${row.name}" id="eye"><i class="fa-solid fa-eye"></i></a>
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