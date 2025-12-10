<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if(!isset($data['id'])) {
    echo json_encode(["message" => "Invalid request"]);
    exit;
}

$id = $data['id'];

$conn = new mysqli("localhost", "root", "", "mc_hamirpur", 3307);
if ($conn->connect_error) {
    echo json_encode(["message" => "Database connection failed"]);
    exit;
}

// Get file path to delete physical file
$stmt = $conn->prepare("SELECT file_path FROM defaulter_files WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($filePath);
$stmt->fetch();
$stmt->close();

if($filePath && file_exists("uploads_defaulters/".$filePath)) {
    unlink("uploads_defaulters/".$filePath);
}

// Delete from DB
$stmt = $conn->prepare("DELETE FROM defaulter_files WHERE id=?");
$stmt->bind_param("i", $id);

if($stmt->execute()) {
    echo json_encode(["message" => "File deleted successfully"]);
} else {
    echo json_encode(["message" => "Failed to delete file"]);
}

$stmt->close();
$conn->close();
?>
