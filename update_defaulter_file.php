<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

if(!isset($_POST['id']) || !isset($_FILES['file'])) {
    echo json_encode(["message" => "Invalid request"]);
    exit;
}

$id = $_POST['id'];
$originalName = basename($_FILES['file']['name']);
$fileName = time() . "_" . $originalName;
$targetDir = "uploads_defaulters/";
$targetFilePath = $targetDir . $fileName;

if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
}

if(move_uploaded_file($_FILES['file']['tmp_name'], $targetFilePath)) {
    $conn = new mysqli("localhost", "root", "", "mc_hamirpur", 3307);
    if ($conn->connect_error) {
        echo json_encode(["message" => "Database connection failed"]);
        exit;
    }

    $stmt = $conn->prepare("UPDATE defaulter_files SET file_name=?, file_path=? WHERE id=?");
    $stmt->bind_param("ssi", $originalName, $fileName, $id);

    if($stmt->execute()) {
        echo json_encode(["message" => "File updated successfully"]);
    } else {
        echo json_encode(["message" => "Failed to update file"]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["message" => "Failed to upload file"]);
}
?>
