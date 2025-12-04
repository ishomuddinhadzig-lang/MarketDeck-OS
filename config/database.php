<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_marketdeck');

// Koneksi Database
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek Koneksi
if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

// Set charset UTF-8
mysqli_set_charset($conn, "utf8");

// Fungsi Helper untuk Query
function query($sql) {
    global $conn;
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        die("Query Error: " . mysqli_error($conn));
    }
    
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    
    return $rows;
}

// Fungsi untuk Escape String
function escape($str) {
    global $conn;
    return mysqli_real_escape_string($conn, $str);
}

// Fungsi untuk mendapatkan 1 row
function queryOne($sql) {
    $result = query($sql);
    return $result ? $result[0] : null;
}

// Fungsi untuk execute query (INSERT, UPDATE, DELETE)
function execute($sql) {
    global $conn;
    $result = mysqli_query($conn, $sql);
    return $result ? mysqli_affected_rows($conn) : false;
}
?>