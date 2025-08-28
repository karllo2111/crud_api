<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: *");
header("Access-Control-Allow-Headers: *");

include("helper.php");

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    include("../../connect.php");
    
    $read = $connect->query("SELECT * FROM jadwal");
    $result = $read->fetch_all(MYSQLI_ASSOC);

    $array_api = response_json(200, 'Berhasil mengambil data', $result);
} else {
    $array_api = response_json(405, 'Metode tidak diizinkan');
}

echo json_encode($array_api);
?>