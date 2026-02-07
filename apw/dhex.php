<?php
session_start();
require_once __DIR__ . '/dhextools/core/core.php';
include "assets/styles/main.php";
include "assets/styles/animation.php";
include "assets/styles/component.php";

$page = page();
$view = __DIR__ . "/dhextools/page/";
$host = dhex('app_url');
$conf = conf('singleton');

switch ($page) {
    case "home":
        include $view . "home.php";
        break;
    case "home/issued":
        include $view . "home.php";
        break;
    case "home/receipt":
        include $view . "home.php";
        break;
        

    case "master":
        include $view . "master.php";
        break;
    case "master/create":
        include $view . "master_form.php";
        break;
    case "master/edit":
        include $view . "master_form.php";
        break;
    case "master/delete":
        include $view . "master_form.php";
        break;

    case "inventory":
        include $view . "inventory.php";
        break;
        

    case "popup_customer":
        include $view . "popup_customer.php";
        break;
    case "popup_stockcode":
        include $view . "popup_stockcode.php";
        break;

    case "print":
        include $view . "reprint.php";
        break;
    case "print/1":
        include __DIR__ . '/dhextools/Old/module/printsj.php';
        break;
    case "print/2":
        include __DIR__ . '/dhextools/Old/module/printsj2.php';
        break;

    case "maintenance":
        include $view . "maintenance.php";
        break;   
    
    case "signin":
        include $view . "signin.php";
        break;
    
    case "logout":
        session_unset();
        session_destroy();
        echo "<script>window.location.href='$host". 'signin' ."';</script>";
        break;

    default:
        http_response_code(404);
        include $view . "404.php";
        break;
}