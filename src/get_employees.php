<?php

header("Access-Control-Allow-Origin: header");
header("Access-Control-Allow-Origin: *");

include 'index.php';

$sql = "SELECT * FROM employees";
$result = $con->query($sql);

if($result->num_rows > 0) {
    $response['isSuccess'] = true;
    $response['message'] = "Berhasil Menampilkan Berita";
    $response['data'] = array();
    while ($row = $result->fetch_assoc()) {
        $response['data'][] = $row;
    }
} else {
    $response['isSuccess'] = false;
    $response['message'] = "Data Pegawai masih kosong"; // Pesan disesuaikan
    $response['data'] = []; // <- INI SOLUSINYA (atau array())
}

echo json_encode($response);

?>
