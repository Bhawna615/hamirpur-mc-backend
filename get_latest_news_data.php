<?php
// get_latest_news_data.php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Database configuration
$servername = "localhost:3307";
$username = "root";         // your DB username
$password = "";             // your DB password
$dbname = "MC_Hamirpur";    // your DB name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed: " . $conn->connect_error]);
    exit();
}

// SQL query to fetch latest news
$sql = "SELECT id, title, content, created_at, updated_at 
        FROM latest_news 
        ORDER BY created_at DESC"; // latest first

$result = $conn->query($sql);

$newsList = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $newsList[] = $row;
    }
}

// Return JSON response
echo json_encode($newsList, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

$conn->close();
?>
