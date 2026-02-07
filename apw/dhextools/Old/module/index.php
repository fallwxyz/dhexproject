<?php
  session_start();
  if (isset($_SESSION['username'])) {
?>
  <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
  <html xmlns="http://www.w3.org/1999/xhtml">

  <head>
    <meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0;">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Inventory PSD</title>
    <link rel="stylesheet" type="text/css" href="Style/style.css" />


    <link rel="stylesheet" href="Jquery1/jquery-ui.css">
    <script src="Jquery1/jquery-1.10.2.js"></script>
    <script src="Jquery1/jquery-ui.js"></script>
    <script>
      $(function() {
        $("#tabs").tabs();
      });
    </script>

  </head>

  <body>
    <?php
    include "connection/connect.php";
    ?>
    <div id="maincont">
      <div id="container">
        <div id="header">
          <div id="logopic">
            <img src="pic/inventory-maintenance-icon.png" width="32" height="32" />
          </div>
          <div id="logodetail">
            <font style="font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Warehouse Inventory System Barang Titipan </font>
          </div>
        </div> <!-- header -->
        <div id="main">
          <div id="">
          </div>
          <div id="kiri">
            <a href="index.php?page=inventory">
              <div id="menu" align="center">
                <div id="pic"><img src="pic/notepad (2).png" />
                </div>
                <div id="detmenu" align="center">
                  Transactions
                </div>
              </div>
            </a>
            <!-- menu -->
            <a href="index.php?page=maintenance">
              <div id="menu">
                <div id="pic" align="center"> <img src="pic/doc_edit.png" />
                </div>
                <div id="detmenu" align="center">Master
                </div>
              </div> <!-- menu -->
            </a>
            <a href="index.php?page=print">
              <div id="menu">
                <div id="pic" align="center"> <img src="pic/PRINTER_48x48-32.png" width="55" height="65" /></div>
                <div id="detmenu" align="center">Print
                </div>
              </div> <!-- menu -->
            </a>
            <?php
              if ($_SESSION['Level'] <> 3) { 
            ?>
              <a href="index.php?page=setup">
                <div id="menu">
                  <div id="pic" align="center"><img src="pic/setting.png" width="55" height="65" /></div>
                  <div id="detmenu" align="center">Maintenance
                  </div>
                </div> <!-- menu -->
              </a>
            <?php 
            }
            ?>
            <!-- <a href="index.php?page=maintenance"> -->
            <!--
<div id="menu">
<div id="pic" align="center"> <img src="pic/setting.png" />
</div>
<div id="detmenu" align="center">Setting</div>
</div> menu -->
            <!-- </a> -->
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="../logout.php">Logout</a>
          </div> <!-- kiri -->
          <div id="kanan">
            <?php
            $page = (isset($_GET['page'])) ? $_GET['page'] : "main";
            switch ($page) {
              case 'movements':
                include "register.php";
                break;
              case 'inventory':
                include "index_inventory.php";
                break;
              case 'print':
                include "index_print.php";
                break;
              case 'maintenance':
                include "index_maintenance.php";
                break;
              case 'setup':
                include "index_setup.php";
                break;

              default:
                include 'index_inventory.php';
            }
            ?>
          </div> <!-- kanan -->

        </div> <!-- main -->
        <div id="footer" align="center" style="font-size:9px; color:#666666; font-family:Arial, Helvetica, sans-serif;"> Copyright IT Department; PT Asri Pancawarna ; 2015 All right reserved
        </div>
        <!-- footer -->
      </div> <!-- container -->
    </div>
  </body>

  </html>
<?php } else {
  
?>
  <!-- <script type="text/javascript">
    alert("Silahkan Login Terlebih dahulu");
    location = '../index.php';
  </script> -->
<?php

} ?>