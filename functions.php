<?php
// Konfigurasi API
define('API_BASE_URL', 'http://localhost:8080');
define('ADMIN_USERNAME', 'admin');  // Ganti dengan username admin yang valid
define('ADMIN_PASSWORD', 'admin123'); // Ganti dengan password admin yang valid

// Fungsi untuk call API
function callAPI($method, $url, $data = false, $headers = []) {
    $curl = curl_init();
    
    // Set default headers untuk autentikasi admin
    $defaultHeaders = [
        'username: ' . ADMIN_USERNAME,
        'password: ' . ADMIN_PASSWORD
    ];
    $headers = array_merge($defaultHeaders, $headers);
    
    switch ($method) {
        case "POST":
            curl_setopt($curl, CURLOPT_POST, 1);
            if ($data) {
                curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
                $headers[] = 'Content-Type: application/json';
            }
            break;
        case "PUT":
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
            if ($data) {
                curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
                $headers[] = 'Content-Type: application/json';
            }
            break;
        case "DELETE":
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "DELETE");
            break;
        default:
            if ($data)
                $url = sprintf("%s?%s", $url, http_build_query($data));
    }
    
    curl_setopt($curl, CURLOPT_URL, API_BASE_URL . $url);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
    
    $result = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);
    
    return [
        'status' => $httpCode,
        'data' => json_decode($result, true)
    ];
}

// Fungsi untuk memeriksa session admin
function checkAdminSession() {
    session_start();
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header("Location: login.php");
        exit();
    }
}

// Fungsi untuk menampilkan pesan
function displayMessage() {
    if (isset($_SESSION['message'])) {
        $type = $_SESSION['message_type'] ?? 'info';
        echo '<div class="alert alert-'.$type.'">'.$_SESSION['message'].'</div>';
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
}
?>