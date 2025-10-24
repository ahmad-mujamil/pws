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
switch ($method) {
    case 'GET':
        $id = isset($_GET['id']) ? trim($_GET['id']) : null;

        if ($id === null || $id === '') {
            getAllProvinsi($conn);
        } else {
            getProvinsiByID($conn, $id);
        }
        break;
    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        createProvinsi($conn, $data);
        break;
    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        $id = isset($_GET['id']) ? trim($_GET['id']) : null;
        if ($id === null || $id === '') {
            jsonResponse(400, [
                'success' => false,
                'message' => 'ID tidak boleh kosong'
            ]);
            exit;
        }
        updateProvinsi($conn,$id, $data);
        break;
    case 'DELETE':
        $id = isset($_GET['id']) ? trim($_GET['id']) : null;
        if ($id === null || $id === '') {
            jsonResponse(400, [
                'success' => false,
                'message' => 'ID tidak boleh kosong'
            ]);
            exit;
        }
        deleteProvinsi($conn, $id);
        break;
    default:
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Method tidak diizinkan. Gunakan GET, POST, PUT, atau DELETE.'
        ]);
        break;
}


$conn->close();


//FUNGSI
function jsonResponse($statusCode, $data)
{
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function createProvinsi($conn, $data)
{
    // Check if data is null or empty
    if ($data === null || !is_array($data)) {
        jsonResponse(400, [
            'success' => false,
            'message' => 'Data JSON tidak valid atau kosong'
        ]);
    }
    
    // Check if nama field exists and is not empty
    if (!isset($data['nama']) || empty(trim($data['nama']))) {
        jsonResponse(400, [
            'success' => false,
            'message' => 'Field nama tidak boleh kosong'
        ]);
    }
    
    $nama = trim($data['nama']);
    $query = $conn->query("INSERT INTO provinsi (nama) VALUES ('$nama')");
    if (!$query) {
        jsonResponse(500, [
            'success' => false,
            'message' => 'Query gagal dijalankan',
            'error'   => $conn->error
        ]);
    }
    jsonResponse(200, [
        'success' => true,
        'message' => 'Provinsi berhasil ditambahkan',
        'data'    => $nama
    ]);
}


function updateProvinsi($conn,$id, $data)
{
    // Check if data is null or empty
    if ($data === null || !is_array($data)) {
        jsonResponse(400, [
            'success' => false,
            'message' => 'Data JSON tidak valid atau kosong'
        ]);
    }
    
    // Check if nama field exists and is not empty
    if (!isset($data['nama']) || empty(trim($data['nama']))) {
        jsonResponse(400, [
            'success' => false,
            'message' => 'Field nama tidak boleh kosong'
        ]);
    }

    $nama = trim($data['nama']);
    $query = $conn->query("UPDATE provinsi SET nama = '$nama' WHERE id = '$id'");
    if (!$query) {
        jsonResponse(500, [
            'success' => false,
            'message' => 'Query gagal dijalankan',
            'error'   => $conn->error
        ]);
    }
    jsonResponse(200, [
        'success' => true,
        'message' => 'Provinsi berhasil diubah',
        'data'    => $data
    ]);
}

function deleteProvinsi($conn, $id)
{
    $query = $conn->query("DELETE FROM provinsi WHERE id = '$id'");
    if (!$query) {
        jsonResponse(500, [
            'success' => false,
            'message' => 'Query gagal dijalankan',
            'error'   => $conn->error
        ]);
    }
    jsonResponse(200, [
        'success' => true,
        'message' => 'Provinsi berhasil dihapus',
        'data'    => ['id' => $id]
    ]);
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