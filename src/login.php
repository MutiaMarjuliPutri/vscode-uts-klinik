<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include 'index.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$response = [];

if (empty($username) || empty($password)) {
    $response = [
        'isSuccess' => false,
        'message' => 'Username dan password wajib diisi!'
    ];
    echo json_encode($response);
    exit;
}

$stmt = $con->prepare("SELECT * FROM user WHERE username = ? AND password = ?");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $response = [
        'isSuccess' => true,
        'message' => 'Berhasil Login',
        'data' => $result->fetch_assoc()
    ];
} else {
    $response = [
        'isSuccess' => false,
        'message' => 'Username atau password salah'
    ];
}

echo json_encode($response);
?>