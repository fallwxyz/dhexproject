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
</head>

<body>
    <div class="navbar bg-base-100 shadow-sm">
        <div class="navbar-start">
            <div class="dropdown">
                <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h8m-8 6h16" />
                    </svg>
                </div>
                <ul tabindex="-1" class="menu menu-sm dropdown-content bg-base-100 rounded-box z-1 mt-3 w-52 p-2 shadow"
                    style="gap: 5px;">
                    <li>
                        <a>Transactions</a>
                        <ul class="p-2" style="display: flex;flex-direction: column;gap: 5px;margin-top: -5px;">
                            <li><a href="" class="hover-l-w">Issued</a></li>
                            <li><a href="" class="hover-l-w">Adjust</a></li>
                            <li><a href="" class="hover-l-w">Receipt</a></li>
                        </ul>
                    </li>
                    <li>
                        <a>Master</a>
                        <ul class="p-2" style="display: flex;flex-direction: column;gap: 5px;margin-top: -10px;">
                            <li><a href="" class="hover-l-w">User Admin</a></li>
                            <li><a href="" class="hover-l-w">Master Customer</a></li>
                            <li><a href="" class="hover-l-w">Master Inventory</a></li>
                        </ul>
                    </li>
                    <li><a href="" class="hover-l-w">Re-Print</a></li>
                    <li><a href="" class="hover-l-w">Maintenance</a></li>
                </ul>
            </div>
            <a class="btn btn-ghost text-xl hover-l-w">Warehouse</a>
        </div>
        <div class="navbar-center hidden lg:flex">
            <ul class="menu menu-horizontal px-1" style="gap:10px">
                <li>
                    <details class="dropdown-parent">
                        <summary class="hover-r-b">Transactions</summary>
                        <ul class="p-2 bg-base-100 w-40 z-1">
                            <li><a href="" class="dropdown-item">Issued</a></li>
                            <li><a href="" class="dropdown-item">Adjust</a></li>
                            <li><a href="" class="dropdown-item">Receipt</a></li>
                        </ul>
                    </details>
                </li>
                <li>
                    <details class="dropdown-parent">
                        <summary class="hover-r-b">Master</summary>
                        <ul class="p-2 bg-base-100 w-40 z-1">
                            <li><a href="" class="dropdown-item">User Admin</a></li>
                            <li><a href="" class="dropdown-item">Master Customer</a></li>
                            <li><a href="" class="dropdown-item">Master Inventory</a></li>
                        </ul>
                    </details>
                </li>
                <li><a href="" class="hover-r-b">Re-Print</a></li>
                <li><a href="" class="hover-r-b">Maintenance</a></li>
            </ul>
        </div>
        <div class="navbar-end">
            <a href="" class="btn btn hover-r-b">Logout</a>
        </div>
    </div>
    <main>
        <div class="error-page">
            <p id="code">404</p>
            <p id="text">PAGE NOT FOUND | <?= $variable ?></p>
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