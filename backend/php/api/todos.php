<?php

$array = ["laptop", "desktop", "tablet", "smartphone"];

header("Content-Type: application/json");
echo json_encode($array);
?>
