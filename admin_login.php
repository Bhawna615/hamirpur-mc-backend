<?php
// ✅ CORS headers for React frontend
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Content-Type: application/json");

// ✅ Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ✅ Connect to MySQL
$conn = new mysqli("localhost:3307", "root", "", "MC_Hamirpur");
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database Connection Failed"]);
    exit;
}

// ✅ Get JSON POST data
$data = json_decode(file_get_contents("php://input"), true);
$username = trim($data["username"] ?? "");
$email = trim($data["email"] ?? "");
$password = trim($data["password"] ?? "");

// ✅ Validate input
if ($username === "" || $email === "" || $password === "") {
    echo json_encode(["status" => "error", "message" => "Username, Email or Password is empty"]);
    exit;
}

// ✅ Prepare query to check username + email
$stmt = $conn->prepare("SELECT password FROM login WHERE username = ? AND email = ?");
$stmt->bind_param("ss", $username, $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    echo json_encode(["status" => "error", "message" => "Invalid Username or Email"]);
    exit;
}

$row = $result->fetch_assoc();

// ✅ Verify hashed password
if (password_verify($password, $row["password"])) {
    echo json_encode([
        "status" => "success",
        "message" => "Login Successful ✅",
        "username" => $username
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Incorrect Password ❌"]);
}
?>
