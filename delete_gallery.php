<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: POST, GET");

// Database Connect
$conn = new mysqli("localhost:3307", "root", "", "mc_hamirpur");

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "DB Error: " . $conn->connect_error]));
}

// Accept ID from POST or GET
$id = $_POST['id'] ?? $_GET['id'] ?? null;

if (!$id) {
    echo json_encode(["status" => "error", "message" => "Missing ID"]);
    exit;
}

// Get image name
$res = $conn->query("SELECT image_path FROM gallery WHERE id='$id'");
$row = $res->fetch_assoc();

if (!$row) {
    echo json_encode(["status" => "error", "message" => "Item not found"]);
    exit;
}

$image = $row['image_path'];

// Delete image file
if (!empty($image) && file_exists("uploads/gallery/" . $image)) {
    unlink("uploads/gallery/" . $image);
}

// Delete DB record
$delete = $conn->query("DELETE FROM gallery WHERE id='$id'");

if ($delete) {
    echo json_encode(["status" => "success", "message" => "Image deleted successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Delete failed"]);
}
?>
