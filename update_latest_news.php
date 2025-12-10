<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include "db.php";

$id = isset($_POST["id"]) ? intval($_POST["id"]) : 0;
$title = isset($_POST["title"]) ? $_POST["title"] : null;
$content = isset($_POST["content"]) ? $_POST["content"] : null;

if ($id <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid ID"]);
    exit;
}

$sql = "UPDATE latest_news SET title='$title', content='$content' WHERE id=$id";

if ($conn->query($sql)) {
    echo json_encode(["status" => "success", "message" => "News updated"]);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}
?>
