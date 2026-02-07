<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Untitled Document</title>
</head>

<body>
<?
include"connection/connect.php"
?>

<?

?>
<strong>&raquo; CHANGE PASSWORD </strong>
<form name="confpass" method="post">
<table width="374" height="102" border="0">
  <tr>
    <td width="173">Password</td>
    <td width="185"><input type="password" name="pass1" size="25" /></td>
  </tr>
   <tr>
    <td>Confirm Password</td>
    <td><input type="password" name="pass2" size="25" /></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td><input type="submit" name="editpass" value="Post" /></td>
  </tr>
</table>
</form>
</body>
</html>
