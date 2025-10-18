<?php

header("Access-Control-Allow-Origin: header");
header("Access-Control-Allow-Origin: *");

include 'index.php';

$username = $_POST['username'];
$password = $_POST['password'];
$email    = $_POST['email'];
$fullname    = $_POST['fullname'];


// masukkan ke database
$sql = "INSERT INTO user (username, password, email, fullname)
        VALUES ('$username', '$password', '$email', '$fullname')";

if ($con->query($sql)) {
    $response = [
        'isSuccess' => true,
        'message' => 'Berhasil menambahkan user'
    ];
} else {
    $response = [
        'isSuccess' => false,
        'message' => 'Gagal menambahkan user: ' . $con->error
    ];
}

echo json_encode($response);
?>