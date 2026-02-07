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
  </style>
</head>

<body>
  <script>
    function showUser(str) {
      str2 = str;
      if (str == "A") {
        document.getElementById('txtHint').disabled = true;

      } else {
        document.getElementById('txtHint').disabled = false;
        <?
        ?>
      }
      return;
    }
  </script>

  <?
  if (isset($_POST['msave1'])) {
    $provinsi = trim($_POST['provinsi1']);
    $initialcode = trim(strtoupper($_POST['initialcode1']));
    $desc = trim(strtoupper($_POST['desc1']));
    $city = trim(strtoupper($_POST['city1']));
    $addr = trim(strtoupper($_POST['addrx1']));
    //cek data 
    $ceksql = mysqli_query($conn, "Select * from whmaster where WHCode='$initialcode' group by WHCode");
    $queryrow = mysqli_num_rows($ceksql);
    $tottable = trim($queryrow);
    //end cek data
    if ($tottable <= 0) {
      if (strlen($desc) > 0 && strlen($city) > 0 && strlen($initialcode) > 0 && strlen($provinsi) > 0) {
        $insert = mysqli_query($conn, "INSERT INTO whmaster (WHCode,WHAddress,WHCity,WHDescription,Province_Id) VALUES ('$initialcode','$addr','$city','$desc','$provinsi')");
        if ($insert) {
  ?>
          <script type="text/javascript">
            alert("Data dengan inisial <?= $initialcode ?> berhasil ditambahkan ");
            //  self.close();
            // window.location = window.opener.location.reload();
          </script>
        <?
        } // end if insert
      } // end if cek nilai
      else {
        ?>
        <script type="text/javascript">
          alert("Pastikan inputan anda benar dan tidak Kosong !");
          //  self.close();
          // window.location = window.opener.location.reload();
        </script>
        <?
      } // end else cek nilai
    } // end if $totable
    else {
      if (strlen($desc) > 0 && strlen($city) > 0 && strlen($initialcode) > 0 && strlen($provinsi) > 0) {
        $update = mysqli_query($conn, "UPDATE whmaster SET WHCode='$initialcode',WHAddress='$addr',WHCity='$city',WHDescription='$desc',Province_Id='$provinsi' WHERE WHCode='$initialcode'");
        if ($update) {
        ?>
          <script type="text/javascript">
            alert("Data dengan inisial <?= $initialcode ?> berhasil di update ");
            //  self.close();
            // window.location = window.opener.location.reload();
          </script>
        <?
        } // end if insert
      } // end cek nilai
      else {
        ?>
        <script type="text/javascript">
          alert("Pastikan inputan anda benar dan tidak Kosong !");
          //  self.close();
          // window.location = window.opener.location.reload();
        </script>
  <?
      } // end else cek nilai
    }
  }
  ?>


  <form method="post" name="whscode">
    <div id="buttonmenu">
      <div id="colmenu">
        <input type="submit" name="msave1" class="imgClassI" value="" title="save">
      </div>
      <div id="colmenu">
        <input type="submit" name="medit1" class="imgClassE" value="" title="edit">
      </div>
    </div>
    <div id="entry">
      <table width="625" height="237" border="0">
        <tr>
          <td width="226">Transaction Type </td>
          <td width="10">:</td>
          <td width="382"><select name="invtrntype" onchange="showUser(this.value)">
              <option value="I">Issued</option>
              <option value="R" selected="selected">Receipt</option>
              <option value="A">Adjustment</option>
            </select>
          </td>
        </tr>
        <tr>
          <td width="226">TrnDate</td>
          <td width="10">:</td>
          <td width="382"><input type="text" name="invtrndate" size="25" maxlength="50" id="txtHint"></td>
        </tr>
        <tr>
          <td>WHCode</td>
          <td>:</td>
          <td><input type="text" name="invwhcode" size="25" maxlength="50"></td>
        </tr>
        <tr>
          <td>MD Description </td>
          <td>:</td>
          <td><input type="text" name="invmdsesc" readonly="yes" size="25" maxlength="50"></td>
        </tr>
        <tr>
          <td>Cust Code </td>
          <td>:</td>
          <td> <input type="text" name="invcustcode" readonly="yes" size="25" maxlength="50"></td>
        </tr>

        <tr>
          <td valign="top">Address</td>
          <td valign="top">:</td>
          <td><textarea name="addrx1" rows="6" cols="30"></textarea></td>
        </tr>
      </table>




    </div>
  </form>
</body>

</html>