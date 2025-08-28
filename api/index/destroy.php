<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
include("helper.php");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    include("../../connect.php");
 
    // Mendapatkan ID dari URL
    $input = json_decode(file_get_contents("php://input"), true);
    $id = isset($input['id']) ? $input['id'] : null;

    if ($id) {
        // Menggunakan prepared statement untuk mencegah SQL injection
        $stmt = $connect->prepare("SELECT * FROM jadwal WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $jadwal = $result->fetch_assoc();

        if ($jadwal != NULL) {
            $stmt = $connect->prepare("DELETE FROM jadwal WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $array_api = response_json(200, "Berhasil menghapus data jadwal");
            } else {
                $array_api = response_json(500, "Gagal menghapus data jadwal");
            }
        } else {
            $array_api = response_json(404, "Jadwal tidak ditemukan");
        }
    } else {
        $array_api = response_json(400, "ID harus disertakan");
    }
} else {
    $array_api = response_json(405, "Metode tidak diizinkan");
}
echo json_encode($array_api);
?>