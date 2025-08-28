<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: PUT, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include("helper.php");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    include("../../connect.php");
 
    $input = json_decode(file_get_contents("php://input"), true);
    $id = isset($input['id']) ? $input['id'] : null;

    if ($id) {
        // Cek apakah data exist
        $stmt = $connect->prepare("SELECT * FROM jadwal WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $jadwal = $result->fetch_assoc();

        if ($jadwal == NULL) {
            $array_api = response_json(404, 'Data jadwal tidak ditemukan');
        } else {
            if (isset($input['hari']) && $input['hari'] != "" && 
                isset($input['alasan_tidur']) && $input['alasan_tidur'] != "" && 
                isset($input['waktu_tidur']) && $input['waktu_tidur'] != "") {
                
                $hari = $input['hari'];
                $alasan_tidur = $input['alasan_tidur'];
                $waktu_tidur = $input['waktu_tidur'];

                $stmt = $connect->prepare("UPDATE jadwal SET hari = ?, alasan_tidur = ?, waktu_tidur = ? WHERE id = ?");
                $stmt->bind_param("sssi", $hari, $alasan_tidur, $waktu_tidur, $id);
                
                if ($stmt->execute()) {
                    $array_api = response_json(200, 'Data jadwal berhasil diupdate');
                } else {
                    $array_api = response_json(500, 'Gagal mengupdate data jadwal');
                }
            } else {
                $array_api = response_json(400, 'Semua field harus diisi');
            }
        }
    } else {
        $array_api = response_json(400, 'ID harus disertakan');
    }
} else {
    $array_api = response_json(405, 'Metode tidak diizinkan');
}

echo json_encode($array_api);
?>