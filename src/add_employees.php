<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: PUT, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

include 'index.php';

$id        = $_POST['id'] ?? '';
$name      = trim($_POST['name'] ?? '');
$role      = trim($_POST['role'] ?? '');
$phone     = trim($_POST['phone'] ?? '');
$email     = trim($_POST['email'] ?? '');
// NOTE: You had two lines assigning to $email. I've corrected this to use a new variable for department.
$department = trim($_POST['department'] ?? ''); 

// masukkan ke database
$sql = "INSERT INTO employees (name, role, phone, email, department)
         VALUES ('$name', '$role', '$phone', '$email', '$department')";

if ($con->query($sql)) {
    $response = [
        'isSuccess' => true,
        'message' => 'Berhasil menambahkan pegawai'
    ];
} else {
    $response = [
        'isSuccess' => false,
        'message' => 'Gagal menambahkan pegawai: ' . $con->error
    ];
}

echo json_encode($response);
?>