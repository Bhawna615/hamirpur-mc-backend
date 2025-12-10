<?php
$conn = new mysqli("localhost:3307", "root", "", "mc_hamirpur");

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
