<?php
header("Content-Type: application/json");
require "../db.php";

$input = json_decode(file_get_contents("php://input"), true);

$username = $input["username"];
$email    = $input["email"];
$password = password_hash($input["password"], PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, email, password)
        VALUES ('$username', '$email', '$password')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => true, "message" => "User berhasil ditambahkan"]);
} else {
    echo json_encode(["status" => false, "message" => "Gagal menambah user"]);
}
?>
