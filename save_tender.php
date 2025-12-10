<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// ---------- Database Connection ----------
$host = "localhost:3307";
$user = "root";
$password = "";
$dbname = "MC_Hamirpur";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(["error" => "DB connection failed!"]));
}

// ---------- Validate Inputs ----------
if (!isset($_POST['branch']) || !isset($_FILES['file'])) {
    echo json_encode(["error" => "Missing inputs"]);
    exit;
}

$branch = $_POST['branch'];
$file = $_FILES['file'];

// ---------- Upload Directory ----------
$uploadDir = "uploads/tenders/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true); // Create directory if it doesn't exist
}

// ---------- Save File ----------
$filename = time() . "_" . basename($file["name"]);
$targetPath = $uploadDir . $filename;

if (move_uploaded_file($file["tmp_name"], $targetPath)) {
    // ---------- Insert Record into DB ----------
    $query = "INSERT INTO tenders (branch, tender_file, created_at) VALUES (?, ?, NOW())";
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        echo json_encode(["error" => "Prepare failed: " . $conn->error]);
        exit;
    }

    $stmt->bind_param("ss", $branch, $filename);
    if ($stmt->execute()) {
        echo json_encode(["success" => "Tender uploaded successfully"]);
    } else {
        echo json_encode(["error" => "Database error: " . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(["error" => "File upload failed"]);
}

$conn->close();
?>
