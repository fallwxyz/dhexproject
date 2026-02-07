<?php
session_start();
$usernames = $_SESSION['username'];
include "../conf.php";
include "../function.php";

$query = $conf->query("SELECT * FROM useradmin WHERE UserName = '$usernames'");
$rows  = $query->fetch_object();


if (isset($_POST['change_password'])) {

    $oldpass = $_POST['oldpass'];
    $newpass = $_POST['newpass'];
    $conpass = $_POST['conpass'];

    if ($newpass == $conpass) {

        $query = $conf->query("SELECT * FROM useradmin WHERE UserName = '$usernames'");
        $rows = $query->fetch_object();

        if (hashing($oldpass, $rows->Password)) {
            $newpass = hashing($conpass);
            $update = $conf->query("UPDATE useradmin SET Password = '$newpass' WHERE UserName = '$usernames'");
            if ($update) {
                echo "
                <script>
                    confirm('Password berhasil diubah!');
                    window.location.href='logout.php';
                </script>
            ";
            }
        } else {
            echo "
            <script>
                confirm('Password lama salah!');
                window.location.href='../../account.php';
            </script>
        ";
        }
    } else {
        echo "
        <script>
            confirm('Password baru dan Konfirmasi password tidak sama!');
            window.location.href='../../account.php';
        </script>
    ";
    }
}

if (isset($_POST['change_data'])) {
    $username = $_POST['UserName'];
    $fullname = $_POST['FullName'];
    $address  = $_POST['User_Address'];
    $contact  = $_POST['Contact'];
    $whcode  = $_POST['WHCode'];
    $level  = $_POST['Level'];

    $update = $conf->query("UPDATE useradmin SET UserName = '$username', FullName = '$fullname', User_Address = '$address', Contact = '$contact', WHCode = '$whcode', Level = '$level' WHERE UserName = '$usernames' ");
    if ($update) {
        echo "
                <script>
                    confirm('Data berhasil diubah!');
                    window.location.href='logout.php';
                </script>
            ";
    }
    else{
        echo "
                <script>
                    confirm('Data gagal diubah!');
                    window.location.href='../../account.php';
                </script>
            ";
    }
}
