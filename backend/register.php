
<?php
header("Content-Type: application/json");

require_once __DIR__ . "/db.php";

// Mengambil data JSON dari Fetch
$data = json_decode(file_get_contents("php://input"), true);

$email = trim($data["email"] ?? "");
$password = $data["password"] ?? "";

// Memeriksa input
if (empty($email) || empty($password)) {
    echo json_encode([
        "status" => "error",
        "pesan" => "Email dan password wajib diisi!"
    ]);
    exit;
}

// Memeriksa format email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "status" => "error",
        "pesan" => "Format email tidak valid!"
    ]);
    exit;
}

// Memeriksa apakah email sudah terdaftar
$cekEmail = mysqli_prepare(
    $conn,
    "SELECT id FROM users WHERE email = ?"
);

mysqli_stmt_bind_param($cekEmail, "s", $email);
mysqli_stmt_execute($cekEmail);

$hasil = mysqli_stmt_get_result($cekEmail);

if (mysqli_num_rows($hasil) > 0) {

    echo json_encode([
        "status" => "error",
        "pesan" => "Email sudah terdaftar!"
    ]);
    exit;
}

// Mengamankan password
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Menyimpan akun
$query = mysqli_prepare(
    $conn,
    "INSERT INTO users (email, password) VALUES (?, ?)"
);

mysqli_stmt_bind_param($query, "ss", $email, $passwordHash);

if (mysqli_stmt_execute($query)) {

    echo json_encode([
        "status" => "success",
        "pesan" => "Berhasil disimpan!"
    ]);

} else {

    echo json_encode([
        "status" => "error",
        "pesan" => "Registrasi gagal!"
    ]);

}
?>
