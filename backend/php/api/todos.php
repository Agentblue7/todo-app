<?php
header("Content-Type: application/json");

$servername = "db";
$username = "todouser";
$password = "todopass";
$dbname = "todo_app";
$port = 3306;

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(["error" => "Connection failed"]);
  exit;
}
// Execute the SQL query
$sql = "SELECT * FROM `Tasks`;";
$result = $conn->query($sql);

$todos = $result->fetch_all(MYSQLI_ASSOC);
echo json_encode($todos);
?>
