<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: DELETE, POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

include 'index.php'; // File koneksi

$method = $_SERVER['REQUEST_METHOD'];
$id = '';
$inputData = []; // Variabel untuk menyimpan data dari body/post

// 1. Ambil Data dari Body (untuk DELETE/PUT/POST JSON/form-urlencoded)
if (in_array($method, ['DELETE', 'PUT', 'POST'])) {
    $input = file_get_contents("php://input");
    if (!empty($input)) {
        // Coba parsing JSON
        $inputData = json_decode($input, true);
        // Jika bukan JSON, coba parsing x-www-form-urlencoded
        if (!$inputData) {
            parse_str($input, $inputData);
        }
    }
    // Cek ID dari data body yang berhasil diparsing
    $id = $inputData['id'] ?? '';
}

// 2. Fallback: Cek ID dari URI (URL Segment: /delete.php/1)
if (empty($id)) {
    $request_uri = $_SERVER['REQUEST_URI'];
    $parts = explode('/', trim($request_uri, '/'));
    $lastSegment = end($parts);
    
    // Periksa jika segmen terakhir adalah ID numerik dan bukan nama file PHP
    if (is_numeric($lastSegment) && $lastSegment != basename($_SERVER['PHP_SELF'])) {
        $id = $lastSegment;
    }
}

// 3. Fallback: Cek ID dari $_POST (untuk POST form biasa yang tidak terdeteksi di langkah 1)
if (empty($id) && $method === 'POST') {
    $id = $_POST['id'] ?? '';
}


// 4. Kalau tetap kosong, kirim error
if (empty($id)) {
    http_response_code(400); // Bad Request
    echo json_encode([
        'isSuccess' => false,
        'message' => 'ID pegawai wajib disertakan.'
    ]);
    exit;
}

// 5. Jalankan query delete
// Konversi ID ke integer untuk binding yang aman
$id = (int) $id; 

$sql = "DELETE FROM employees WHERE id = ?";
$stmt = $con->prepare($sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        'isSuccess' => false,
        'message' => 'Prepare failed: ' . $con->error
    ]);
    exit;
}

$stmt->bind_param("i", $id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    http_response_code(200);
    $response = [
        'isSuccess' => true,
        'message' => 'Berhasil menghapus data pegawai'
    ];
} else {
    http_response_code(404); // Not Found (jika data tidak ditemukan)
    $response = [
        'isSuccess' => false,
        'message' => 'Data tidak ditemukan atau gagal dihapus'
    ];
}

$stmt->close();
echo json_encode($response);
?>