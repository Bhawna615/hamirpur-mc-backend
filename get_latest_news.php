<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

include "db.php";

$sql = "SELECT * FROM latest_news ORDER BY id DESC";
$result = $conn->query($sql);

$news = [];

while ($row = $result->fetch_assoc()) {
    $news[] = $row;
}

echo json_encode($news);
?>
