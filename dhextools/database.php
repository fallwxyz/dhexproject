<?php
if(!isset($_SESSION['db_config'])){
    header("Location: /authentication");   
}
$conn = db();

$exclude = [
    'information_schema',
    'mysql',
    'performance_schema',
    'sys'
];

$query = "SHOW DATABASES";
$result = $conn->query($query);

$databases = [];

while ($row = $result->fetch_assoc()) {
    if (!in_array($row['Database'], $exclude)) {
        $databases[] = $row['Database'];
    }
}
?>
