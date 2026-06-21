<?php
header("Content-Type: application/json");
include 'database.php';
echo json_encode(["success" => true, "message" => "Server dan database OK!"]);
$conn->close();
?>
