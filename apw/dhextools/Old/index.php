<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0;">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Login</title>
  <link rel="icon" href="gambar/logo Kujang.png" />
  <script type="text/javascript" src="js/jquery.min.js"></script>
  <link rel="stylesheet" href="css/jquery.capsalerttipsy.css" type="text/css" />
  <script type="text/javascript" src="js/jquery.tipsy.js"></script>
  <script type="text/javascript" src="js/jquery.jccapsalert.js"></script>
  <style>
    #headerx {
      margin: auto;
      font-size: 9px;
      font-style: italic;
    }

    #tampilan {
      -moz-border-radius-bottomright: 100px;
      border-bottom-right-radius: 10px;
      -webkit-border-top-right-radius: 100px;
      border-bottom-left-radius: 10px;
      border-top-right-radius: 10px;
      border-top-left-radius: 10px;
      box-shadow: 0px 0px 16px #000;
      width: 350px;
      height: 200px;
      margin: auto;
      background: #EAEAEA;
      background-repeat: no-repeat;
      padding-top: 10px;
      padding-left: 10px;
    }

    #login {
      height: 115px;
      width: 300px;
      float: left;
      margin-left: 20px;
    }

    #gambar {
      height: 115px;
      width: 100px;
      float: left;
    }
  </style>
</head>

<body>
  <?
  include "module/connection/connect.php";
  ?>
  <p>&nbsp;</p>
  <form name="login" action="login.php" method="post">
    <div id="tampilan">
      <h2 align="center" style="font-family:Arial, Helvetica, sans-serif; font-size:17px;">PROGRAM BARANG TITIPAN </h2>
      <div id="login">
        <table width="286" height="115" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="106">Username</td>
            <td width="10">:</td>
            <td width="176"><input type="text" name="_drop" maxlength="10" /></td>
          </tr>
          <tr>
            <td height="43">Password</td>
            <td>:</td>
            <td><input type="password" name="_down" id="password" /></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td><input type="submit" name="Submit" value="Login" /> &nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" name="reset" value="Reset" /></td>
          </tr>
        </table>
      </div>
    </div>
    </div>
    <p></p>
    <div id="headerx" align="center">IT Department 2015</div>
  </form>

  <p>&nbsp;</p>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
  <center>
  </center>
  <script type="text/javascript">
    jQuery("#password").CapsLockAlert();
  </script>
</body>

</html>