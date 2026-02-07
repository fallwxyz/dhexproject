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
    <link rel="stylesheet" href="assets/styles/package.css">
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

    <div class="main-package">
        <div class="header">
            <p>Daftar Paket Tersedia</p>
            <a href="/">Kembali</a>
        </div>
        <div class="list-package">
            <a href="packages/list-ck" class="card bg-base-100 w-96 shadow-sm">
                <figure class="px-10 pt-10">
                    <img src="assets/images/laundry.png" alt="Shoes"
                        class="rounded-xl" />
                </figure>
                <div class="card-body items-center text-center">
                    <h2 class="card-title">Daftar Paket Cuci Komplit</h2>
                </div>
            </a>
            <a href="packages/list-dc" class="card bg-base-100 w-96 shadow-sm">
                <figure class="px-10 pt-10">
                    <img src="assets/images/washing-machine.png" alt="Shoes"
                        class="rounded-xl" />
                </figure>
                <div class="card-body items-center text-center">
                    <h2 class="card-title">Daftar Paket Dry Clean</h2>
                </div>
            </a>
            <a href="packages/list-st" class="card bg-base-100 w-96 shadow-sm">
                <figure class="px-10 pt-10">
                    <img src="assets/images/tshirt.png" alt="Shoes"
                        class="rounded-xl" />
                </figure>
                <div class="card-body items-center text-center">
                    <h2 class="card-title">Daftar Paket Cuci Satuan</h2>
                </div>
            </a>
        </div>
    </div>

    <!-- <footer class="footer sm:footer-horizontal footer-center bg-base-300 text-base-content p-4">
        <aside>
            <p>Copyright © 2026 - All right reserved by MainDHEX</p>
        </aside>
    </footer> -->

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