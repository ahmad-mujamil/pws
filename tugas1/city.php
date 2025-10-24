<?php

// Database connection function
function getConnection() {
    $conn = new mysqli("localhost", "root", null, "webservices");
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// CREATE - Add new city
function createCity($nama, $provinsi_id) {
    $conn = getConnection();
    
    // Validate input
    if (empty($nama) || empty($provinsi_id)) {
        return array("success" => false, "message" => "Nama dan provinsi_id tidak boleh kosong");
    }
    
    // Check if provinsi exists
    $checkProvinsi = $conn->prepare("SELECT id FROM provinsi WHERE id = ?");
    $checkProvinsi->bind_param("i", $provinsi_id);
    $checkProvinsi->execute();
    $result = $checkProvinsi->get_result();
    
    if ($result->num_rows == 0) {
        $conn->close();
        return array("success" => false, "message" => "Provinsi dengan ID tersebut tidak ditemukan");
    }
    
    $stmt = $conn->prepare("INSERT INTO city (nama, provinsi_id) VALUES (?, ?)");
    $stmt->bind_param("si", $nama, $provinsi_id);
    
    if ($stmt->execute()) {
        $newId = $conn->insert_id;
        $conn->close();
        return array("success" => true, "message" => "City berhasil ditambahkan", "id" => $newId);
    } else {
        $conn->close();
        return array("success" => false, "message" => "Gagal menambahkan city: " . $conn->error);
    }
}

// READ - Get all cities
function getAllCities() {
    $conn = getConnection();
    
    $sql = "SELECT c.id, c.nama, c.provinsi_id, p.nama as provinsi_nama 
            FROM city c 
            LEFT JOIN provinsi p ON c.provinsi_id = p.id 
            ORDER BY c.nama";
    
    $result = $conn->query($sql);
    
    if ($result) {
        $cities = array();
        while ($row = $result->fetch_assoc()) {
            $cities[] = $row;
        }
        $conn->close();
        return array("success" => true, "data" => $cities);
    } else {
        $conn->close();
        return array("success" => false, "message" => "Gagal mengambil data city: " . $conn->error);
    }
}

// READ - Get city by ID
function getCityById($id) {
    $conn = getConnection();
    
    $stmt = $conn->prepare("SELECT c.id, c.nama, c.provinsi_id, p.nama as provinsi_nama 
                           FROM city c 
                           LEFT JOIN provinsi p ON c.provinsi_id = p.id 
                           WHERE c.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $city = $result->fetch_assoc();
        $conn->close();
        return array("success" => true, "data" => $city);
    } else {
        $conn->close();
        return array("success" => false, "message" => "City dengan ID tersebut tidak ditemukan");
    }
}

// UPDATE - Update city
function updateCity($id, $nama, $provinsi_id) {
    $conn = getConnection();
    
    // Validate input
    if (empty($nama) || empty($provinsi_id)) 
        return array("success" => false, "message" => "Nama dan provinsi_id tidak boleh kosong");

    
    // Check if city exists
    $checkCity = $conn->prepare("SELECT id FROM city WHERE id = ?");
    $checkCity->bind_param("i", $id);
    $checkCity->execute();
    $cityResult = $checkCity->get_result();
    
    if ($cityResult->num_rows == 0) {
        $conn->close();
        return array("success" => false, "message" => "City dengan ID tersebut tidak ditemukan");
    }

    // Check if provinsi exists
    $checkProvinsi = $conn->prepare("SELECT id FROM provinsi WHERE id = ?");
    $checkProvinsi->bind_param("i", $provinsi_id);
    $checkProvinsi->execute();
    $provinsiResult = $checkProvinsi->get_result();
    
    if ($provinsiResult->num_rows == 0) {
        $conn->close();
        return array("success" => false, "message" => "Provinsi dengan ID tersebut tidak ditemukan");
    }
    
    $stmt = $conn->prepare("UPDATE city SET nama = ?, provinsi_id = ? WHERE id = ?");
    $stmt->bind_param("sii", $nama, $provinsi_id, $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $conn->close();
            return array("success" => true, "message" => "City berhasil diupdate");
        } else {
            $conn->close();
            return array("success" => false, "message" => "Tidak ada perubahan data");
        }
    } else {
        $conn->close();
        return array("success" => false, "message" => "Gagal mengupdate city: " . $conn->error);
    }
}

// DELETE - Delete city
function deleteCity($id) {
    $conn = getConnection();
    
    // Check if city exists
    $checkCity = $conn->prepare("SELECT id FROM city WHERE id = ?");
    $checkCity->bind_param("i", $id);
    $checkCity->execute();
    $result = $checkCity->get_result();
    
    if ($result->num_rows == 0) {
        $conn->close();
        return array("success" => false, "message" => "City dengan ID tersebut tidak ditemukan");
    }
    
    // Check if city has districts (foreign key constraint)
    $checkDistricts = $conn->prepare("SELECT id FROM district WHERE city_id = ?");
    $checkDistricts->bind_param("i", $id);
    $checkDistricts->execute();
    $districtResult = $checkDistricts->get_result();
    
    if ($districtResult->num_rows > 0) {
        $conn->close();
        return array("success" => false, "message" => "Tidak dapat menghapus city karena masih memiliki district");
    }
    
    $stmt = $conn->prepare("DELETE FROM city WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $conn->close();
            return array("success" => true, "message" => "City berhasil dihapus");
        } else {
            $conn->close();
            return array("success" => false, "message" => "Gagal menghapus city");
        }
    } else {
        $conn->close();
        return array("success" => false, "message" => "Gagal menghapus city: " . $conn->error);
    }
}


// Handle HTTP requests based on method
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // READ - Get city data
        $id = $_GET['id'] ?? '';
        if ($id) {
            echo json_encode(getCityById($id));
        } else {
            echo json_encode(getAllCities());
        }
        break;
        
    case 'POST':
        // CREATE - Add new city
        $nama = $_POST['nama'] ?? '';
        $provinsi_id = $_POST['provinsi_id'] ?? '';
        echo json_encode(createCity($nama, $provinsi_id));
        break;
        
    case 'PUT':
        // UPDATE - Update city
        $data = json_decode(file_get_contents("php://input"), true);

        $id = $data['id'] ?? '';
        $nama = $data['nama'] ?? '';
        $provinsi_id = $data['provinsi_id'] ?? '';
        echo json_encode(updateCity($id, $nama, $provinsi_id));
        break;
        
    case 'DELETE':
        // DELETE - Delete city
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data['id'] ?? '';
        echo json_encode(deleteCity($id));
        break;
        
    default:
        http_response_code(405);
        echo json_encode(array("success" => false, "message" => "Method tidak diizinkan"));
}

?>
