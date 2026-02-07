<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <title>Calculate Balance</title>
</head>

<body>
<?php
    if (isset($_POST['calbal'])) {

        $balvalue = mysqli_query(
            $conn,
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
            $querybal = mysqli_query($conn, "UPDATE `stkbalance` SET StkAltUomBegin='$StockBegin' WHERE StockCode='$StockCode' and WHCode='$WHCode' and Shade='$Shade' and Bin='$Bin' and StkPeriodMonth='$BeginMonth' and StkPeriodYear='$BeginYear'");
        }
        
        if ($querybal) {
    ?>
            <script type="text/javascript">
                alert("Balancing Selesai!");
                window.location = "#tabs-1";
            </script>
    <?php
        }
        else{
    ?>
            <script type="text/javascript">
                alert("Balancing Gagal!");
                window.location = "#tabs-1";
            </script>
    <?php       
        }
    }
    ?>
    <form method="post" name="calculate">
        <input type="submit" value="Start Calculate Balance" name="calbal" />
    </form>
</body>

</html>