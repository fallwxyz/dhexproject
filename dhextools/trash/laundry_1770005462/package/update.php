<?php 
    if(!isset($_SESSION['category'])){
        echo "<script>location.href = '../packages';</script>";
    }
    if(empty($_SESSION['category'])){
        echo "<script>location.href = '../packages';</script>";
    }

    if(!isset($_SESSION['update'])){
        echo "<script>location.href = '../packages';</script>";
    }
    if(empty($_SESSION['update'])){
        echo "<script>location.href = '../packages';</script>";
    }
    $id = $_SESSION['update'];
    $query = $conf->query("SELECT * FROM package WHERE id = '$id'");
    $rows = $query->fetch_object();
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

    <div class="main-package">
        <div class="header">
            <p>Ubah Paket</p>
            <a href="list-package.html">Kembali</a>
        </div>
        <form method="post">
            <label>
                <p>Nama Paket</p>
                <input type="text" name="name" value="<?= $rows->name?>">
            </label>
            <label>
                <p>Berat Min (KG)</p>
                <input type="text" name="weig" id="weig" value="<?= $rows->weight?>">
            </label>
            <label>
                <p>Waktu Kerja</p>
                <div class="do" style="display:flex;gap:10px;align-items:center;">
                <?php 
                $time = explode(" ", $rows->processing);
                $sort = end($time); 
                $jamw = "";
                $harw = "";   
                if($sort == 'Jam'){
                    $jamw = $rows->processing;
                }
                else{
                    $harw = $rows->processing;
                }
                ?>
                    <input type="text" name="jam" placeholder="0 Jam" id="jam" value="<?= $jamw ?>">
                    Atau
                    <input type="text" name="hari" placeholder="0 Hari" id="hari" value="<?= $harw ?>">
                </div>
            </label>
            <label>
                <p>Tarif</p>
                <input type="text" name="prics" id="pric_display" value="<?= $rows->price ?>">
                <input type="hidden" name="pric" id="pric_real" value="<?= $rows->price ?>">
            </label>
            <button type="submit" name="update">Tambah Paket</button>
        </form>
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
    <script>
        const weig = document.getElementById('weig');
        const jam = document.getElementById('jam');
        const hari = document.getElementById('hari');

        weig.addEventListener('input', function () {
            // ambil angka saja
            let angka = this.value.replace(/[^0-9]/g, '');

            if (angka !== '') {
                this.value = angka + ' KG';
            } else {
                this.value = '';
            }
        });

        jam.addEventListener('input', function () {
            // ambil angka saja
            let angka = this.value.replace(/[^0-9]/g, '');

            if (angka !== '') {
                this.value = angka + ' Jam';
            } else {
                this.value = '';
            }
        });

        hari.addEventListener('input', function () {
            // ambil angka saja
            let angka = this.value.replace(/[^0-9]/g, '');

            if (angka !== '') {
                this.value = angka + ' Hari';
            } else {
                this.value = '';
            }
        });

        const display = document.getElementById('pric_display');
const real = document.getElementById('pric_real');

function formatRupiah(value) {
    let angka = value.replace(/[^0-9]/g, '');

    if (angka === '') {
        display.value = '';
        real.value = '';
        return;
    }

    let rupiah = new Intl.NumberFormat('id-ID').format(angka);
    display.value = 'Rp ' + rupiah;
    real.value = angka;
}

// format saat user ngetik
display.addEventListener('input', function () {
    formatRupiah(this.value);
});

// 🔥 format saat halaman pertama kali dibuka
if (display.value !== '') {
    formatRupiah(display.value);
}
    </script>

    <?php 
        if(isset($_POST['update'])){
            $cate = $_SESSION['category'];
            $name = $_POST['name'];
            $jam  = $_POST['jam'];
            $hari  = $_POST['hari'];
            if(empty($jam)){
                $proc = $hari;
            }
            if(empty($hari)){
                $proc = $jam;
            }
            if(!empty($hari) && !empty($jam)){
                echo "<script>alert('Waktu kerja hanya bisa di isi salah satu');location.href='update';</script>";
                exit;
            }
            $weig = $_POST['weig'];
            $pric = $_POST['pric'];
            $create = $conf->query("UPDATE package SET name = '$name', processing = '$proc', weight = '$weig', price = '$pric' WHERE id = '$id'");
            if(!$create){
                unset($_SESSION['category']);
                echo "<script>alert('Gagal membuat paket!');location.reload();</script>";
            }
            unset($_SESSION['category']);
            echo "<script>location.href = 'list-$cate';</script>";
        }
    ?>

</body>

</html>