<form method="post" class="search">
    <input type="text" placeholder="Description" name="text">
    <button type="submit" name="search">Search</button>
    <button type="submit" name="all">See All</button>
</form>
<table border="1" width="100%">
    <tr>
        <th></th>
        <th>Cust Code</th>
        <th>Cust. Name</th>
        <th>Cust Address</th>
        <th>City</th>
        <th>Province</th>
    </tr>

    <?php 
    session_start();
    include "conf.php";
    $whcode = $_SESSION['whcode'];

    if(isset($_POST['search'])){
        $text = $_POST['text'];
    }
    else{
        $text = "";
    }

    $strSQL = "Select custmaster.CustCode,CustName,CustAddr1,CustAddr2,CustCity,CustContact,CustTelp,custmaster.WHCode,Cust_Province_Id,Province,WHDescription,WHCity from custmaster 
    LEFT OUTER JOIN province ON custmaster.Cust_Province_Id=province.Id
    LEFT OUTER JOIN whmaster on custmaster.WHCode = whmaster.WHCode
    where CustName LIKE '%$text%' and custmaster.WHCode LIKE '%$whcode' ORDER BY CustName
    ";

    $query = $conf->query($strSQL);
    while ($rows = mysqli_fetch_assoc($query)): ?>
    
    <tr>
        <td>
            <button onclick="pilih(
                    '<?= $rows['CustCode'] ?>',
                    '<?= $rows['WHCode'] ?>'
                    )">
                    Pilih
            </button>
        </td>
        <td><?= $rows['CustCode'] ?></td>
        <td><?= $rows['CustName'] ?></td>
        <td><?= $rows['CustAddr1'] ?></td>
        <td><?= $rows['CustCity'] ?></td>
        <td>
            <?php 
                $province = $rows['Cust_Province_Id'];
                $querys = $conf->query("SELECT * FROM province WHERE id = '$province'");
                $row = $querys->fetch_object();
                echo $row->Province;
            ?>
    
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<script>
function pilih(custCode, whcode) {
    const opener = window.opener.document;

    opener.getElementById('CustCode').value = custCode;
    opener.getElementById('WHCode').value = whcode;
    window.close();
}
</script>
