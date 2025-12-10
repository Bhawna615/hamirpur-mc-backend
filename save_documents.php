<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Database connection
$host = "localhost:3307";
$user = "root";       // your DB username
$password = "";       // your DB password
$dbname = "MC_Hamirpur";

$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]);
    exit();
}

// Check if form data exists
if (!isset($_POST['branch']) || !isset($_FILES['document'])) {
    echo json_encode(["status" => "error", "message" => "Branch or document missing"]);
    exit();
}

$branch = $_POST['branch'];
$document = $_FILES['document'];

// Upload folder
$uploadDir = "uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Generate unique filename
$filename = time() . "_" . basename($document['name']);
$targetFile = $uploadDir . $filename;

// Move uploaded file
if (move_uploaded_file($document['tmp_name'], $targetFile)) {
    // Save record in database (table name escaped using backticks)
    $stmt = $conn->prepare("INSERT INTO `act&rules` (branch, document) VALUES (?, ?)");
    $stmt->bind_param("ss", $branch, $filename);
    
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Document uploaded successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database error: " . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Failed to move uploaded file"]);
}

$conn->close();
?>
