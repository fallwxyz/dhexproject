<?php 
function rp($value){
    return "Rp " . number_format($value, 0, ',', '.');
}

function nr($data){
    return $data->num_rows ?? 0;
}
?>