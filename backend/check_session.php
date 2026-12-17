
<?php
session_start();

header("Content-Type: application/json");

require_once __DIR__ . "/db.php";

if (!isset($_SESSION["user_id"])) {
    echo json_encode([
        "status" => "error",
        "pesan" => "Silakan login terlebih dahulu!"
    ]);
    exit;
}

$id = $_SESSION["user_id"];

$query = mysqli_prepare(
    $conn,
    "SELECT email FROM users WHERE id = ?"
);

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$user = mysqli_fetch_assoc($result);

if ($user) {
    $_SESSION["email"] = $user["email"];

    echo json_encode([
        "status" => "success",
        "email" => $user["email"]
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "pesan" => "Pengguna tidak ditemukan!"
    ]);
}
?>
