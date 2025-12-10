<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

$targetDir = "uploads_defaulters/";

if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
}

if(isset($_FILES['file'])) {
    $originalName = basename($_FILES['file']['name']); // Original file name
    $fileName = time() . "_" . $originalName; // Unique server file name
    $targetFilePath = $targetDir . $fileName;

    if(move_uploaded_file($_FILES['file']['tmp_name'], $targetFilePath)) {
        $conn = new mysqli("localhost", "root", "", "mc_hamirpur", 3307);
        if ($conn->connect_error) {
            echo json_encode(["message" => "Database connection failed"]);
            exit;
        }

        $stmt = $conn->prepare("INSERT INTO defaulter_files (file_name, file_path) VALUES (?, ?)");
        $stmt->bind_param("ss", $originalName, $fileName);

        if($stmt->execute()) {
            echo json_encode(["message" => "File uploaded successfully"]);
        } else {
            echo json_encode(["message" => "Failed to save file in database"]);
        }

        $stmt->close();
        $conn->close();
    } else {
        echo json_encode(["message" => "Failed to upload file"]);
    }
} else {
    echo json_encode(["message" => "No file uploaded"]);
}
?>
