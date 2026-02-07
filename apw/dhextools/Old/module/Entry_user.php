<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
  <title>Code Whs</title>
  <style type="text/css">
    #buttonmenu {
      float: left;
      width: 800px;
      height: 36px;
      border: solid 1px #999999;
      border-bottom-right-radius: 30px;
      border-top-right-radius: 30px;
      border-bottom-left-radius: 10px;
      border-top-left-radius: 10px;
      background: -o-linear-gradient(top, #CCCCCC, #F8F8F8);
      background: -ms-linear-gradient(top, #CCCCCC, #F8F8F8);
      background: -webkit-linear-gradient(top, #CCCCCC, #F8F8F8);
      background: -moz-linear-gradient(top, #CCCCCC, #F8F8F8);
      background: linear-gradient(to bottom, #CCCCCC, #F8F8F8);


    }

    #entry {
      width: 700px;
      padding-top: 20px;

    }

    #colmenu {
      float: left;
      width: 32px;
      height: 32px;
      border-right: solid 1px #666666;
      padding-left: 5px;
      padding-right: 5px;
      padding-bottom: 5px;
    }

    .imgClassE {
      margin: 0;
      width: 32px;
      height: 32px;
      padding: 0;
      text-align: right;
      border: none;
      background: url(pic/Editpage.png) no-repeat left top;
      cursor: pointer;
    }

    .imgClassI {
      margin: 0;
      width: 32px;
      height: 32px;
      padding: 0;
      text-align: right;
      border: none;
      background: url(pic/save.png) no-repeat left top;
      cursor: pointer;
    }

    .success {
      background: #e9ffd9 url(pic/success.png) no-repeat 10px 50%;
      border: 1px solid #a6ca8a;
    }

    .alert-box {
      margin-top: 10px;
      float: left;
      color: #555;
      border-radius: 10px;
      font-family: Tahoma, Geneva, Arial, sans-serif;
      font-size: 11px;
      padding: 10px 36px;
    }

    .alert-box span {
      font-weight: bold;
      text-transform: uppercase;
    }
  </style>

  <script type="text/javascript">
    function isNumberKey(evt) {
      var charCode = (evt.which) ? evt.which : evt.keyCode;
      // Added to allow decimal, period, or delete

      if ((charCode > 31 && charCode < 48))
        return false;
      if ((charCode > 57 && charCode < 65))
        return false;
      if ((charCode > 90 && charCode < 97))
        return false;
      if ((charCode > 122 && charCode < 128))
        return false;
      //onKeyPress="return isNumberKey(event)"
      return true;
    }
  </script>
</head>

<body>
  <?php
  include "connection/connect.php";
  if ($_SESSION['Level'] <> 1) {
    $whcode = trim($_SESSION['loginwhcode']);
    $sqq = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM whmaster WHERE WHCode='$whcode'"));
    $codewh = $sqq['WHCode'];
    $whname = $sqq['WHDescription'];
    $whcity = $sqq['WHCity'];
  } else {
    $whcode = "";
  } ?>


  <?php
  if (isset($_POST['medit3'])) {
  ?>
    <script type="text/javascript">
      window.location = "#tabs-3";
    </script>
    <?php
  }

  if (isset($_POST['msave3'])) {

    $admcode3 = trim(strtoupper($custx));
    $auth3 = trim(strtoupper($_POST['auth3']));
    $username3 = trim($_POST['username3']);
    $pass3 = trim($_POST['pass3']);
    $cpass3 = trim($_POST['cpass3']);
    $name3 = trim(strtoupper($_POST['name3']));
    $addrx13 = trim(strtoupper($_POST['addrx13']));
    $contact3 = trim(strtoupper($_POST['contact3']));
    $idwh3 = trim(strtoupper($_POST['idwh3']));
    $idwh4 = trim(str_replace("_", " ", $idwh3));
    //cek data 
    $ceksql = mysqli_query($conn, "Select * from useradmin where UserName='$username3' and WHCode='$idwh4' group by UserName");
    $queryrow = mysqli_num_rows($ceksql);
    $tottable2 = trim($queryrow);
    //end cek data
    //echo " $admcode3 ; $auth3 ; $username3 ; $idwh4";
    if ($tottable2 <= 0) {
      if (strlen($admcode3) > 0 && strlen($auth3) > 0 && strlen($username3) > 0 && strlen($idwh4) > 0) {

        $insert2 = mysqli_query($conn, "INSERT INTO useradmin (Level,UserName,Password,FullName,User_Address,Contact,WHCode) VALUES ('$auth3','$username3','$pass3','$name3','$addrx13','$contact3','$idwh4')");
        if ($insert2) {
    ?>
          <script type="text/javascript">
            //  self.close();
            window.location = "#tabs-3";
          </script>
        <?php
        } // end if insert
      } // end if cek nilai
      else {
        ?>
        <script type="text/javascript">
          alert("Pastikan inputan anda benar,  Authorization, UserName & MD Name tidak  Boleh Kosong !");
          //  self.close();
          window.location = "#tabs-3";
        </script>
        <?php
      } // end else cek nilai
    } // end if $totable
    else {
      if (strlen($auth3) > 0 && strlen($username3) > 0 && strlen($idwh4) > 0) {
        if ($_SESSION['username'] == $username3) {
          if ($pass3 == $cpass3) {
            $update2 = mysqli_query($conn, "UPDATE useradmin SET Level='$auth3',UserName='$username3',Password='$pass3',FullName='$name3',User_Address='$addrx13',Contact='$contact3',WHCode='$idwh4' WHERE UserName='$username3' and WHCode='$idwh4'");
          } else {
        ?> <script type="text/javascript">
              alert("Pastikan password & konfirmasi Password sama !");
              window.location = "#tabs-3";
            </script> <?php
                    }
                  } else {
                    $update2 = mysqli_query($conn, "UPDATE useradmin SET Level='$auth3',UserName='$username3',FullName='$name3',User_Address='$addrx13',Contact='$contact3',WHCode='$idwh4' WHERE UserName='$username3' and WHCode='$idwh4'");
                  }
                  if ($update2) {
                      ?>
          <script type="text/javascript">
            window.location = "#tabs-3";
          </script>
        <?php
                  } // end if insert
                } // end cek nilai
                else {
        ?>
        <script type="text/javascript">
          window.location = "#tabs-3";
          alert("Pastikan inputan anda benar, Admin Code, Auth, UserName & DescMD tidak  Boleh Kosong !");
          window.location = "#tabs-3";
          //  self.close();
          // window.location = window.opener.location.reload();
        </script>
  <?php
                } // end else cek nilai
              }
            }
  if (isset($insert2)) { ?>
    <div class="alert-box success"><span>success: </span>Stockcode <?= $username3 ?> berhasil di tambahkan</div> 
  <?php } 
  if (isset($update2)) { 
  ?>
    <div class="alert-box success"><span>success: </span>Stockcode <?= $username3 ?> berhasil di update</div>
  <?php } 
  if ($_SESSION['Level'] == 1) {
    $lvl = 'x';
  } else if ($_SESSION['Level'] == 2) {
    $lvl = 'y';
  } else if ($_SESSION['Level'] == 3) {
    $lvl = 'z';
  }
  ?>
  <form method="post" name="user">
    <div id="buttonmenu">
      <div id="colmenu">
        <input type="submit" name="msave3" class="imgClassI" value="" title="save">
      </div>
      <?php if ($_SESSION['Level'] <> 3) { ?>
        <div id="colmenu">
          <input type="submit" name="medit3" class="imgClassE" value="" title="edit">
        </div>
      <?php } ?>
    </div>
    <div id="entry">
      <table width="625" height="328" border="0">
        <tr>
          <td width="226">Authorization</td>
          <td width="10">:</td>
          <td width="382">
            <select name="auth3">
              <?php if ($_SESSION['Level'] <> 3) { ?> <option value="" selected="selected">- Authorization -</option> <?php } ?>
              <?php if ($_SESSION['Level'] == 1) { ?> <option value="1">Super Admin</option> <?php } ?>
              <?php if ($_SESSION['Level'] == 1 || $_SESSION['Level'] == 2) { ?> <option value="2">User Admin</option> <?php } ?>
              <?php if ($_SESSION['Level'] == 1 || $_SESSION['Level'] == 2 || $_SESSION['Level'] == 3) { ?> <option <?php if ($_SESSION['Level'] == 3) {
                                                                                                                    echo "selected='selected'";
                                                                                                                  } ?> value="3">User Entry</option> <?php } ?>
            </select>
          </td>
        </tr>
        <?php
        $qwertx = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM useradmin WHERE WHCode='$_SESSION[loginwhcode]' and UserName='$_SESSION[username]'"));
        
          $uname = $qwertx['UserName'];
          $fullname = $qwertx['FullName'];
          $useraddr = $qwertx['User_Address'];
          $contactz = $qwertx['Contact'];
        ?>
        <tr>
          <td width="226">User Name</td>
          <td width="10">:</td>
          <td width="382"><input type="text" 
          <?php 
          if (isset($_POST['medit3']) || $_SESSION['Level'] == 3) {
            echo "readonly='yes'";
          } 
          ?> value="<?= $uname ?>" name="username3" onKeyPress="return isNumberKey(event)" size="25" maxlength="50">
          <?php 
          if (isset($_POST['medit3'])) { ?> <a href="javascript:void(0)" onClick="window.open('popup_user.php?s=user&bv=<?= $lvl ?>&usr=<?= $_SESSION['username'] ?>&whc=<?= $_SESSION['loginwhcode'] ?>','mypopup','location=0,toolbar=0,width=600,height=650, scrollbars=yes')"><img src="pic/Find.png" title="Find"></a> 
          <?php } ?></td>
        </tr>
        <tr>
          <td>Password</td>
          <td>:</td>
          <td><input type="password" name="pass3" size="25" maxlength="50"></td>
        </tr>
        <?php if (isset($_POST['medit3']) || $_SESSION['Level'] == 3) { ?>
          <tr>
            <td>Confirm Password</td>
            <td>:</td>
            <td><input type="password" name="cpass3" size="25" maxlength="50"></td>
          </tr>
        <?php } ?>
        <tr>
          <td>Full Name</td>
          <td>:</td>
          <td><input type="text" value="<?= $fullname ?>" name="name3" size="25" maxlength="50"></td>
        </tr>
        <tr>
          <td valign="top">User Address</td>
          <td valign="top">:</td>
          <td><textarea name="addrx13" rows="4" cols="30"><?= $useraddr ?></textarea></td>
        </tr>
        <tr>
          <td>Contact</td>
          <td>:</td>
          <td><input type="text" value="<?= $contactz ?>" name="contact3" size="25" maxlength="50"></td>
        </tr>
        <?php
        $qwer = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM whmaster WHERE WHCode='$_SESSION[loginwhcode]'"));
        if ($_SESSION['Level'] == 2 || $_SESSION['Level'] == 3) {
          $whname = $qwer['WHDescription'];
          $codewh = $qwer['WHCode'];
          $whcity = $qwer['WHCity'];
        }
        ?>
        <tr>
          <td>MD Name </td>
          <td>:</td>
          <td><input type="text" readonly="yes" name="desc3" size="25" value="<?= $whname ?>" maxlength="50"> <input type="hidden" name="idwh3" value="<?= $codewh ?>" size="20"> <?php if ($_SESSION['Level'] == 1) { ?> <a href="javascript:void(0)" onClick="window.open('popup_whcode.php?s=user','mypopup','location=0,toolbar=0,width=600,height=650, scrollbars=yes')"><img src="pic/Find.png" title="find"></a> <?php } ?></td>
        </tr>
        <tr>
          <td>MD City </td>
          <td>:</td>
          <td><input type="text" readonly="yes" value="<?= $whcity ?>" name="city3" size="25" maxlength="50"></td>
        </tr>
      </table>
    </div>
  </form>
</body>

</html>