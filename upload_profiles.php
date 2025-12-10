<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json");

// Database connection
$conn = new mysqli("localhost:3307", "root", "", "mc_hamirpur");
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "DB Connection Failed"]);
    exit();
}

try {
    $targetDir = "uploads/profiles/";

    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // Get inputs
    $name = $_POST["name"] ?? "";
    $post = $_POST["post"] ?? "";

    if ($name == "" || $post == "") {
        throw new Exception("Name and Post are required");
    }

    $imageName = null;

    // IMAGE UPLOAD
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $imageName = $post . "_" . time() . "_" . basename($_FILES["image"]["name"]);
        $imagePath = $targetDir . $imageName;

        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $imagePath)) {
            throw new Exception("Failed to upload image");
        }
    } else {
        throw new Exception("Profile image is required");
    }

    // INSERT INTO DB
    $stmt = $conn->prepare("INSERT INTO profiles (name, post, image) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $post, $imageName);

    if (!$stmt->execute()) {
        throw new Exception("Database insert failed: " . $stmt->error);
    }

    echo json_encode([
        "status" => "success",
        "message" => "Profile uploaded successfully",
        "name" => $name,
        "post" => $post,
        "image" => $imageName
    ]);
    exit;

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
    exit;
}
?>
