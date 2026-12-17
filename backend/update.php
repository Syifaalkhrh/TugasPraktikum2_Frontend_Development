
<?php
session_start();

header("Content-Type: application/json");

require_once __DIR__ . "/db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($_SESSION["user_id"])) {
    echo json_encode([
        "status" => "error",
        "pesan" => "Silakan login terlebih dahulu!"
    ]);
    exit;
}

$email = trim($data["email"] ?? "");
$password = $data["password"] ?? "";
$id = $_SESSION["user_id"];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "status" => "error",
        "pesan" => "Format email tidak valid!"
    ]);
    exit;
}

// Memeriksa email milik pengguna lain
$cek = mysqli_prepare(
    $conn,
    "SELECT id FROM users WHERE email = ? AND id != ?"
);

mysqli_stmt_bind_param($cek, "si", $email, $id);
mysqli_stmt_execute($cek);

$hasil = mysqli_stmt_get_result($cek);

if (mysqli_num_rows($hasil) > 0) {
    echo json_encode([
        "status" => "error",
        "pesan" => "Email sudah digunakan!"
    ]);
    exit;
}

// Jika password kosong, hanya email yang diubah
if ($password == "") {

    $query = mysqli_prepare(
        $conn,
        "UPDATE users SET email = ? WHERE id = ?"
    );

    mysqli_stmt_bind_param($query, "si", $email, $id);

} else {

    $passwordHash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    $query = mysqli_prepare(
        $conn,
        "UPDATE users SET email = ?, password = ? WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $query,
        "ssi",
        $email,
        $passwordHash,
        $id
    );
}

if (mysqli_stmt_execute($query)) {

    $_SESSION["email"] = $email;

    echo json_encode([
        "status" => "success",
        "pesan" => "Berhasil diubah!"
    ]);

} else {

    echo json_encode([
        "status" => "error",
        "pesan" => "Gagal mengubah data!"
    ]);

}
?>
