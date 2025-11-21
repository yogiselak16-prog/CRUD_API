<?php
header("Content-Type: application/json");
require "../db.php";

$sql = "SELECT id, username, email FROM users";
$result = mysqli_query($conn, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode([
    "status" => true,
    "message" => "Data user ditemukan",
    "data" => $data
]);
?>
