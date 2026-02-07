<?php 
    $id = $_SESSION['delete'];
    $ca = $_SESSION['category'];
    $query = $conf->query("DELETE FROM package WHERE id = '$id'");

    if($query){
        unset($_SESSION['delete']);
        header("Location:list-$ca");
    }
    else{
        unset($_SESSION['delete']);
        echo "<script>alert('Gagal menghapus paket!');location.href='list-$ca';</script>";
    }
?>