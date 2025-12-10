<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mc_hamirpur";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    die(json_encode(["error" => "DB connection failed"]));
}

// Select all necessary columns
$sql = "SELECT id, file_name, file_path, uploaded_at, created_at FROM defaulter_files ORDER BY created_at DESC";
$result = $conn->query($sql);

$files = [];
if ($result) {
    while($row = $result->fetch_assoc()) {
        $files[] = $row;
    }
}

echo json_encode($files);
$conn->close();
?>
