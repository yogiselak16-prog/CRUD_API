<?php
header("Content-Type: application/json");
require __DIR__ . "/../db.php";

// Ambil input JSON
$input = json_decode(file_get_contents("php://input"), true);

// Validasi input
if (!is_array($input) || !isset($input["id"]) || !isset($input["username"]) || !isset($input["email"])) {
    echo json_encode([
        "status" => false,
        "message" => "Input tidak valid"
    ]);
    exit;
}

$id = intval($input["id"]);
$username = $input["username"];
$email = $input["email"];

$sql = "UPDATE users SET username='$username', email='$email' WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        "status" => true,
        "message" => "User berhasil diupdate"
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Gagal update user"
    ]);
}
?>
