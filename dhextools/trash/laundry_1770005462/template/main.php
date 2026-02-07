<?php 
    $package = $conf->query("SELECT * FROM package");
    $employee = $conf->query("SELECT * FROM employee WHERE role = 'employee' OR role = 'member'");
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
    <link rel="stylesheet" href="assets/styles/style.css">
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
                    <li><a href="employees">Manage Karyawan</a></li>
                </ul>
            </div>
            <a class="btn text-xl" style="background: none;border: none;">
                <img src="assets/images/dhex_logo_only.jpeg" id="logo">DHEX Laundry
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
                    <li><a href="employees">Manage Karyawan</a></li>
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
            <p>Dashboard</p>
        </div>
        <div class="kanan">
            <a href="">Order Baru</a>
        </div>
    </header>

    <div class="sub-header">
        <a href='' class="list">
            <div class="text">
                <p>Total Order</p>
                <p>1</p>
            </div>
            <img src="assets/images/washing-machine.png" alt="">
        </a>
        <a href='packages' class="list">
            <div class="text">
                <p>Paket Tersedia</p>
                <p><?= nr($package) ?></p>
            </div>
            <img src="assets/images/laundry.png" alt="">
        </a>
        <a href='employees' class="list">
            <div class="text">
                <p>Total Pengguna</p>
                <p><?= nr($employee) ?></p>
            </div>
            <img src="assets/images/division.png" alt="">
        </a>
    </div>

    <div class="main">
        <div class="category">
            <p>Riwayat Transaksi</p>
            <form method="post">
                <input type="text" name="key" placeholder="Cari Tanggal: dd/mm/yyyy" class="input input-bordered w-full"
                    id="tanggal">
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="table table-zebra">
                <!-- head -->
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Name</th>
                        <th>Job</th>
                        <th>Favorite Color</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- row 1 -->
                    <tr>
                        <th>1</th>
                        <td>Cy Ganderton</td>
                        <td>Quality Control Specialist</td>
                        <td>Blue</td>
                    </tr>
                    <!-- row 2 -->
                    <tr>
                        <th>2</th>
                        <td>Hart Hagerty</td>
                        <td>Desktop Support Technician</td>
                        <td>Purple</td>
                    </tr>
                    <!-- row 3 -->
                    <tr>
                        <th>3</th>
                        <td>Brice Swyre</td>
                        <td>Tax Accountant</td>
                        <td>Red</td>
                    </tr>
                    <tr>
                        <th>4</th>
                        <td>Cy Ganderton</td>
                        <td>Quality Control Specialist</td>
                        <td>Blue</td>
                    </tr>
                    <!-- row 2 -->
                    <tr>
                        <th>5</th>
                        <td>Hart Hagerty</td>
                        <td>Desktop Support Technician</td>
                        <td>Purple</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="footer sm:footer-horizontal footer-center bg-base-300 text-base-content p-4">
        <aside>
            <p>Copyright © 2026 - All right reserved by MainDHEX</p>
        </aside>
    </footer>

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