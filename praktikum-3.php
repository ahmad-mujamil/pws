<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost","root",null,"webservices");
  
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Koneksi database gagal',
        'error' => $conn->connect_error
    ]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan. Gunakan GET.'
    ]);
    exit;
}

$id = isset($_GET['id']) ? trim($_GET['id']) : null;

if ($id === null || $id === '') {
    getAllProvinsi($conn);
} else {
    getProvinsiByID($conn, $id);
}

$conn->close();


//FUNGSI
function jsonResponse($statusCode, $data)
{
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function getAllProvinsi($conn)
{

    $result = $conn->query("SELECT * FROM provinsi");

    if (!$result) {
        jsonResponse(500, [
            'success' => false,
            'message' => 'Query gagal dijalankan',
            'error'   => $conn->error
        ]);
    }

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    jsonResponse(200, [
        'success' => true,
        'data'    => $data
    ]);
}


function getProvinsiByID($conn, $id)
{

    $query = $conn->query("SELECT * FROM provinsi WHERE id = '$id'");
    if (!$query) {
        jsonResponse(500, [
            'success' => false,
            'message' => 'Query gagal dijalankan',
            'error'   => $conn->error
        ]);
    }

    $data = $query->fetch_assoc();
    jsonResponse(200, [
            'success' => true,
            'data'    => $data
        ]);
 
}

?>