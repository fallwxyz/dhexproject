<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page = $_GET['page'] ?? 'main';
$sys = $_SERVER['DOCUMENT_ROOT'] . "/dhextools/page/";
include "dhextools/function.php";
 


switch ($page) {
    case "main":
        include $sys . "main.php";
        break;
    case "view/$path2":
        include $sys . "view.php";
        break;

    case "authentication":
        include $sys . "auth.php";
        break;

    case "folder/create":
        include $sys . "folder/create.php";
        break;
    case "folder/rename":
        include $sys . "folder/rename.php";
        break;
    case "folder/recycle":
        include $sys . "folder/recycle.php";
        break;

    case "database":
        include $sys . "database/main.php";
        break;
    case "database/create":
        include $sys . "database/create.php";
        break;
    case "database/rename":
        include $sys . "database/rename.php";
        break;

    case "logout":
        session_unset();
        session_destroy();
        header("Location:/");
        break;
        
    default:
        http_response_code(404);
        echo "Error: Failed to open stream. No such file or directory $page";
        break;
}
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap');

    * {
        font-family: Google sans;
    }

    body {
        width: 100%;
        min-height: 100vh;
        background: #f8f8f8;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .main {
        flex: 1;
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .navbar {
        background: #fff;
        width: 100%;
    }

    .navbar .drop {
        margin-top: 20px;
        gap: 5px;
    }

    .navbar .drop a {
        position: relative;
        overflow: hidden;
        z-index: 1;
        transition: .4s;
        font-size: 14px;
    }

    .navbar .drop a::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #000;
        transform: scaleX(0);
        transform-origin: left;
        transition: transform .5s ease;
        z-index: -1;
    }

    .navbar .drop a:hover::before {
        transform: scaleX(1);
    }

    .navbar .drop a:hover {
        color: #fff;
    }

    .navbar .pc {
        gap: 20px;
    }

    .navbar .pc li a {
        display: flex;
        background: #fff;
        font-weight: 500;
        font-size: 14px;
        position: relative;
        overflow: hidden;
        z-index: 1;
        border-radius: 20px;
        transition: .4s;
        color: #000;
    }

    .navbar .pc li a::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #000;
        transform: scaleX(0);
        transform-origin: left;
        transition: transform .5s ease;
        z-index: -1;
    }

    .navbar .pc li a:hover::before {
        transform: scaleX(1);
    }

    .navbar .pc li a:hover {
        color: #fff;
    }

    .navbar .logo {
        display: flex;
        align-items: center;
        gap: 5px;
        font-weight: 600;
        font-size: 18px;
        color: rgba(0, 0, 0, 0.8);
        border-radius: 20px;
        background: #fff;
        min-width: 155px;
        position: relative;
        overflow: hidden;
        z-index: 1;
        transition: .4s;
        margin-left: 5px;
    }

    .navbar .logo::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #000;
        transform: scaleX(0);
        transform-origin: left;
        transition: transform .5s ease;
        z-index: -1;
    }

    .navbar .logo:hover::before {
        transform: scaleX(1);
    }

    .navbar .logo:hover {
        color: #fff;
    }

    .navbar .logo img {
        width: 40px;
        border-radius: 50%;
    }

    .navbar .create {
        background: #000;
        color: #fff;
        border: 2px solid black;
        transition: .2s;
        position: relative;
        overflow: hidden;
        z-index: 1;
        cursor: pointer;
        padding: 2px 10px;
        border-radius: 10px;
        font-weight: 500;
        font-size: 15px;
        margin-right: 13px;
    }

    .navbar .create::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #fff;
        transform: scaleX(0);
        transform-origin: right;
        transition: transform .5s ease;
        z-index: -1;
    }

    .navbar .create:hover::before {
        transform: scaleX(1);
    }

    .navbar .create:hover {
        color: rgba(0, 0, 0, 0.8);
    }

    header {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        justify-items: center;
        max-width: 900px;
        width: 90%;
        margin-top: 20px;
        margin-bottom: 20px;
        gap: 20px;
    }

    header .data {
        display: flex;
        max-width: 280px;
        width: 100%;
        justify-content: space-between;
        background: #fff;
        padding: 15px;
        border-radius: 10px;
        align-items: center;
        cursor: pointer;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.06);
        transition: .2s;
        border: 1px solid rgba(0, 0, 0, 0.1);
    }

    header .data:hover {
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
    }

    header .data .text {
        display: flex;
        flex-direction: column;
        gap: 5px;
        font-size: 16px;
    }

    header .data img {
        width: 50px;
    }

    header #signin {
        font-size: 14px;
        color: orange;
    }


    .overflow-x-auto {
        max-width: 900px;
        width: 90%;
        border: 1px solid rgba(0, 0, 0, 0.1);
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.03);
    }

    .overflow-x-auto .header {
        width: 100%;
        display: flex;
        justify-content: space-between;
        padding: 15px 15px;
        align-items: center;
    }

    .overflow-x-auto .header p {
        font-weight: 500;
        font-size: 17px;
        color: rgba(0, 0, 0, 0.8);
    }

    .overflow-x-auto .header form {
        display: flex;
        gap: 10px;
        border: 2px solid rgba(0, 0, 0, 0.24);
        border-radius: 5px;
        padding: 3px;
    }

    .overflow-x-auto .header form input {
        outline: none;
        border: none;
        width: 100%;
    }

    .overflow-x-auto .header form button {
        background: #000;
        color: #fff;
        width: 40px;
        border-radius: 5px;
        cursor: pointer;
    }

    .overflow-x-auto .menus {
        display: flex;
        justify-content: center;
        gap: 5px;
    }

    .overflow-x-auto .menus a,
    button {
        padding: 3px 5px;
        color: #fff;
        border-radius: 5px;
        font-size: 10px;
    }

    .overflow-x-auto .menus #eye {
        background: green;
    }

    .overflow-x-auto .menus #pen {
        background: orange;
    }

    .overflow-x-auto .menus #trash {
        background: crimson;
    }


    .created-cell {
        position: relative;
        cursor: pointer;
    }

    /* popup box */
    .created-popup {
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%) scale(0.95);
        background: #111;
        color: #fff;
        padding: 5px 15px;
        border-radius: 6px;
        font-size: 12px;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: .25s ease;
        z-index: 100;
        text-align: left;
    }

    /* panah */
    .created-popup::after {
        content: "";
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        border-top-color: #111;
    }

    /* hover */
    .created-cell:hover .created-popup {
        opacity: 1;
        visibility: visible;
        transform: translateX(-50%) scale(1);
    }

    /* klik (active class) */
    .created-cell.active .created-popup {
        opacity: 1;
        visibility: visible;
        transform: translateX(-50%) scale(1);
    }

    .renamefolder {
        margin-top: 20px;
        max-width: 200px;
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .renamefolder input {
        width: 100%;
        outline: none;
        border: 2px solid rgba(0, 0, 0, 0.8);
        border-radius: 10px;
        text-align: center;
        font-size: 15px;
        padding: 2px 5px;
    }

    .renamefolder button {
        width: 100%;
        background: #000;
        border-radius: 10px;
        padding: 5px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
    }

    footer {
        background: #000;
        color: #fff;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
    }

    #view{
        width: 400px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }
    #view a{
        width: 100%;
        background: #000;
        color: #fff;
        text-align: center;
        padding: 5px;
        border-radius: 10px;
        font-weight: 600;
        border: 2px solid #000;
        transition: .2s;
    }
    #view a:hover{
        background: #fff;
        color: #000;
    }

    @media screen and (max-width: 500px) {
        header {
            grid-template-columns: repeat(1, 1fr);
            gap: 30px;
        }

        header .data {
            max-width: 500px;
            width: 100%;
        }
    }

    @media screen and (max-width: 770px) {
        header {
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
    }
</style>