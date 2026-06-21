<?php
header("Content-Type: application/json");
include 'database.php';

$sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    noHp VARCHAR(20),
    email VARCHAR(100),
    alamat TEXT,
    jenisPangsit VARCHAR(50),
    levelPedas VARCHAR(20),
    jumlah INT,
    totalHarga DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql)) {
    echo json_encode(["success" => true, "message" => "Tabel orders berhasil dibuat!"]);
} else {
    echo json_encode(["success" => false, "message" => "Gagal: " . $conn->error]);
}
$conn->close();
?>
