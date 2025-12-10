<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json");

$conn = new mysqli("localhost:3307", "root", "", "mc_hamirpur");
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "DB connection failed"]);
    exit;
}

$id = $_POST['id'] ?? null;
$category = $_POST['category'] ?? null;

if (!$id || !$category) {
    echo json_encode(["status" => "error", "message" => "Missing ID or category"]);
    exit;
}

// Get existing image_path
$res = $conn->query("SELECT image_path FROM gallery WHERE id='$id'");
if (!$res || $res->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Record not found"]);
    exit;
}

$row = $res->fetch_assoc();
$oldImage = $row['image_path'];
$newImageName = $oldImage;

// Handle new image upload
if (!empty($_FILES['image']['name'])) {
    $file = $_FILES['image'];
    $newImageName = "uploads/gallery/" . time() . "_" . basename($file["name"]);
    $targetPath = __DIR__ . "/" . $newImageName;

    if (move_uploaded_file($file["tmp_name"], $targetPath)) {
        // Delete old image
        if (!empty($oldImage) && file_exists(__DIR__ . "/" . $oldImage)) {
            unlink(__DIR__ . "/" . $oldImage);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Image upload failed"]);
        exit;
    }
}

// Update database
$update = $conn->query("UPDATE gallery SET category='$category', image_path='$newImageName' WHERE id='$id'");

if ($update) {
    echo json_encode(["status" => "success", "message" => "Gallery updated successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Update failed: " . $conn->error]);
}
?>
