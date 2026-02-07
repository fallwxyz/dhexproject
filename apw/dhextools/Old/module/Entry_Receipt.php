<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <title>Code Whs</title>
    <style type="text/css">
        .simple-style {
            font-size: 10px;
            border: 1px solid #CFCFCF;
        }

        .simple-style {
            border-top: 1px solid #CFCFCF;
            border-left: 1px solid #CFCFCF;
            border-right: 0;
            border-bottom: 0;
        }

        .simple-style td,
        .simple-style th {
            border-right: 1px solid #CFCFCF;
            border-bottom: 1px solid #CFCFCF;
            text-align: center;
            padding: 5px 0;
        }

        .simple-style th {
            background-color: #dedede;
            font-size: 120%;
            text-shadow: 0 1px 0 #fff;
        }

        .simple-style tr:nth-child(even) {
            background: #fff;
        }

        .simple-style tr:nth-child(odd) {
            background: #F6F6F6;
        }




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

    <script type="text/javascript">
        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            // Added to allow decimal, period, or delete
            if (charCode == 190 || charCode == 45)
                return true;

            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;
            //onKeyPress="return isNumberKey(event)"
            return true;
        }
    </script>
</head>

<body>
    <?php
    include "connection/connect.php";
    include "jam.php";
    date_default_timezone_set("Asia/Jakarta");
    $tanggal = date("d", time());
    $bulan   = date("m", time());
    $tahun   = date("Y", time());
    $inpTime = $tahun . '-' . $bulan . '-' . $tanggal;
    $tampil2 = date('H:i:s', time());
    $thnreg = substr($tahun, -2);
    //$whcode=trim($_SESSION['loginwhcode']); // harusnya ambil session
    $_SESSION['NoTransaksi'] = "";
    $_SESSION['Rcustwhcode'] = "";
    $_SESSION['Rcustcode'] = "";
    $_SESSION['Rcustname'] = "";
    $_SESSION['Rreference'] = "";
    $_SESSION['Rnotation'] = "";
    $_SESSION['Rdisabled'] = "";

    $whcode = $_SESSION['NoTransaksi'];
    ?>
    <?php
    if (isset($_GET['rxc'])) {
        $sqlrefresh = mysqli_query($conn, "Select StkTrnNum from stktransactions where WHCode='$whcode' and MONTH(ActDate)='$bulan' and TrnType='$kodeentry' and YEAR(ActDate)='$tahun' group by StkTrnNum");
        $trnnum = mysqli_fetch_array($sqlrefresh);
        $_SESSION['NoTransaksi'] = trim($trnnum['StkTrnNum']);
    }


    // start post save
    if (isset($_POST['Rsave'])) {
        if (strlen($_SESSION['loginwhcode']) > 0 && strlen($Rtrnno) > 0) {
            $Rtrnno = trim($_POST['Rtrnno'] ?? '');
            $update1 = mysqli_query($conn, "UPDATE stktransactions SET TrnType='R' WHERE StkTrnNum='$Rtrnno' and TrnType='L'");
            $update2 = mysqli_query($conn, "UPDATE stktrndetails SET TrnType='R' WHERE StkTrnNum='$Rtrnno' and TrnType='L'");
            if ($update2) {
                $sqlline = mysqli_query($conn, "SELECT StkTrnNum,StockCode,WHCode,AltTrnUom,Shade,Bin,SUM(TrnQty) AS Pcs FROM stktrndetails WHERE TrnType='R' AND StkTrnNum='$Rtrnno' 
                GROUP BY StkTrnNum,StockCode,WHCode,AltTrnUom,Shade,Bin");
                while ($insstkbalance = mysqli_fetch_array($sqlline)) {
                    $stockcode = trim($insstkbalance['StockCode']);
                    $whcode = trim($insstkbalance['WHCode']);
                    $shade = trim($insstkbalance['Shade']);
                    $bin = trim($insstkbalance['Bin']);
                    $uniquecode = $whcode . '-' . $stockcode . $shade . $bin . $tahun . $bulan;
                    $calbalance = mysqli_query($conn, "SELECT `StockCode`,`WHCode`,`StkPeriodMonth`,`StkPeriodYear`,`StkAltUomIn` FROM `stkbalance` WHERE StkPeriodMonth='$bulan' and StkPeriodYear='$tahun' and WHCode='$whcode' and StockCode='$stockcode' and Shade='$shade' and Bin='$bin'");
                    $cekrows = mysqli_num_rows($calbalance);
                    $nilaibal = mysqli_fetch_array($calbalance);
                    //proses balance
                    if ($cekrows > 0) {
                        $nilai_upd_bal = $nilaibal['StkAltUomIn'] + $insstkbalance['Pcs'];
                        $updatebalance = mysqli_query($conn, "UPDATE stkbalance SET StkAltUomIn='$nilai_upd_bal' WHERE StockCode='$stockcode' and WHCode='$whcode' and
                        StkPeriodMonth='$bulan' and StkPeriodYear='$tahun' and Shade='$shade' and Bin='$bin' ");
                    } else {
                        $begin = mysqli_fetch_array(mysqli_query($conn, "SELECT 
                        StockCode,
                        WHCode,
                        R_Pcs+ A_Pcs-I_Pcs AS Beginn
                        FROM (
                        
                        SELECT 
                        StockCode,
                        WHCode ,
                        SUM(R_Pcs) AS R_Pcs,
                        SUM(I_Pcs) AS I_Pcs,
                        SUM(A_Pcs) AS A_Pcs
                        FROM (
                        Select 
                        StockCode,
                        WHCode ,
                        CASE WHEN TrnType='R' THEN SUM(TrnQty) ELSE 0 END AS R_Pcs ,
                        CASE WHEN TrnType='I' THEN SUM(TrnQty) ELSE 0 END AS I_Pcs ,
                        CASE WHEN TrnType='A' THEN SUM(TrnQty) ELSE 0 END AS A_Pcs 
                        from stktrndetails where TrnType in ('R','I','A') and WHCode='$whcode' and StkTrnNum<>'$Rtrnno' 
                        and StockCode='$stockcode' and Shade='$shade' and Bin='$bin'
                        GROUP BY StockCode,WHCode,TrnType
                        ) AS f
                        GROUP BY StockCode,WHCode
                        ) AS g"));
                        $nilbegin = $begin['Beginn'];
                        $updatebalance = mysqli_query($conn, "INSERT INTO stkbalance (StockCode,WHCode,Shade,Bin,StkPeriodMonth,StkPeriodYear,StkAltUomBegin,StkAltUomIn,StkAltUomOut,StkAltUomAdj,StkAltUom,uniquecode) VALUES ('$stockcode','$whcode','$shade','$bin','$bulan','$tahun','$nilbegin','$insstkbalance[Pcs]','0','0','$insstkbalance[AltTrnUom]','$uniquecode')");
                    }
                    // end proses balance
                    // proses stocking
                    if ($updatebalance) {
                        $stockinv = mysqli_query($conn, "SELECT `StockCode`,`WHCode`,`QtyOnHand`,`Uom`,`LastTrnDate`,`LastTrnTime`,`LastTrnType` FROM `inventory` WHERE StockCode='$stockcode' and WHCode='$whcode' and Shade='$shade' and Bin='$bin' ");
                        $cekinv = mysqli_num_rows($stockinv);
                        $nilaistockakhir = mysqli_fetch_array($stockinv);
                        $nilaistock = $nilaistockakhir['QtyOnHand'] + $insstkbalance['Pcs'];
                        $stkuniq = $whcode . '-' . $stockcode;
                        if ($cekinv > 0) {
                            $updateinv = mysqli_query($conn, "UPDATE inventory SET QtyOnHand='$nilaistock',LastTrnDate='$inpTime',LastTrnTime='$tampil2',LastTrnType='R' WHERE StockCode='$stockcode' and WHCode='$whcode' and Shade='$shade' and Bin='$bin' ");
                        } else {
                            $updateinv = mysqli_query($conn, "INSERT INTO inventory (StockCode,WHCode,Shade,Bin,QtyOnHand,Uom,LastTrnDate,LastTrnTime,LastTrnType,uniquecode) VALUES ('$stockcode','$whcode','$shade','$bin','$insstkbalance[Pcs]','$insstkbalance[AltTrnUom]','$inpTime','$tampil2','R','$stkuniq')");
                        }
                    } // end proses stocking



                } // end while


            }

            if ($update1) {
    ?>
                <script type="text/javascript">
                    alert("Data berhasil ditambahkan Nomor transaksi <?= $Rtrnno ?>");
                    //  self.close();
                </script>
            <?php

                unset($_SESSION['NoTransaksi']);
                unset($_SESSION['Rreference']);
                unset($_SESSION['Rnotation']);
                unset($_SESSION['Rdate']);
                unset($_SESSION['Rdisabled']);
                unset($_SESSION['Rcustcode']);
                unset($_SESSION['Rcustname']);
                unset($_SESSION['Rcustwhcode']);
            } // end if insert

        } else {
            ?>
            <script type="text/javascript">
                alert("Session is expired , Try again !");
                //  self.close();
            </script>
            <?php
        }
    } // end post save



    if (isset($_POST['Rlist'])) {
        echo "<script>alert('" . $_POST['uombox'] . " | " . $_POST['uompcs'] . "')</script>";
        $Rcustwhcodex = trim(strtoupper($_POST['Rcustwhcode']));
        $Rcustwhcode = trim(str_replace("_", " ", $Rcustwhcodex));
        $Rwhcodex = trim($_POST['Rwhcode']);
        $Rwhcode = trim(str_replace("_", " ", $Rwhcodex));
        $Rlotx = strtoupper(trim($_POST['Rlot']));
        $Rlot = trim(str_replace("_", " ", $Rlotx));
        $Rbinx = strtoupper(trim($_POST['Rbin']));
        $Rbin = trim(str_replace("_", " ", $Rbinx));
        $_SESSION['receipt'] = "receipt";
        $kodeentry = "R";
        $sqlnoreg = mysqli_query($conn, "Select StkTrnNum from stktransactions where WHCode='$Rcustwhcode' and MONTH(ActDate)='$bulan' and TrnType='$kodeentry' and YEAR(ActDate)='$tahun' group by StkTrnNum");
        $jhx = mysqli_num_rows($sqlnoreg);
        $len = strlen($jhx + 1);
        $total1 = $jhx + 1;
        if ($len == 1) {
            $nil = "00";
        } else if ($len == 2) {
            $nil = "0";
        } elseif ($len == 3) {
            $nil = "";
        } else {
            $nil = "000";
        }
        $StkTrnNum = $Rcustwhcode . '/' . $kodeentry . '/' . $thnreg . '/' . $bulan . '/' . $nil . $total1;

        $Rtrnno = trim($_POST['Rtrnno'] ?? '');
        $sqlline = mysqli_query($conn, "Select StkTrnNum from stktrndetails where TrnType='L' and StkTrnNum='$Rtrnno'");
        $queline = mysqli_num_rows($sqlline);
        $line = $queline + 1;
        $RTrnDate = trim($_POST['Rdate']);
        $_SESSION['Rdate'] = $RTrnDate;
        $dTime = $_SESSION['Rdate'];
        $Rtrnboxtest = trim($_POST['Rtrnbox']);
        $Rtrnpcstest = trim($_POST['Rtrnpcs']);
        $Rscodex = trim($_POST['Rscode']);
        $Ruomfact = trim($_POST['uomfact']);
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
        $uomboxn = trim($_POST['uombox']);
        $uombox = trim(str_replace("_", " ", $uomboxn));
        $uompcsx = trim($_POST['uompcs']);
        $uompcs = trim(str_replace("_", " ", $uompcsx));
        $inputqty = $Rtrnbox + $Rtrnpcs;

        $Rcustcodex = trim(strtoupper($_POST['Rcustcode']));
        $Rcustnamex = trim(strtoupper($_POST['Rcustname']));
        $Rcustcode = trim(str_replace("_", " ", $Rcustcodex));
        $Rcustname = trim(str_replace("_", " ", $Rcustnamex));

        $_SESSION['Rcustcode'] = $Rcustcode;
        $_SESSION['Rcustname'] = $Rcustname;
        $_SESSION['Rcustwhcode'] = $Rcustwhcode;
        $Rreference = trim(strtoupper($_POST['Rreference']));
        $_SESSION['Rreference'] = $Rreference;
        $Rnotation = trim(strtoupper($_POST['Rnotation']));
        $_SESSION['Rnotation'] = $Rnotation;

        if (strlen($Rcustwhcode) > 0  && $inputqty <> 0) {
            //cek stock
            $cekawal = mysqli_query($conn, "SELECT `StockCode`,`WHCode`,Shade,Bin, SUM(`QtyOnHand`) AS OnHand FROM `inventory` WHERE StockCode='$Rscode' and WHCode='$Rcustwhcode' and Shade='$Rlot' and Bin='$Rbin' GROUP BY `StockCode`,`WHCode`,Shade,Bin ");
            $hasilcek = mysqli_fetch_array($cekawal);
            $onhand = $hasilcek['OnHand'];
            // end cek stock
            //cek transaksi
            $hastrans = mysqli_query($conn, "SELECT SUM(TrnQty) AS Trn FROM stktrndetails
where StkTrnNum='$StkTrnNum' and StockCode='$Rscode' and WHCode='$Rcustwhcode' and TrnType='L' and Shade='$Rlot' and Bin='$Rbin'");
            $niltrans = mysqli_fetch_array($hastrans);
            $niltrn = $niltrans['Trn'] + $trnqty;
            $nilainol = $onhand + $niltrn;
            //echo"onhand $onhand || nilaitrn $niltrn || nilai nol $nilainol";
            //end cek transaksi 
            if ($nilainol >= 0) {


                $cekins1 = mysqli_query($conn, "Select StkTrnNum from stktransactions where StkTrnNum='$Rtrnno'");
                $cekins2 = mysqli_num_rows($cekins1);

                if ($cekins2 == 0) {
                    $insert1 = mysqli_query($conn, "INSERT INTO stktransactions (StkTrnNum,TrnDate,ActTime,WHCode,Trntype,CustCode,CustName,Address1,Address2,City,ContactName,Telephone,Reference,Narration,Printed,ActDate) VALUES ('$StkTrnNum','$RTrnDate','$tampil2','$Rcustwhcode','L','$Rcustcode','$_SESSION[Rcustname]','$Rreference','$Rnotation','1','$inpTime')");
                    $_SESSION['NoTransaksi'] = $StkTrnNum;
                }

                $insert2 = mysqli_query($conn, "INSERT INTO stktrndetails (StkTrnNum,TrnDate,ActTime,WHCode,Trntype,StockCode,Shade,Bin,TrnQty,TrnUom,UomQty,Uom,AltTrnQty,AltTrnUom,UomFactor,Line,ActDate) VALUES ('$_SESSION[NoTransaksi]','$RTrnDate','$tampil2','$Rcustwhcode','L','$Rscode','$Rlot','$Rbin','$trnqty','$uompcs','$Rtrnbox','$uombox','$Rtrnpcs','$uompcs','$Ruomfact','$line','$inpTime')");

                //$insert=mysqli_query($conn, "INSERT INTO stktrndetails (StkTrnNum,TrnDate,TrnTime,WHCode,Trntype,StockCode,TrnQty,TrnUom,AltTrnQty,AltTrnUom) //VALUES ('$StkTrnNum','$RTrnDate','$tampil2','$Rwhcode','$RtrnType','$Rcustcode','$Rreference','$Rnotation','1','$inpTime')");

            } else {
            ?>
                <script type="text/javascript">
                    alert("Stock Tidak Boleh Negatif");
                    //  self.close();
                    // window.location = window.opener.location.reload();
                </script>
            <?php
            } // end cek stock
        } // end if cek nilai 
        else {
            ?>
            <script type="text/javascript">
                alert("isilah data dengan lengkap");
                //  self.close();
                // window.location = window.opener.location.reload();
            </script>
    <?php
        }
    }
    //membaca no trn pada saat sesi habis
    // end membaca

    // cek sebelum posting


    ?>
    <?php
    $infomd = mysqli_fetch_array(mysqli_query($conn, "select WHDescription from whmaster where WHCode='$_SESSION[loginwhcode]'"));
    $codetrn = $_SESSION['NoTransaksi'];
    $Rcustwhcode = $_SESSION['Rcustwhcode'];
    $cuscode = $_SESSION['Rcustcode'];
    $custname = $_SESSION['Rcustname'];
    $reference = $_SESSION['Rreference'];
    $notation = $_SESSION['Rnotation'];
    $cekdata2 = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM stktrndetails WHERE StkTrnNum='$codetrn'"));
    $dtime = $inpTime;
    //echo"DATAAAA $cekdata2";
    if ($cekdata2 > 0) {
        $_SESSION['btndisabled'] = "";
        $_SESSION['Rdisabled'] = "Readonly='yes''";
        $dTime = $_SESSION['Rdate'];
    } else {
        $_SESSION['btndisabled'] = "disabled='disabled'";
        $dTime = $inpTime;
    }
    ?>


    <form method="post" name="receipt">
        <div id="buttonmenu">
            <div id="colmenu">
                <input type="submit" <?= $_SESSION['btndisabled'] ?> name="Rsave" class="imgClassI" value=""
                    title="save">
            </div>
            <!-- <div id="colmenu"> 
<input type="submit" name="Aedit" class="imgClassE" value="" title="edit">
</div>   -->
        </div>
        <div id="entry">
            <table width="740" height="416" border="0">
                <tr>
                    <td>Warehouse</td>
                    <td>:</td>
                    <td>
                        <input type="text" readonly="yes" name="Rwhcode" size="25" maxlength="50"
                            value="<?= $_SESSION['loginwhcode'] ?>">
                        <input type="hidden" value="R" name="RtrnType" size="5" maxlength="50"> -
                        <input type="text" name="Rmdsesc" style="border:0; background: transparent;" readonly="yes"
                            size="30" maxlength="50" value="<?= $infomd['WHDescription'] ?>">
                    </td>
                </tr>
                <?php if ($cekdata2 > 0) { ?>
                    <tr>
                        <td width="222" height="26">Trn Number </td>
                        <td width="9">:</td>
                        <td width="495">
                            <input type="text" readonly="yes" name="Rtrnno" size="25" maxlength="50"
                                value="<?= $_SESSION['NoTransaksi'] ?>">
                            <?php if (strlen($codetrn) <> 15) { ?>
                                <a href="index.php?page=inventory&x=receipt$rxc=refresh"><img src="pic/refresh.gif"
                                        title="Refresh"></a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
                <tr>
                    <td width="222">Trn Date </td>
                    <td width="9">:</td>
                    <td width="495">
                        <input type="text" readonly="yes" <?php if ($cekdata2 <= 0) {
                                                                echo "id='popup_container'";
                                                            } else {
                                                                echo "";
                                                            } ?> value="<?= $dTime ?>"
                            style="text-transform:uppercase;" placeholder="yyyy-mm-dd" name="Rdate" size="25" />
                    </td>
                </tr>
                <td height="26">Received From</td>
                <td>:</td>
                <td> <input type="text" name="Rcustwhcode" readonly="yes" size="4" value="<?= $Rcustwhcode ?>"
                        maxlength="50"> <input type="text" name="Rcustcode" readonly="yes" size="10"
                        value="<?= $cuscode ?>" maxlength="50">
                    <?php if ($cekdata2 <= 0) { ?>
                        <a href="javascript:void(0)"
                            onClick="window.open('popup_customer.php?s=cust','mypopup','location=0,toolbar=0,width=600,height=650, scrollbars=yes')"><img
                                src="pic/Find.png" title="Find"></a>
                    <?php } else { ?>
                        <a href="javascript:void(0)" onClick="alert('Access Denied')"><img src="pic/Find.png"
                                title="Find"></a>
                    <?php } ?>
                    &nbsp;&nbsp;&nbsp;<input type="text" name="Rcustname" style="border:0; background: transparent;"
                        readonly="yes" value="<?= $custname ?>" size="25" maxlength="50">
                </td>
                </tr>
                <tr>
                    <td>Reference Number </td>
                    <td>:</td>
                    <td> <input type="text" <?= $_SESSION['Rdisabled'] ?> name="Rreference" value="<?= $reference ?>"
                            size="25" maxlength="50"></td>
                </tr>
                <tr>
                    <td height="90" valign="top">Notation</td>
                    <td valign="top">:</td>
                    <td valign="top"><textarea <?= $_SESSION['Rdisabled'] ?> cols="50"
                            name="Rnotation"><?= $notation ?></textarea></td>
                </tr>
                <tr>
                    <td>StockCode </td>
                    <td>:</td>
                    <td>
                        <input type="text" name="Rscode" size="25" maxlength="50" readonly="">
                        <input type="text" name="uomfact" size="25" maxlength="50" readonly="">
                        <a href="javascript:void(0)"
                            onClick="window.open('popup_stockcode.php?s=r','mypopup','location=0,toolbar=0,width=700,height=650, scrollbars=yes')"><img
                                src="pic/Find.png" title="Find"></a>
                    </td>
                </tr>
                <tr>
                    <td>Description </td>
                    <td>:</td>
                    <td>
                        <input type="text" name="Rdesc" size="25" maxlength="50" readonly="" value="">
                        <?php
                        if ($_SESSION['loginwhcode'] <> "PSD") {
                            $hidd = "hidden";
                        } else {
                            $hidd = "text";
                            $pembatas = "||";
                            $Lot = "Shade :";
                            $Bin = "Bin :";
                        ?>
                            <input type="<?= $hidd ?>" name="Rlot" size="6" maxlength="50" value=""> <?= $Bin ?>
                            <input type="<?= $hidd ?>" name="Rbin" size="5" maxlength="50" value="">
                    </td>
                    <?= $pembatas ?> <?= $Lot ?>
                <?php
                        }
                ?>


                </tr>
                <tr>
                    <td>Shade </td>
                    <td>:</td>
                    <td>
                        <input type="text" name="Rlot" size="25" maxlength="50" value="" placeholder="">
                        <input type="text" style="border:0; background: transparent;" name="lot" size="5" maxlength="50"
                            readonly="">
                    </td>
                </tr>
                <tr>
                    <td>Bin </td>
                    <td>:</td>
                    <td>
                        <input type="text" name="Rbin" size="25" maxlength="50" value="" placeholder="">
                        <input type=" text" style="border:0; background: transparent;" name="bin" size="5"
                            maxlength="50" readonly="">
                    </td>
                </tr>
                <tr>
                    <td>TrnQty </td>
                    <td>:</td>
                    <td>
                        <input type="text" name="Rtrnbox" size="25" maxlength="50" value="" placeholder="0"
                            onKeyPress="return isNumberKey(event)">
                        <input type="text" style="border:0; background: transparent;" name="uombox" size="5"
                            maxlength="50" readonly="">
                    </td>
                </tr>
                <tr>
                    <td>AltQty </td>
                    <td>:</td>
                    <td>
                        <input type="text" name="Rtrnpcs" size="25" maxlength="50" value="" placeholder="0"
                            onKeyPress="return isNumberKey(event)">
                        <input type="text" style="border:0; background: transparent;" name="uompcs" size="5"
                            maxlength="50" readonly="">
                    </td>
                </tr>
                <tr>
                    <td height="46">&nbsp;</td>
                    <td>&nbsp;</td>
                    <td><input type="submit" name="Rlist" value="List" size="25"> </td>
                </tr>
            </table>

            <table width="758" border="0" class="simple-style">
                <tr>
                    <th width="17%" scope="col">StockCode</th>
                    <th width="29%" scope="col">Description</th>
                    <th width="8%" scope="col">Shade</th>
                    <th width="8%" scope="col">Bin</th>
                    <th width="10%" scope="col">Size</th>
                    <th width="3%" scope="col">KW</th>
                    <th width="9%" scope="col">Box</th>
                    <th width="11%" scope="col">Pcs</th>
                    <th width="5%" scope="col">Action</th>
                </tr>
                <?php
                $selectdata = mysqli_query($conn, "SELECT id,StkTrnNum,Line,stktrndetails.StockCode,Shade,Bin,stockmaster.StkDescription,StkSize,StkKw,UomQty,AltTrnQty,stktrndetails.UomFactor from stktrndetails 
INNER JOIN stockmaster on stktrndetails.StockCode=stockmaster.StockCode
where StkTrnNum='$codetrn' and stktrndetails.TrnType='L'");

                $totdata = mysqli_query($conn, "SELECT SUM(UomQty) AS Box,SUM(AltTrnQty) AS Pcs FROM stktrndetails
where StkTrnNum='$codetrn' and stktrndetails.TrnType='L'");
                $nildata = mysqli_fetch_array($totdata);
                while ($tampildata = mysqli_fetch_array($selectdata)) {
                ?>
                    <tr>
                        <td><?= $tampildata['StockCode'] ?></td>
                        <td><?= $tampildata['StkDescription'] ?></td>
                        <td><?= $tampildata['Shade'] ?></td>
                        <td><?= $tampildata['Bin'] ?></td>
                        <td><?= $tampildata['StkSize'] ?></td>
                        <td><?= $tampildata['StkKw'] ?></td>
                        <td><?= $tampildata['UomQty'] * 1 ?></td>
                        <td><?= $tampildata['AltTrnQty'] * 1 ?></td>
                        <td><a href="cancel.php?cc=r&trn=<?= $codetrn ?>&sc=<?= $tampildata['StockCode'] ?>&lin=<?= $tampildata['Line'] ?>&id=<?= $tampildata['id'] ?>">Cancel</a>
                        </td>
                    </tr>
                <?php } ?>
                <tr>
                    <td colspan="6" align="left"><strong>Total</strong></td>
                    <td><strong><?= $nildata['Box'] * 1 ?></strong></td>
                    <td><strong><?= $nildata['Pcs'] * 1 ?></strong></td>
                    <td>&nbsp;</td>
                </tr>
            </table>
        </div>
    </form>
</body>

</html>