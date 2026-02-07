<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warehouse</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="assets/styles/main.css">
    <link rel="stylesheet" href="assets/styles/animation.css">
    <link rel="stylesheet" href="assets/styles/component.css">

    <link rel="stylesheet" href="../assets/styles/main.css">
    <link rel="stylesheet" href="../assets/styles/animation.css">
    <link rel="stylesheet" href="../assets/styles/component.css">
</head>

<body>
    <?php
    include "header.php";
    $timed = date('Y-m-d');
    $parse = parse('last');
    if ($parse == 'receipt') {
        $type = 'R';
    } elseif ($parse == 'issued') {
        $type = 'I';
    } elseif ($parse == 'adjust') {
        $type = 'A';
    } else {
        $parse = 'receipt';
        $type = 'R';
    }
    ?>
    <main>
        <div class="transaction">
            <div class="head">
                <p id="type">Transaction Type: <span><?= ucfirst($parse) ?></span></p>
                <p id="date"><span id="systemDate">00:00:00 <br> dd/mm/yyyy</span></p>
            </div>

            <form method="post">
                <div class="inputs">
                    <div class="atas">
                        <label for="">
                            <p>Warehouse</p>
                            <input type="text" name="whs" value="WHS" readonly>
                        </label>
                        <label for="">
                            <p>TRN Date</p>
                            <input type="text" name="date" value="<?= $timed ?>" readonly>
                        </label>
                        <label for="">
                            <p>
                                Received From
                                <button type="button"
                                    onclick="openCustomerPopup()"
                                    style="background: grey;color:#fff;padding:0 6px;border-radius:5px;">
                                    Cari
                                </button>
                            </p>

                            <div class="special">
                                <input name="custCode" id="custCode" data-field="custCode">
                                <input name="custName" id="custName" data-field="custName">
                            </div>
                        </label>
                        <label for="">
                            <p>Reference Number</p>
                            <input type="text" name="reference">
                        </label>
                        <label for="">
                            <p>Narration</p>
                            <textarea name="narration" rows="2"></textarea>
                        </label>
                    </div>
                    <div class="atas">
                        <label>
                            <p>
                                StockCode
                                <button type="button"
                                    onclick="openStockPopup()"
                                    style="background: grey;color:#fff;padding:0 6px;border-radius:5px;">
                                    Cari
                                </button>
                            </p>
                            <input type="text" name="stockCode" id="StockCode">
                            <input type="hidden" name="uomfact" id="UomFactor">
                        </label>

                        <label>
                            <p>Description</p>
                            <input type="text" name="description" id="Description">
                        </label>

                        <label>
                            <p>Shade</p>
                            <input type="text" name="shade" id="Shade">
                        </label>

                        <label>
                            <p>Bin</p>
                            <input type="text" name="bin" id="Bin">
                        </label>

                        <label for="">
                            <p>TrnQty</p>
                            <input type="number" name="rtrnBox">
                            <input type="hidden" name="uombox" value="PCS" id="UomBox">
                        </label>
                        <label for="">
                            <p>AltQty</p>
                            <input type="number" name="rtrnPcs">
                            <input type="hidden" name="uompcs" value="PCS" id="UomPcs">
                        </label>
                    </div>
                </div>
                <div class="tombol">
                    <button type="reset">Reset</button>
                    <button type="submit" class="hover-r-b" name="list">Create List</button>
                </div>
            </form>
        </div>
        <?php
        if (isset($_GET['save'])) {
            if (!isset($_SESSION['list'])) {
                echo "<script>alert('Please Create List First');location.href='$host" . 'home/' . $parse . "'</script>";
                exit();
            }

            $whs     = "WHS";
            $tanggal = date("d", time());
            $bulan   = date("m", time());
            $tahun   = date("Y", time());
            $inpTime = $tahun . '-' . $bulan . '-' . $tanggal;
            $time   = date("H:i:s", time());
            $actDate = $inpTime . ' ' . $time;
            $thnreg = substr($tahun, -2);

            $sqlnoreg = mysqli_query($conf, "SELECT StkTrnNum FROM stktransactions WHERE WHCode='$whs' AND MONTH(ActDate)='$bulan' and TrnType='$type' and YEAR(ActDate)='$tahun' group by StkTrnNum");
            $jhx = mysqli_num_rows($sqlnoreg);
            $len = $jhx + 1;
            $total1 = $jhx + 1;

            if ($len == 1) {
                $nil = "0";
            } else if ($len == 2) {
                $nil = "00";
            } elseif ($len == 3) {
                $nil = "000";
            } else {
                $nil = "000";
            }

            $StkTrnNum = $whs . '/' . $type . '/' . $thnreg . '/' . $bulan . '/' . $nil . $total1;

            $custCode = $_SESSION['custCode'] ?? '';
            $custName = $_SESSION['custName'] ?? '';

            $custraw = $conf->query("SELECT * FROM custmaster WHERE CustCode='$custCode'");
            $custrow = $custraw->fetch_object();
            $operation = $_SESSION['username'];
            $narration = $_SESSION['narration'] ?? '';
            $Reference = $_SESSION['reference'] ?? '';
            $actDate = $inpTime . ' ' . $time;

            $StockCode = $_SESSION['stockCode'] ?? '';
            $Description = $_SESSION['description'] ?? '';
            $Shade = $_SESSION['shade'] ?? '';
            $Bin = $_SESSION['bin'] ?? '';

            $sqlline = mysqli_query($conf, "SELECT StkTrnNum FROM stktrndetails WHERE TrnType='L' AND StkTrnNum='$StkTrnNum'");
            $queline = mysqli_num_rows($sqlline);
            $line = $queline + 1;
            $RTrnDate = trim($_SESSION['date']);
            $dTime = $RTrnDate;
            $Rtrnboxtest = trim($_SESSION['rtrnBox']);
            $Rtrnpcstest = trim($_SESSION['rtrnPcs']);
            $Rscodex = trim($StockCode);
            $Ruomfact = trim($_SESSION['uomfact']);
            $TrnRemark = trim('');
            $Rscode = trim(str_replace("_", " ", $Rscodex));

            if (strlen($Rtrnboxtest) == 0) {
                $Rtrnbox = 0;
            } else {
                $Rtrnbox = $Rtrnboxtest;
                $Rtrnboxq = $Rtrnboxtest * $Ruomfact;
            }

            if (strlen($Rtrnpcstest) == 0) {
                $Rtrnpcs = 0;
            } else {
                $Rtrnpcs = $Rtrnpcstest;
            }

            $trnqty = $Rtrnboxq + $Rtrnpcs;
            $uomboxn = trim($_SESSION['uombox'] ?? '');
            $uombox = trim(str_replace("_", " ", $uomboxn));
            $uompcsx = trim($_SESSION['uompcs'] ?? '');
            $uompcs = trim(str_replace("_", " ", $uompcsx));
            $inputqty = $Rtrnbox + $Rtrnpcs;
            $_SESSION['NoTransaksi'] = $StkTrnNum;

            $insert2 = $conf->query("INSERT INTO stktrndetails SET TrnRemark = '$TrnRemark', StkTrnNum='$StkTrnNum', TrnDate='$inpTime', ActTime='$time', WHCode='$whs', Trntype='$type', StockCode='$StockCode', Shade='$Shade', Bin='$Bin', TrnQty='$trnqty', TrnUom='$uompcs', UomQty='$Rtrnbox', Uom='$uombox', AltTrnQty='$Rtrnpcs', AltTrnUom='$uompcs', UomFactor='1', Line='1', ActDate='$inpTime'");
            if ($insert2) {
                $insert1 = $conf->query("INSERT INTO stktransactions SET
                    StkTrnNum='$StkTrnNum',
                    TrnDate='$inpTime',
                    ActTime='$time',
                    WHCode='$whs',
                    Trntype='$type',
                    CustCode='$custCode',
                    CustName='$custrow->CustName',
                    Address1='$custrow->CustAddr1',
                    Address2='$custrow->CustAddr2',
                    City='$custrow->CustCity',
                    ContactName='$custrow->CustContact',
                    Telephone='$custrow->CustTelp',
                    Reference='$Reference',
                    Narration='$narration',
                    Operator='$operation',
                    Printed='1',
                    ActDate='$actDate',
                    Notation='',
                    NoPolisi='',
                    Memo=''");

                if ($insert1) {
                    if ($type == 'R') {
                        $sqlline = mysqli_query($conf, "SELECT StkTrnNum,StockCode,WHCode,AltTrnUom,Shade,Bin,SUM(TrnQty) AS Pcs FROM stktrndetails WHERE TrnType='R' AND StkTrnNum='$StkTrnNum' 
                        GROUP BY StkTrnNum,StockCode,WHCode,AltTrnUom,Shade,Bin");
                        while ($row = $sqlline->fetch_object()) {
                            $stockcode = $row->StockCode;
                            $whcode = $row->WHCode;
                            $shade = $row->Shade;
                            $bin = $row->Bin;
                            $pcs = $row->Pcs;
                            $AltTrnUom = $row->AltTrnUom;
                            $uniquecode = $whcode . '-' . $stockcode . $shade . $bin . $tahun . $bulan;

                            $calbalance = mysqli_query($conf, "SELECT `StockCode`,`WHCode`,`StkPeriodMonth`,`StkPeriodYear`,`StkAltUomIn` FROM `stkbalance` WHERE StkPeriodMonth='$bulan' and StkPeriodYear='$tahun' and WHCode='$whcode' and StockCode='$stockcode' and Shade='$shade' and Bin='$bin'");
                            $cekrows = mysqli_num_rows($calbalance);
                            $nilaibal = mysqli_fetch_array($calbalance);
                            if ($cekrows > 0) {
                                $nilai_upd_bal = $nilaibal['StkAltUomIn'] + $pcs;
                                $updatebalance = mysqli_query($conf, "UPDATE stkbalance SET StkAltUomIn='$nilai_upd_bal' WHERE StockCode='$stockcode' and WHCode='$whcode' and
                                    StkPeriodMonth='$bulan' and StkPeriodYear='$tahun' and Shade='$shade' and Bin='$bin' ");
                                if (!$updatebalance) {
                                    echo "<script>alert('Update Stkbalance Failed');window.location.href='$host" . "home/receipt;</script>";
                                }
                            } else {
                                $q = mysqli_query($conf, "SELECT StockCode, WHCode, R_Pcs + A_Pcs - I_Pcs AS Beginn FROM ( SELECT StockCode, WHCode , SUM(R_Pcs) AS R_Pcs, SUM(I_Pcs) AS I_Pcs, SUM(A_Pcs) AS A_Pcs FROM ( Select StockCode, WHCode , CASE WHEN TrnType='R' THEN SUM(TrnQty) ELSE 0 END AS R_Pcs , CASE WHEN TrnType='I' THEN SUM(TrnQty) ELSE 0 END AS I_Pcs , CASE WHEN TrnType='A' THEN SUM(TrnQty) ELSE 0 END AS A_Pcs from stktrndetails where TrnType in ('R','I','A') and WHCode='$whcode' and StkTrnNum = '$StkTrnNum' and StockCode='$stockcode' and Shade='$shade' and Bin='$bin' GROUP BY StockCode,WHCode,TrnType ) AS f GROUP BY StockCode,WHCode ) AS g");
                                $begin = mysqli_fetch_assoc($q);
                                $nilbegin = $begin['Beginn'] ?? 0;
                                $updatebalance = mysqli_query($conf, "INSERT INTO stkbalance (StockCode,WHCode,Shade,Bin,StkPeriodMonth,StkPeriodYear,StkAltUomBegin,StkAltUomIn,StkAltUomOut,StkAltUomAdj,StkAltUom,uniquecode) VALUES ('$stockcode','$whcode','$shade','$bin','$bulan','$tahun','$nilbegin','$pcs','0','0','$AltTrnUom','$uniquecode')");
                                if ($updatebalance) {
                                    $stockinv = mysqli_query($conf, "SELECT `StockCode`,`WHCode`,`QtyOnHand`,`Uom`,`LastTrnDate`,`LastTrnTime`,`LastTrnType` FROM `inventory` WHERE StockCode='$stockcode' and WHCode='$whcode' and Shade='$shade' and Bin='$bin'");
                                    $cekinv = mysqli_num_rows($stockinv);
                                    $nilaistockakhir = mysqli_fetch_array($stockinv);
                                    $stkuniq = $whcode . '-' . $stockcode;
                                    if ($cekinv > 0) {
                                        $nilaistock = $nilaistockakhir['QtyOnHand'] + $pcs;
                                        $updateinv = mysqli_query($conf, "UPDATE inventory SET QtyOnHand='$nilaistock',LastTrnDate='$inpTime',LastTrnTime='$time',LastTrnType='R' WHERE StockCode='$stockcode' and WHCode='$whcode' and Shade='$shade' and Bin='$bin' ");
                                        if (!$updateinv) {
                                            echo "<script>alert('Update inventory Failed');window.location.href='$host" . "home/receipt;</script>";
                                            exit();
                                        }
                                    } else {
                                        $updateinv = mysqli_query($conf, "INSERT INTO inventory (StockCode,WHCode,Shade,Bin,QtyOnHand,Uom,LastTrnDate,LastTrnTime,LastTrnType,uniquecode) VALUES ('$stockcode','$whcode','$shade','$bin','$pcs','$AltTrnUom','$inpTime','$time','R','$stkuniq')");
                                        if (!$updateinv) {
                                            echo "<script>alert('Insert inventory Failed');window.location.href='$host" . "home/receipt;</script>";
                                            exit();
                                        }
                                    }
                                } else {
                                    echo "<script>alert('Insert stkbalance Failed');window.location.href='$host" . "home/receipt;</script>";
                                    exit();
                                }
                            }
                        }
                    }
                    unset($_SESSION['custCode']);
                    unset($_SESSION['custName']);
                    unset($_SESSION['reference']);
                    unset($_SESSION['narration']);
                    unset($_SESSION['list']);
                    unset($_SESSION['date']);
                    unset($_SESSION['stockCode']);
                    unset($_SESSION['reference']);
                    unset($_SESSION['description']);
                    unset($_SESSION['shade']);
                    unset($_SESSION['bin']);
                    unset($_SESSION['size']);
                    unset($_SESSION['kw']);
                    unset($_SESSION['rtrnBox']);
                    unset($_SESSION['uombox']);
                    unset($_SESSION['rtrnPcs']);
                    unset($_SESSION['uompcs']);
                } else {
                    echo "<script>alert('Insert to stktransactions Failed');window.location.href='$host" . 'home/' . $parse . "';</script>";
                    exit();
                }
            } else {
                echo "<script>alert('Insert to stktrndetails Failed');window.location.href='$host" . 'home/' . $parse . "';</script>";
                exit();
            }
            echo "<script>alert('Save Success');window.location.href='$host" . 'home/' . $parse . "';</script>";
        }

        if (isset($_POST['list'])) {
            $whs        = $_POST['whs'];
            $date       = $_POST['date'];
            $custCode   = $_POST['custCode'];
            $custName   = $_POST['custName'];
            $reference  = $_POST['reference'];
            $narration  = $_POST['narration'];

            $stockCode  = $_POST['stockCode'];
            $uomfact    = $_POST['uomfact'];
            $description = $_POST['description'];
            $shade      = $_POST['shade'];
            $bin        = $_POST['bin'];
            $rtrnBox    = $_POST['rtrnBox'];
            $uombox     = $_POST['uombox'];
            $rtrnPcs    = $_POST['rtrnPcs'];
            $uompcs     = $_POST['uompcs'];

            $querysm    = $conf->query("SELECT * FROM stockmaster WHERE StockCode='$stockCode'");
            $checkrow   = $querysm->num_rows;
            $rowsm      = $querysm->fetch_object();

            if ($checkrow == 0) {
                echo "<script>alert('Failed to List');window.location.href='$host" . 'home/' . $parse . "';</script>";
            }

            $_SESSION['custCode']   = $custCode;
            $_SESSION['custName']   = $custName;
            $_SESSION['reference']  = $reference;
            $_SESSION['narration']  = $narration;

            $_SESSION['list']       = true;
            $_SESSION['date']       = $date;
            $_SESSION['stockCode']  = $rowsm->StockCode;
            $_SESSION['uomfact']    = $uomfact;
            $_SESSION['description'] = $rowsm->StkDescription;
            $_SESSION['shade']      = $shade;
            $_SESSION['bin']        = $bin;
            $_SESSION['size']       = $rowsm->StkSize;
            $_SESSION['kw']         = $rowsm->StkKw;
            $_SESSION['rtrnBox']    = $rtrnBox;
            $_SESSION['uombox']     = $uombox;
            $_SESSION['rtrnPcs']    = $rtrnPcs;
            $_SESSION['uompcs']     = $uompcs;

            // echo "<script>alert('Create List Success');window.location.href='$host" . 'home/' . $parse . "';</script>";
        }
        ?>
        <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100">
            <table class="table">
                <!-- head -->
                <thead>
                    <tr>
                        <th>StockCode</th>
                        <th>Description</th>
                        <th>Shade</th>
                        <th>Bin</th>
                        <th>Size</th>
                        <th>KW</th>
                        <th>Box</th>
                        <th>Pcs</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (isset($_SESSION['list'])) {
                    ?>
                        <tr>
                            <td><?= $_SESSION['stockCode'] ?? '' ?></td>
                            <td><?= $_SESSION['description'] ?? '' ?></td>
                            <td><?= $_SESSION['shade'] ?? '' ?></td>
                            <td><?= $_SESSION['bin'] ?? '' ?></td>
                            <td><?= $_SESSION['size'] ?? '' ?></td>
                            <td><?= $_SESSION['kw'] ?? '' ?></td>
                            <td><?= $_SESSION['rtrnBox'] ?? '' ?></td>
                            <td><?= $_SESSION['rtrnPcs'] ?? '' ?></td>
                            <td><a href="?cancel">Cancel</a> / <a href="?save">Save</a></td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <?php
    if (isset($_GET['cancel'])) {
        unset($_SESSION['custCode']);
        unset($_SESSION['custName']);
        unset($_SESSION['reference']);
        unset($_SESSION['narration']);
        unset($_SESSION['list']);
        unset($_SESSION['date']);
        unset($_SESSION['stockCode']);
        unset($_SESSION['uomfact']);
        unset($_SESSION['description']);
        unset($_SESSION['shade']);
        unset($_SESSION['bin']);
        unset($_SESSION['size']);
        unset($_SESSION['kw']);
        unset($_SESSION['rtrnBox']);
        unset($_SESSION['uombox']);
        unset($_SESSION['rtrnPcs']);
        unset($_SESSION['uompcs']);

        echo "<script>alert('Cancel Success');window.location.href='$host" . 'home/' . $parse . "';</script>";
    }
    ?>

    <footer class="footer sm:footer-horizontal footer-center bg-base-300 text-base-content p-4">
        <aside>
            <p>Copyright © 2026 - All right reserved by MainDHEX</p>
        </aside>
    </footer>

    <script>
        function openCustomerPopup() {
            window.open(
                '<?= $host ?>popup_customer',
                'popupCustomer',
                'width=900,height=600,scrollbars=yes'
            );
        }

        // terima data dari popup
        window.addEventListener("message", function(event) {
            if (event.data.type === "customer") {
                document.getElementById("custCode").value = event.data.custCode;
                document.getElementById("custName").value = event.data.custName;
            }
        });
    </script>

    <script>
        function openStockPopup() {
            window.open(
                '<?= $host ?>popup_stockcode',
                'popupStock',
                'width=1000,height=600,scrollbars=yes'
            );
        }

        window.addEventListener("message", function(event) {
            if (event.data.type === "stock") {
                document.getElementById("StockCode").value = event.data.StockCode;
                document.getElementById("Description").value = event.data.Description;
                document.getElementById("Shade").value = event.data.Shade;
                document.getElementById("Bin").value = event.data.Bin;
                document.getElementById("UomFactor").value = event.data.UomFactor;
            }
        });
    </script>

    <script src="assets/js/dateTime.js"></script>
    <script src="assets/js/autoClose.js"></script>
    <script src="../assets/js/dateTime.js"></script>
    <script src="../assets/js/autoClose.js"></script>
</body>

</html>