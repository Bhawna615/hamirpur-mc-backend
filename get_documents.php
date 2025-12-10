<?php
// Allow requests from React
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Database connection
$host = "localhost:3307";
$user = "root";       // your DB username
$pass = "";           // your DB password
$dbname = "MC_Hamirpur";

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(["error" => $conn->connect_error]);
    exit;
}

// Fetch documents from `act&rules` table
$sql = "SELECT * FROM `act&rules` ORDER BY created_at DESC";
$result = $conn->query($sql);

$documents = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $documents[] = $row;
    }
}

// Return JSON
echo json_encode($documents);
$conn->close();
?>
