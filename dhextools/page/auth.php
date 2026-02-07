<?php
if (isset($_GET['url'])) {
    $url = $_GET['url'];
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
    <link rel="stylesheet" href="../style.css">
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
                    <li><a>Database</a></li>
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
                <li><a>Database</a></li>
                <li><a href="/phpmyadmin">phpMyAdmin</a></li>
            </ul>
        </div>
        <div class="navbar-end">
            <a href='/database/create' class="create">Create New</a>
        </div>
    </div>

    <form method="post" class="renamefolder">
        <input type="text" name="hostname" placeholder="Hostname" value="localhost">
        <input type="text" name="username" placeholder="Username" value="root">
        <input type="password" name="password" placeholder="Password" value="">
        <button type="submit" name="create">Login Now</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $host = trim($_POST['hostname'] ?? '');
        $user = trim($_POST['username'] ?? '');
        $pass = $_POST['password'] ?? '';

        $_SESSION['PMA_USER'] = $user;
        $_SESSION['PMA_PASS'] = $pass;

        $errors = [];

        // validasi wajib
        if ($host === '') {
            $errors[] = 'Hostname must be filled in';
        }

        if ($user === '') {
            $errors[] = 'Username must be filled in';
        }

        // validasi karakter (aman & realistis)
        if ($host && !preg_match('/^[a-zA-Z0-9\.\-_]+$/', $host)) {
            $errors[] = 'Invalid Hostname';
        }

        if ($user && !preg_match('/^[a-zA-Z0-9\-_]+$/', $user)) {
            $errors[] = 'Invalid Username';
        }

        // test koneksi jika lolos validasi awal
        if (empty($errors)) {
            $test = @new mysqli($host, $user, $pass);

            if ($test->connect_error) {
                $errors[] = 'Failed to connect to the database: ' . $test->connect_error;
            } else {
                $test->close();
            }
        }

        // simpan ke session jika valid
        if (empty($errors)) {
            $_SESSION['db_config'] = [
                'host' => $host,
                'user' => $user,
                'pass' => $pass,
                'name' => ''
            ];
        } else {
            echo "<script>alert('ERROR: " . $_SESSION['errors'] . "');location.reload();</script>";
        }

        echo "<script>location.href='$url';</script>";
        exit;
    }
    ?>
</body>

</html>