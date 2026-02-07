<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warehouse</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="../../../assets/styles/main.css">
    <link rel="stylesheet" href="../../../assets/styles/animation.css">
    <link rel="stylesheet" href="../../../assets/styles/component.css">
</head>

<body>
    <?php
    include "header.php";
    if(!isset($_GET['code'])){
        echo "<script>alert('Silahkan Pilih Data Untuk Update');location.href='$host" . "master'</script>";
    }
    $code = $_GET['code'];
    ?>
    <main>
        <form method="post" class="form_customer">
            <?php 
            if(parse('last') == 'edit'){
                $query = $conf->query("SELECT * FROM custmaster WHERE CustCode = '$code'")->fetch_object();
            ?>
            <h1>Update Customer</h1>
            <div class="inputs">
                <label>
                    <p>Cust Name</p>
                    <input type="text" name="custname" value="<?= $query->CustName ?>">
                </label>
                <label>
                    <p>Cust Contact</p>
                    <input type="text" name="custcontact" value="<?= $query->CustContact ?>">
                </label>
                <label>
                    <p>Cust Telp</p>
                    <input type="text" name="custtelp" value="<?= $query->CustTelp ?>">
                </label>
                <!-- <label>
                    <p>Cust City</p>
                    <input type="text" name="custname">
                </label> -->
                <label>
                    <p>Address 1</p>
                    <textarea name="custaddr1" cols="5" rows="2" id=""><?= $query->CustAddr1 ?></textarea>
                </label>
                <label>
                    <p>Address 2</p>
                    <textarea name="custaddr2" cols="5" rows="2" id=""><?= $query->CustAddr2 ?></textarea>
                </label>
                <button type="submit" name="update">Update Now</button>
            </div>
            <?php
            }
            elseif(parse('last') == 'create'){
            ?>
            <h1>Create Customer</h1>
            <div class="inputs">
                <label>
                    <p>Cust Name</p>
                    <input type="text" name="custname">
                </label>
                <label>
                    <p>Cust Contact</p>
                    <input type="text" name="custcontact">
                </label>
                <label>
                    <p>Cust Telp</p>
                    <input type="text" name="custtelp">
                </label>
                <label>
                    <p>Address 1</p>
                    <textarea name="custaddr1" cols="5" rows="2" id=""></textarea>
                </label>
                <label>
                    <p>Address 2</p>
                    <textarea name="custaddr2" cols="5" rows="2" id=""></textarea>
                </label>
                <label>
                    <p>Cust City</p>
                    <input type="text" name="custcity" value="">
                </label>
                <label>
                    <p>Cust Province</p>
                    <select name="cust_province_id" id="">
                        <?php 
                        $province = $conf->query("SELECT * FROM province ORDER BY Province ASC");
                        while($prov = $province->fetch_object()){
                            echo "<option value='$prov->id'>$prov->Province</option>";
                        }
                        ?>
                        
                    </select>
                </label>
                <button type="submit" name="create">Create Now</button>
            </div>
            <?php
            }
            else{
                $query = $conf->query("SELECT * FROM custmaster WHERE CustCode = '$code'")->fetch_object();
            ?>
            <div class="sure">
                <p>Are you sure you want to delete</p>
                <span><?= $query->CustName ?> ?</span>
            </div>
            <div class="inputs" style="margin-top: 5px;">
                <button type="submit" name="cancel" id="cancel">Cancel Delete</button>
                <button type="submit" name="delete" id="delete">Confirm Delete</button>
            </div>
            <?php
            }
            ?>
        </form>
        <?php 
        if(isset($_POST['update'])){
            $custname = $_POST['custname'];
            $custcontact = $_POST['custcontact'];
            $custtelp = $_POST['custtelp'];
            $custaddr1 = $_POST['custaddr1'];
            $custaddr2 = $_POST['custaddr2'];
            $query = $conf->query("UPDATE custmaster SET CustName='$custname',CustContact='$custcontact',CustTelp='$custtelp',CustAddr1='$custaddr1',CustAddr2='$custaddr2' WHERE CustCode='$code'");
            if(!$query){
                echo "<script>alert('Data Gagal Di Update');location.href='$host" . "'master';'</script>";
            }
            echo "<script>location.href='$host" . "master'</script>";
        }

        if(isset($_POST['create'])){
            $useradmin = $conf->query("SELECT * FROM useradmin WHERE UserName = '$_SESSION[username]'")->fetch_object();
            $whcode = $useradmin->WHCode;
            $jhx = $conf->query("SELECT * FROM custmaster WHERE WHCode='$whcode'")->num_rows;
            $len = strlen($jhx + 1);
            $total1 = $jhx + 1;
            if ($len == 1) {
              $nil = "000";
            } else if ($len == 2) {
              $nil = "00";
            } elseif ($len == 3) {
              $nil = "0";
            } elseif ($len == 4) {
              $nil = "";
            } else {
              $nil = "0000";
            }
            $custcode = "C" . $whcode . $nil . $total1;
            $custname = $_POST['custname'] ?? '';
            $custcontact = $_POST['custcontact'] ?? '';
            $custtelp = $_POST['custtelp'] ?? '';
            $custaddr1 = $_POST['custaddr1'] ?? '';
            $custaddr2 = $_POST['custaddr2'] ?? '';
            $custcity = $_POST['custcity'] ?? '';
            $cust_province_id = $_POST['cust_province_id'] ?? '';
            $query = $conf->query("INSERT INTO custmaster SET CustCode = '$custcode',CustName='$custname',CustContact='$custcontact',CustTelp='$custtelp',CustAddr1='$custaddr1',CustAddr2='$custaddr2',CustCity='$custcity',Cust_Province_Id='$cust_province_id',WHCode='$whcode'");
            if(!$query){
                echo "<script>alert('Data Gagal Di Tambah');location.href='$host" . "master'</script>";
            }
            echo "<script>location.href='$host" . "master'</script>";
        }

        if(isset($_POST['cancel'])){
            echo "<script>location.href='$host" . "master'</script>";
        }
        if(isset($_POST['delete'])){
            $query = $conf->query("DELETE FROM custmaster WHERE CustCode='$code'");
            if(!$query){
                echo "<script>alert('Data Gagal Di Hapus');location.href='$host" . "master'</script>";
            }
            echo "<script>location.href='$host" . "master'</script>";
        }
        ?>
    </main>
    <footer class="footer sm:footer-horizontal footer-center bg-base-300 text-base-content p-4">
        <aside>
            <p>Copyright © 2026 - All right reserved by MainDHEX</p>
        </aside>
    </footer>
    <script src="../../assets/js/autoClose.js"></script>
</body>

</html>