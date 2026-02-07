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
</head>

<body>
    <?php
    include 'header.php'; 
    ?>
    <main>
        <form method="post" class="maintenance">
            <button type="submit" class="hover-r-b" name="calbal">Start Calculate Balance</button>
            <!-- <p id="error"></p> -->
        </form>
    </main>

    <?php
    if (isset($_POST['calbal'])) {
        $balvalue = mysqli_query(
            $conf,
            "SELECT StockCode, WHCode, Shade, Bin, 
MONTH AS ActMonth, YEAR AS ActYear, 
CASE WHEN MONTH <>  '12'
THEN MONTH +1
ELSE 1 
END AS BeginMonth, 
CASE WHEN MONTH <>  '12'
THEN YEAR
ELSE YEAR +1
END AS BeginYear, StockBegin
FROM (

SELECT StockCode, WHCode, Shade, Bin, 
MONTH , YEAR, (
QtyR + QtyA
) - QtyI AS StockBegin
FROM (

SELECT StockCode, WHCode, Shade, Bin, 
MONTH , YEAR, SUM( QtyR ) AS QtyR, SUM( QtyI ) AS QtyI, SUM( QtyA ) AS QtyA
FROM (

SELECT  `StockCode` ,  `WHCode` , Shade, Bin, MONTH( ActDate ) AS 
MONTH , YEAR( ActDate ) AS YEAR, 
CASE WHEN TrnType =  'R'
THEN  `TrnQty` 
ELSE 0 
END AS QtyR, 
CASE WHEN TrnType =  'I'
THEN  `TrnQty` 
ELSE 0 
END AS QtyI, 
CASE WHEN TrnType =  'A'
THEN  `TrnQty` 
ELSE 0 
END AS QtyA
FROM  `stktrndetails` 
WHERE  `TrnType` 
IN (
 'I',  'R',  'A'
)
) AS a
GROUP BY StockCode, WHCode, Shade, Bin, 
MONTH , YEAR
) AS g
) AS 
BEGIN
"
        );
        while ($startcal = mysqli_fetch_array($balvalue)) {
            $StockCode = trim($startcal['StockCode']);
            $WHCode = trim($startcal['WHCode']);
            $Shade = trim($startcal['Shade']);
            $Bin = trim($startcal['Bin']);
            $BeginMonth = trim($startcal['BeginMonth']);
            $BeginYear = trim($startcal['BeginYear']);
            $StockBegin = $startcal['StockBegin'];
            $querybal = mysqli_query($conf, "UPDATE `stkbalance` SET StkAltUomBegin='$StockBegin' WHERE StockCode='$StockCode' and WHCode='$WHCode' and Shade='$Shade' and Bin='$Bin' and StkPeriodMonth='$BeginMonth' and StkPeriodYear='$BeginYear'");
        }
        
        if ($querybal) {
    ?>
            <script type="text/javascript">
                alert("Balancing Selesai!");
                window.location = "<?= $host ?>maintenance";
            </script>
    <?php
        }
        else{
    ?>
            <script type="text/javascript">
                alert("Balancing Gagal!");
                window.location = "<?= $host ?>maintenance";
            </script>
    <?php       
        }
    }
    ?>

    <footer class="footer sm:footer-horizontal footer-center bg-base-300 text-base-content p-4">
        <aside>
            <p>Copyright © 2026 - All right reserved by MainDHEX</p>
        </aside>
    </footer>
    <script src="assets/js/dateTime.js"></script>
    <script src="assets/js/autoClose.js"></script>
</body>

</html>