<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: POST");

// Folder to store images
$uploadDir = "uploads/gallery/";

if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$category = $_POST['category'] ?? '';
$image = $_FILES['image'] ?? null;

if (!$category || !$image) {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
    exit;
}

$filename = time() . "_" . basename($image["name"]);
$relativePath = $uploadDir . $filename;   // Save only relative path in DB
$targetPath = $relativePath;

// Move uploaded file
if (move_uploaded_file($image["tmp_name"], $targetPath)) {

    include "db.php";

    // Save only filename OR relative path (not full path)
    $stmt = $conn->prepare("INSERT INTO gallery (category, image_path) VALUES (?, ?)");
    $stmt->bind_param("ss", $category, $relativePath);

    if ($stmt->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "Image uploaded",
            "image_url" => $relativePath
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "DB error"]);
    }

} else {
    echo json_encode(["status" => "error", "message" => "Upload failed"]);
}
?>
