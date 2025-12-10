<?php
// save_citizen_charter.php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// Database connection
$servername = "localhost:3307";
$username = "root"; // your DB username
$password = "";     // your DB password
$dbname = "MC_Hamirpur";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if branch and file are set
if(isset($_POST['branch']) && isset($_FILES['document'])) {
    $branch = $_POST['branch'];
    $file = $_FILES['document'];

    // Upload directory
    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = time() . "_" . basename($file['name']);
    $targetFile = $uploadDir . $fileName;

    // Move uploaded file
    if(move_uploaded_file($file['tmp_name'], $targetFile)) {
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO citizen_charter (branch, document, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("ss", $branch, $fileName);

        if($stmt->execute()) {
            echo "Citizen Charter uploaded successfully.";
        } else {
            echo "Database insertion failed: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Failed to upload file.";
    }
} else {
    echo "Branch or file missing.";
}

$conn->close();
?>
