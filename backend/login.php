
<?php
session_start();

header("Content-Type: application/json");

require_once __DIR__ . "/db.php";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    // Mengambil data JSON dari Fetch
    $data = json_decode(file_get_contents("php://input"), true);

    $email = $data["email"] ?? "";
    $password = $data["password"] ?? "";

    if (empty($email) || empty($password)) {
        echo json_encode([
            "status" => "error",
            "pesan" => "Email dan password wajib diisi!"
        ]);
        exit;
    }

    // Mencari akun berdasarkan email
    $query = mysqli_prepare(
        $conn,
        "SELECT * FROM users WHERE email = ?"
    );

    mysqli_stmt_bind_param($query, "s", $email);
    mysqli_stmt_execute($query);

    $result = mysqli_stmt_get_result($query);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["email"] = $user["email"];

        echo json_encode([
            "status" => "success",
            "pesan" => "Login berhasil!"
        ]);

    } else {

        echo json_encode([
            "status" => "error",
            "pesan" => "Email atau password salah!"
        ]);

    }

} catch (Throwable $e) {

    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "pesan" => "Kesalahan PHP: " . $e->getMessage()
    ]);

}
?>
