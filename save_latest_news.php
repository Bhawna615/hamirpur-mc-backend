<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include "db.php";

// Read FormData values
$title = isset($_POST["title"]) ? $_POST["title"] : null;
$content = isset($_POST["content"]) ? $_POST["content"] : null;

if (!$title) {
    echo json_encode(["status" => "error", "message" => "Title missing"]);
    exit;
}

$sql = "INSERT INTO latest_news (title, content) VALUES ('$title', '$content')";

if ($conn->query($sql)) {
    echo json_encode(["status" => "success", "message" => "News saved"]);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}
?>
