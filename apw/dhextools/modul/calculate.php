<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculating</title>
</head>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
        text-decoration: none;
    }

    body {
        width: 100%;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #wifi-loader {
        --background: #62abff;
        --front-color: #695CFE;
        --back-color: #c3c8de;
        --text-color: #414856;
        width: 64px;
        height: 64px;
        border-radius: 50px;
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    #wifi-loader svg {
        position: absolute;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    #wifi-loader svg circle {
        position: absolute;
        fill: none;
        stroke-width: 6px;
        stroke-linecap: round;
        stroke-linejoin: round;
        transform: rotate(-100deg);
        transform-origin: center;
    }

    #wifi-loader svg circle.back {
        stroke: var(--back-color);
    }

    #wifi-loader svg circle.front {
        stroke: var(--front-color);
    }

    #wifi-loader svg.circle-outer {
        height: 86px;
        width: 86px;
    }

    #wifi-loader svg.circle-outer circle {
        stroke-dasharray: 62.75 188.25;
    }

    #wifi-loader svg.circle-outer circle.back {
        animation: circle-outer135 1.8s ease infinite 0.3s;
    }

    #wifi-loader svg.circle-outer circle.front {
        animation: circle-outer135 1.8s ease infinite 0.15s;
    }

    #wifi-loader svg.circle-middle {
        height: 60px;
        width: 60px;
    }

    #wifi-loader svg.circle-middle circle {
        stroke-dasharray: 42.5 127.5;
    }

    #wifi-loader svg.circle-middle circle.back {
        animation: circle-middle6123 1.8s ease infinite 0.25s;
    }

    #wifi-loader svg.circle-middle circle.front {
        animation: circle-middle6123 1.8s ease infinite 0.1s;
    }

    #wifi-loader svg.circle-inner {
        height: 34px;
        width: 34px;
    }

    #wifi-loader svg.circle-inner circle {
        stroke-dasharray: 22 66;
    }

    #wifi-loader svg.circle-inner circle.back {
        animation: circle-inner162 1.8s ease infinite 0.2s;
    }

    #wifi-loader svg.circle-inner circle.front {
        animation: circle-inner162 1.8s ease infinite 0.05s;
    }

    #wifi-loader .text {
        position: absolute;
        bottom: -110px;
        display: flex;
        justify-content: center;
        align-items: center;
        text-transform: lowercase;
        font-weight: 500;
        font-size: 20px;
        letter-spacing: 0.2px;
        text-align: center;
    }

    #wifi-loader .text::before,
    #wifi-loader .text::after {
        content: attr(data-text);
    }

    #wifi-loader .text::before {
        color: var(--text-color);
    }

    #wifi-loader .text::after {
        color: var(--front-color);
        animation: text-animation76 3.6s ease infinite;
        position: absolute;
        left: 0;
    }

    @keyframes circle-outer135 {
        0% {
            stroke-dashoffset: 25;
        }

        25% {
            stroke-dashoffset: 0;
        }

        65% {
            stroke-dashoffset: 301;
        }

        80% {
            stroke-dashoffset: 276;
        }

        100% {
            stroke-dashoffset: 276;
        }
    }

    @keyframes circle-middle6123 {
        0% {
            stroke-dashoffset: 17;
        }

        25% {
            stroke-dashoffset: 0;
        }

        65% {
            stroke-dashoffset: 204;
        }

        80% {
            stroke-dashoffset: 187;
        }

        100% {
            stroke-dashoffset: 187;
        }
    }

    @keyframes circle-inner162 {
        0% {
            stroke-dashoffset: 9;
        }

        25% {
            stroke-dashoffset: 0;
        }

        65% {
            stroke-dashoffset: 106;
        }

        80% {
            stroke-dashoffset: 97;
        }

        100% {
            stroke-dashoffset: 97;
        }
    }

    @keyframes text-animation76 {
        0% {
            clip-path: inset(0 100% 0 0);
        }

        50% {
            clip-path: inset(0);
        }

        100% {
            clip-path: inset(0 0 0 100%);
        }
    }
</style>

<body>
    <!-- From Uiverse.io by mobinkakei -->
    <div id="wifi-loader">
        <svg class="circle-outer" viewBox="0 0 86 86">
            <circle class="back" cx="43" cy="43" r="40"></circle>
            <circle class="front" cx="43" cy="43" r="40"></circle>
            <circle class="new" cx="43" cy="43" r="40"></circle>
        </svg>
        <svg class="circle-middle" viewBox="0 0 60 60">
            <circle class="back" cx="30" cy="30" r="27"></circle>
            <circle class="front" cx="30" cy="30" r="27"></circle>
        </svg>
        <svg class="circle-inner" viewBox="0 0 34 34">
            <circle class="back" cx="17" cy="17" r="14"></circle>
            <circle class="front" cx="17" cy="17" r="14"></circle>
        </svg>
        <div class="text" data-text="Starting Balance Calculation"></div>
    </div>
</body>

</html>
<?php
include "conf.php";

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
    <script>
        setTimeout(function() {
            window.location = "../maintenance?result=Success";
        }, 3000); // 5000 ms = 5 detik
    </script>
<?php
} else {
?>
    <script>
        setTimeout(function() {
            window.location = "../maintenance?result=Failed";
        }, 3000); // 5000 ms = 5 detik
    </script>
<?php
}
?>