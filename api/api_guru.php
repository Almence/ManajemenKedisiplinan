<?php
include "db.php";

$data = $koneksi->query("SELECT * FROM guru");
$result = [];

while($row = $data->fetch_assoc()) {
    $result[] = $row;
}

echo json_encode($result);
?>