<?php 
$c = $_SESSION['category'];
if($page == "packages/list-ck"){
    $cate = 'ck';
    $title = 'Cuci Komplit';
}
elseif($page == "packages/list-dc"){
    $cate = 'dc';
    $title = 'Dry Clean';
}
elseif($page == "packages/list-st"){
    $cate = 'st';
    $title = 'Cuci Satuan';
}
else{
    header("Location:../../");
}


if (isset($_GET['delete']) && !isset($_GET['confirm'])) {
    $id = $_GET['delete'];

    echo "<script>
        if (confirm('Yakin ingin menghapus data ini?')) {
            window.location.href = '?delete=$id&confirm=1';
        } else {
            window.location.href = 'list-$c';
        }
    </script>";
    exit; // 🔥 WAJIB
}

if (isset($_GET['delete']) && isset($_GET['confirm'])) {
    $delete = $_GET['delete'];

    $_SESSION['delete'] = $delete;
    header("Location: delete");
    exit;
}

if(isset($_GET['update'])){
    $_SESSION['update'] = $_GET['update'];
    header("Location: update");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DHEX Laundry</title>
    <script src="https://kit.fontawesome.com/cc8eb8fa05.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="../assets/styles/style.css">
    <link rel="stylesheet" href="../assets/styles/package.css">
</head>

<body class="min-h-screen flex flex-col">
    <div class="navbar bg-base-100 shadow-sm">
        <div class="navbar-start">
            <div class="dropdown" id="mobileDropdown">
                <div tabindex="0" role="button" class="btn btn-ghost lg:hidden" id="mobileDropdown">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h8m-8 6h16" />
                    </svg>
                </div>
                <ul tabindex="-1"
                    class="menu menu-sm dropdown-content bg-base-100 rounded-box z-1 mt-3 w-52 p-2 shadow">
                    <li>
                        <a>Riwayat Transaksi</a>
                        <ul class="p-2">
                            <li><a>Satuan</a></li>
                            <li><a>Dry Clean</a></li>
                            <li><a>Cuci Komplit</a></li>
                        </ul>
                    </li>
                    <li>
                        <a>Daftar Paket</a>
                        <ul class="p-2">
                            <li><a>Satuan</a></li>
                            <li><a>Dry Clean</a></li>
                            <li><a>Cuci Komplit</a></li>
                        </ul>
                    </li>
                    <li><a>Manage Karyawan</a></li>
                </ul>
            </div>
            <a class="btn text-xl" style="background: none;border: none;">
                <img src="../assets/images/dhex_logo_only.jpeg" id="logo">DHEX Laundry
            </a>
        </div>
        <div class="navbar-center hidden lg:flex">
            <ul class="menu menu-horizontal px-1">
                <li>
                    <details>
                        <summary>Riwayat Transaksi</summary>
                        <ul class="p-2 bg-base-100 w-40 z-1">
                            <li><a>Satuan</a></li>
                            <li><a>Dry Clean</a></li>
                            <li><a>Cuci Komplit</a></li>
                        </ul>
                    </details>
                </li>
                <li>
                    <details>
                        <summary>Daftar Paket</summary>
                        <ul class="p-2 bg-base-100 w-40 z-1">
                            <li><a>Satuan</a></li>
                            <li><a>Dry Clean</a></li>
                            <li><a>Cuci Komplit</a></li>
                        </ul>
                    </details>
                </li>
                <li>
                    <a>Manage Karyawan</a>
                </li>
            </ul>
        </div>
        <div class="navbar-end">
            <!-- <a class="btn">Button</a> -->
            <div class="flex-none">
                <div class="dropdown dropdown-end">
                    <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar">
                        <div class="w-10 rounded-full">
                            <img alt="Tailwind CSS Navbar component"
                                src="https://img.daisyui.com/images/stock/photo-1534528741775-53994a69daeb.webp" />
                        </div>
                    </div>
                    <ul tabindex="-1"
                        class="menu menu-sm dropdown-content bg-base-100 rounded-box z-1 mt-3 w-52 p-2 shadow">
                        <li>
                            <a class="justify-between">
                                Profile
                            </a>
                        </li>
                        <li><a>Settings</a></li>
                        <li><a>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <header>
        <div class="kiri">
            <p>Paket <?= $title ?></p>
        </div>
        <div class="kanan">
            <a href="create">Tambah Paket</a>
        </div>
    </header>

    <div class="main" id="list-package">
        <div class="category">
            <p>Daftar Paket</p>
            <form method="post">
                <input type="text" name="key" placeholder="Cari nama paket" class="input input-bordered w-full">
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="table table-zebra">
                <!-- head -->
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Nama Paket</th>
                        <th>Berat Min (KG)</th>
                        <th>Waktu Kerja</th>
                        <th>Tarif</th>
                        <th align="center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $query = $conf->query("SELECT * FROM package WHERE category = '$cate'");
                    $no = 1;
                    while($rows = $query->fetch_object()){
                    ?>
                    <tr>
                        <th><?= $no++ ?></th>
                        <td><?= $rows->name ?></td>
                        <td><?= $rows->weight ?> </td>
                        <td><?= $rows->processing ?> </td>
                        <td><?= rp($rows->price) ?></td>
                        <td align="center">
                            <div class="action">
                                <a href="?update=<?= $rows->id?>" id="pen"><i class="fa-solid fa-pen"></i></a>
                                <a href="?delete=<?= $rows->id?>" id="trash"><i class="fa-solid fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>


    <script>
        document.addEventListener("click", function (e) {
            const dropdown = document.getElementById("mobileDropdown");
            const button = document.getElementById("dropdownButton");

            // kalau klik di luar dropdown dan bukan tombolnya
            if (!dropdown.contains(e.target) && !button.contains(e.target)) {
                dropdown.blur(); // nutup dropdown
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("#tanggal", {
            dateFormat: "d / m / Y",     // format tampilan
            allowInput: true,        // boleh ketik manual
            disableMobile: true      // PENTING: paksa custom picker di iOS
        });
    </script>

</body>

</html>