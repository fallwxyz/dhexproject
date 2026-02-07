<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
  <title>Maintenance Module</title>
</head>

<body>
  <?
  //echo"$_GET[page]";
  //echo"$_GET[tab]";
  ?>
  <div id="tabs">
    <ul>
      <?php if ($_SESSION['Level'] == 1) { ?><li><a href="#tabs-1">Warehouse</a></li> <?php } ?>
      <?php if ($_SESSION['Level'] <> 3) { ?><li><a href="#tabs-2">Master Customer </a></li> <?php } ?>
      <?php if ($_SESSION['Level'] <> 3) { ?><li><a href="#tabs-4">Master Inventory</a></li> <?php } ?>
      <li><a href="#tabs-3">User Admin</a></li>
    </ul>
    <?php if ($_SESSION['Level'] == 1) { ?>
      <div id="tabs-1" style="border:#666666 solid 1px;">
        <!--
	<a href="index.php?page=maintenance">biasa</a>
	<a href="index.php?page=maintenance&tab=tabs3&#tabs-3">Tab3</a>
	-->
        <?php

        include "Entry_whscode.php";
        ?>

      </div>
    <?php } ?>
    <?php if ($_SESSION['Level'] <> 3) { ?>
      <div id="tabs-2" style="border:#666666 solid 1px;">
        <?
        include "Entry_Customer.php";
        ?>
      </div>
    <?php } ?>
    <div id="tabs-3" style="border:#666666 solid 1px;">
      <?php
      //if($_GET['tab']==3) {
      include "Entry_user.php";
      //}
      ?>
    </div>
    <?php if ($_SESSION['Level'] <> 3) { ?>
      <div id="tabs-4" style="border:#666666 solid 1px;">
        <?php
        //if($_GET['tab']==3) {
        include "Entry_inventory.php";
        //}
        ?>
      </div>
    <?php } ?>
  </div>

</body>

</html>