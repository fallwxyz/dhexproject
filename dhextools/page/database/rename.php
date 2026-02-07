<?php 
if(!isset($_SESSION['db_config'])){
    header("Location: /authentication");   
}
$conn = db();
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

    <form method="post" class="renamefolder">
        <input type="hidden" name="old" value="<?= $_GET['rename'] ?>">
        <input type="text" name="new" placeholder="New Database name">
        <button type="submit" name="create">Confirm Now</button>
    </form>

    <?php 
        if(isset($_POST['create'])){
            $old = $_POST['old'];
            $new = $_POST['new'];

            $result = renameDatabase($conn, $old, $new);

            if ($result['status'] != true) {
                echo "<script>alert('ERROR: Failed to rename database!')</script>";
            }
            echo "<script>location.href='/database'</script>";
            exit;
        }
    ?>
</body>

</html>