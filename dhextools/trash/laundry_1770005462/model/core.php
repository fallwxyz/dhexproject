<?php
session_start();
$page = $_GET['page'] ?? 'dashboard';

switch ($page) {
    case "dashboard":
        include "template/main.php";
        break;

    case "packages":
        include 'package/package.php';
        break;
    case "packages/list-ck":
        $_SESSION['category'] = 'ck';
        include 'package/list.php';
        break;
    case "packages/list-dc":
        $_SESSION['category'] = 'dc';
        include 'package/list.php';
        break;
    case "packages/list-st":
        $_SESSION['category'] = 'st';
        include 'package/list.php';
        break;
    case "packages/create":
        include 'package/create.php';
        break;
    case "packages/update":
        include 'package/update.php';
        break;
    case "packages/delete":
        include 'package/delete.php';
        break;

    case "employees":
        include 'employee/employee.php';
        break;   
    case "employees/create":
        include 'employee/create.php';
        break; 

    default:
        http_response_code(404);
        echo "Error: Failed to open stream. No such file or directory $page";
        break;
}
