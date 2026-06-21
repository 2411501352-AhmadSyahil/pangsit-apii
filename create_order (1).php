<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
include 'database.php';

$nama         = $_POST['nama'] ?? '';
$noHp         = $_POST['noHp'] ?? '';
$alamat       = $_POST['alamat'] ?? '';
$jenisPangsit = $_POST['jenisPangsit'] ?? '';
$levelPedas   = $_POST['levelPedas'] ?? '';
$jumlah       = $_POST['jumlah'] ?? '';
$totalHarga   = $_POST['totalHarga'] ?? '0';

if(empty($nama) || empty($noHp) || empty($jumlah)) {
    echo json_encode(["success" => false, "message" => "Data tidak lengkap!"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO orders (nama, noHp, email, alamat, jenisPangsit, levelPedas, jumlah, totalHarga) VALUES (?, ?, '', ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $nama, $noHp, $alamat, $jenisPangsit, $levelPedas, $jumlah, $totalHarga);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Pesanan berhasil ditambahkan!"]);
} else {
    echo json_encode(["success" => false, "message" => "Gagal: " . $stmt->error]);
}
$stmt->close();
$conn->close();
?>
