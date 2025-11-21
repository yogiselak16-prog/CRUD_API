<?php
header("Content-Type: application/json");
require __DIR__ . "/../db.php";


$input = json_decode(file_get_contents("php://input"), true);


if (!isset($input["id"]) || empty($input["id"])) {
    echo json_encode([
        "status" => false,
        "message" => "ID user tidak ditemukan"
    ]);
    exit;
}

$id = intval($input["id"]);

$sql = "DELETE FROM users WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => true, "message" => "User berhasil dihapus"]);
} else {
    echo json_encode(["status" => false, "message" => "Gagal menghapus user"]);
}
?>
