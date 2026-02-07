<?php 
    session_start();
    include "../conf.php";
    include "../function.php";

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = $conf->query("SELECT * FROM useradmin WHERE UserName = '$username'");
    $fetch = $query->fetch_object();

    if($fetch){
        if(hashing($password, $fetch->Password)){
            $_SESSION['username'] = $fetch->UserName;
            $_SESSION['whcode'] = $fetch->WHCode;

            $_SESSION['success'] = true;
            $_SESSION['name'] = 'Login Berhasil!';
            $_SESSION['text'] = '';
        } 
        else {
            $_SESSION['success'] = false;
            $_SESSION['name'] = 'Password';
            $_SESSION['text'] = 'Password yang anda masukan salah!';
        }
    } 
    else{
        $_SESSION['success'] = false;
        $_SESSION['name'] = 'Username';
        $_SESSION['text'] = 'Username tidak ditemukan!';
    }
    
    header("Location: ../../");
?>