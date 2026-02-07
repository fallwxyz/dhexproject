

<form method="post" class="search">
    <input type="text" placeholder="Description" name="text">
    <button type="submit" name="search">Search</button>
    <button type="submit" name="all">See All</button>
</form>
<table border="1" width="100%">
    <tr>
        <th></th>
        <th>StockCode</th>
        <th>Description</th>
        <th>Shade</th>
        <th>Bin</th>
        <th>Size</th>
        <th>KW</th>
        <th>Box</th>
        <th>Pcs</th>
    </tr>

    <?php
    include "conf.php";
    if(isset($_POST['search'])){
        $text = $_POST['text'];
    }
    else{
        $text = "";
    }

    $query = $conf->query("Select * from stockmaster left outer join inventory on stockmaster.StockCode = inventory.StockCode where StkDescription LIKE '%$text%' ORDER BY StkDescription");
    while ($rows = mysqli_fetch_assoc($query)) {
        $stockcode = $rows['StockCode'];
        $querys = $conf->query("SELECT Shade, Bin FROM stktrndetails WHERE StockCode = '$stockcode' LIMIT 1");
        $row = $querys->fetch_object();
        
        $Uom = trim($rows["Uom"] ?? '');
        $AltUom = trim($rows["AlternateUom"] ?? '');
        $QtyOnHand = (float) ($rows["QtyOnHand"] ?? 0);
        $UomFactor = (float) ($rows["UomFactor"] ?? 1);

        if ($UomFactor > 0) {
          $boxxx = floor($QtyOnHand / $UomFactor);
          $pcsxx = ($QtyOnHand % $UomFactor);
        } else {
          $boxxx = 0;
          $pcsxx = 0;
        }

    ?>
        <tr>
            <td>
                <button onclick="pilih(
                    '<?= $rows['StockCode'] ?>',
                    '<?= addslashes($rows['StkDescription']) ?>',
                    '<?= $row->Shade ?? '' ?>',
                    '<?= $row->Bin ?? '' ?>'
                    )">
                    Pilih
                </button>
            </td>
            <td><?= $rows['StockCode'] ?></td>
            <td><?= $rows['StkDescription'] ?></td>
            <td><?= $row->Shade ?? '-' ?></td>
            <td><?= $row->Bin ?? '-' ?></td>
            <td><?= $rows['StkSize'] ?></td>
            <td><?= $rows['StkKw'] ?></td>
            <td><?= floor($QtyOnHand / $UomFactor); ?></td>
            <td><?php $pcss = (($QtyOnHand / $UomFactor) - floor($QtyOnHand / $UomFactor)) * $UomFactor;
              echo "$pcss"; ?></td>
        </tr>
    <?php } ?>
</table>

<script>
function pilih(stockCode, description, shade, bin) {
    const opener = window.opener.document;

    opener.getElementById('StockCode').value = stockCode;
    opener.getElementById('Description').value = description;
    opener.getElementById('Shade').value = shade;
    opener.getElementById('Bin').value = bin;

    window.close();
}
</script>