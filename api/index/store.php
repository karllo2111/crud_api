<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
include("helper.php");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include("../../connect.php");
    
    $data = json_decode(file_get_contents("php://input"), true);
    if ($data != NULL) {
        if (isset($data['hari']) && $data['hari'] != "" && 
            isset($data['alasan_tidur']) && $data['alasan_tidur'] != "" && 
            isset($data['waktu_tidur']) && $data['waktu_tidur'] != "") {
            
            $hari = $data['hari'];
            $alasan_tidur = $data['alasan_tidur'];
            $waktu_tidur = $data['waktu_tidur'];

            // Menggunakan prepared statement untuk mencegah SQL injection
            $stmt = $connect->prepare("INSERT INTO jadwal (hari, alasan_tidur, waktu_tidur) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $hari, $alasan_tidur, $waktu_tidur);
            
            if ($stmt->execute()) {
                $array_api = response_json(201, 'Berhasil menambah jadwal tidur');
            } else {
                $array_api = response_json(500, 'Gagal menambah jadwal tidur');
            }
        } else {
            $array_api = response_json(400, 'Semua field harus diisi');
        }
    } else {
        $array_api = response_json(400, 'Data tidak valid');
    }
} else {
    $array_api = response_json(405, 'Metode tidak diizinkan');
}

echo json_encode($array_api);
?>