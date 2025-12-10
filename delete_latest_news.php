<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include "db.php";

$id = isset($_POST["id"]) ? intval($_POST["id"]) : 0;

if ($id <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid ID"]);
    exit;
}

$sql = "DELETE FROM latest_news WHERE id = $id";

if ($conn->query($sql)) {
    echo json_encode(["status" => "success", "message" => "News deleted"]);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}
?>
