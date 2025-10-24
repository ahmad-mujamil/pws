<?php

// Database connection function
function getConnection() {
    $conn = new mysqli("localhost", "root", null, "webservices");
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// CREATE - Add new district
function createDistrict($nama, $city_id) {
    $conn = getConnection();
    
    // Validate input
    if (empty($nama) || empty($city_id)) 
        return array("success" => false, "message" => "Nama dan city_id tidak boleh kosong");
 
    
    // Check if city exists
    $checkCity = $conn->prepare("SELECT id FROM city WHERE id = ?");
    $checkCity->bind_param("i", $city_id);
    $checkCity->execute();
    $result = $checkCity->get_result();
    
    if ($result->num_rows == 0) {
        $conn->close();
        return array("success" => false, "message" => "City dengan ID tersebut tidak ditemukan");
    }
    
    $stmt = $conn->prepare("INSERT INTO district (nama, city_id) VALUES (?, ?)");
    $stmt->bind_param("si", $nama, $city_id);
    
    if ($stmt->execute()) {
        $newId = $conn->insert_id;
        $conn->close();
        return array("success" => true, "message" => "District berhasil ditambahkan", "id" => $newId);
    } else {
        $conn->close();
        return array("success" => false, "message" => "Gagal menambahkan district: " . $conn->error);
    }
}

// READ - Get all districts
function getAllDistricts() {
    $conn = getConnection();
    
    $sql = "SELECT d.id, d.nama, d.city_id, c.nama as city_nama, p.nama as provinsi_nama 
            FROM district d 
            LEFT JOIN city c ON d.city_id = c.id 
            LEFT JOIN provinsi p ON c.provinsi_id = p.id 
            ORDER BY d.nama";
    
    $result = $conn->query($sql);
    
    if ($result) {
        $districts = array();
        while ($row = $result->fetch_assoc()) {
            $districts[] = $row;
        }
        $conn->close();
        return array("success" => true, "data" => $districts);
    } else {
        $conn->close();
        return array("success" => false, "message" => "Gagal mengambil data district: " . $conn->error);
    }
}

// READ - Get district by ID
function getDistrictById($id) {
    $conn = getConnection();
    
    $stmt = $conn->prepare("SELECT d.id, d.nama, d.city_id, c.nama as city_nama, p.nama as provinsi_nama 
                           FROM district d 
                           LEFT JOIN city c ON d.city_id = c.id 
                           LEFT JOIN provinsi p ON c.provinsi_id = p.id 
                           WHERE d.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $district = $result->fetch_assoc();
        $conn->close();
        return array("success" => true, "data" => $district);
    } else {
        $conn->close();
        return array("success" => false, "message" => "District dengan ID tersebut tidak ditemukan");
    }
}

// UPDATE - Update district
function updateDistrict($id, $nama, $city_id) {
    $conn = getConnection();
    
    // Validate input
    if (empty($nama) || empty($city_id)) 
        return array("success" => false, "message" => "Nama dan city_id tidak boleh kosong");
 
    
    // Check if district exists
    $checkDistrict = $conn->prepare("SELECT id FROM district WHERE id = ?");
    $checkDistrict->bind_param("i", $id);
    $checkDistrict->execute();
    $districtResult = $checkDistrict->get_result();
    
    if ($districtResult->num_rows == 0) {
        $conn->close();
        return array("success" => false, "message" => "District dengan ID tersebut tidak ditemukan");
    }
 
    // Check if city exists
    $checkCity = $conn->prepare("SELECT id FROM city WHERE id = ?");
    $checkCity->bind_param("i", $city_id);
    $checkCity->execute();
    $cityResult = $checkCity->get_result();
    
    if ($cityResult->num_rows == 0) {
        $conn->close();
        return array("success" => false, "message" => "City dengan ID tersebut tidak ditemukan");
    }
    
    $stmt = $conn->prepare("UPDATE district SET nama = ?, city_id = ? WHERE id = ?");
    $stmt->bind_param("sii", $nama, $city_id, $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $conn->close();
            return array("success" => true, "message" => "District berhasil diupdate");
        } else {
            $conn->close();
            return array("success" => false, "message" => "Tidak ada perubahan data");
        }
    } else {
        $conn->close();
        return array("success" => false, "message" => "Gagal mengupdate district: " . $conn->error);
    }
}

// DELETE - Delete district
function deleteDistrict($id) {
    $conn = getConnection();
    
    // Check if district exists
    $checkDistrict = $conn->prepare("SELECT id FROM district WHERE id = ?");
    $checkDistrict->bind_param("i", $id);
    $checkDistrict->execute();
    $result = $checkDistrict->get_result();
    
    if ($result->num_rows == 0) {
        $conn->close();
        return array("success" => false, "message" => "District dengan ID tersebut tidak ditemukan");
    }
    
    $stmt = $conn->prepare("DELETE FROM district WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $conn->close();
            return array("success" => true, "message" => "District berhasil dihapus");
        } else {
            $conn->close();
            return array("success" => false, "message" => "Gagal menghapus district");
        }
    } else {
        $conn->close();
        return array("success" => false, "message" => "Gagal menghapus district: " . $conn->error);
    }
}


// Handle HTTP requests based on method
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // READ - Get district data
        $id = $_GET['id'] ?? '';
        if ($id) {
            echo json_encode(getDistrictById($id));
        } else {
            echo json_encode(getAllDistricts());
        }
        break;
        
    case 'POST':
        // CREATE - Add new district
        $nama = $_POST['nama'] ?? '';
        $city_id = $_POST['city_id'] ?? '';
        echo json_encode(createDistrict($nama, $city_id));
        break;
        
    case 'PUT':
        // UPDATE - Update district
        $data = json_decode(file_get_contents("php://input"), true);

        $id = $data['id'] ?? '';
        $nama = $data['nama'] ?? '';
        $city_id = $data['city_id'] ?? '';
        echo json_encode(updateDistrict($id, $nama, $city_id));
        break;
        
    case 'DELETE':
        // DELETE - Delete district
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data['id'] ?? '';
        echo json_encode(deleteDistrict($id));
        break;
        
    default:
        http_response_code(405);
        echo json_encode(array("success" => false, "message" => "Method tidak diizinkan"));
}

?>
