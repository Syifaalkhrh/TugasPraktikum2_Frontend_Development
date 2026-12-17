
<?php
session_start();

header("Content-Type: application/json");

// Menghapus seluruh data session
session_unset();
session_destroy();

echo json_encode([
    "status" => "success",
    "pesan" => "Logout berhasil!"
]);
?>
