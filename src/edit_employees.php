<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: PUT, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

include 'index.php'; // file koneksi

// ambil ID dari URL, contoh: edit_pegawai.php/4
$request_uri = $_SERVER['REQUEST_URI'];
$parts = explode('/', trim($request_uri, '/'));
$id = end($parts);

// baca body dari PUT
$input = json_decode(file_get_contents("php://input"), true);

// fallback kalau pakai x-www-form-urlencoded (bukan JSON)
if (!$input) {
    parse_str(file_get_contents("php://input"), $input);
}

$name      = trim($input['name'] ?? '');
$role      = trim($input['role'] ?? '');
$phone    = trim($input['phone'] ?? '');
$email = trim($input['email'] ?? '');
$department = trim($input['department'] ?? '');

$response = [];

// validasi
if (empty($id)) {
    echo json_encode([
        'isSuccess' => false,
        'message' => 'ID user wajib disertakan'
    ]);
    exit;
}

if (empty($name) || empty($role)) {
    echo json_encode([
        'isSuccess' => false,
        'message' => 'Nama dan role wajib diisi'
    ]);
    exit;
}



$sql = "UPDATE employees SET name = ?, role = ?, phone = ?, email = ?, department = ? WHERE id = ?";
$stmt = $con->prepare($sql);

if (!$stmt) {
    echo json_encode([
        'isSuccess' => false,
        'message' => 'Prepare failed: ' . $con->error
    ]);
    exit;
}


$stmt->bind_param("sssssi", $name, $role, $phone, $email, $department, $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        $response = [
            'isSuccess' => true,
            'message' => 'Berhasil mengupdate user'
        ];
    } else {
        $response = [
            'isSuccess' => false,
            'message' => 'Tidak ada perubahan atau ID tidak ditemukan'
        ];
    }
} else {
    $response = [
        'isSuccess' => false,
        'message' => 'Gagal mengupdate user: ' . $stmt->error
    ];
}

$stmt->close();
echo json_encode($response);
?>
