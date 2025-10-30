<?php
//Database configuration
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'kf_olx');
define('DB_USER', 'root');
define('DB_PASS', '');

//Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

//Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//Default timezone
date_default_timezone_set('Asia/Jakarta');

//Database connection
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE               => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE    => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES      => false
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

//Execute a query with parameters and return the statement

function query($query, $params = [])
{
    global $pdo;
    try {
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        die("Query execution failed: " . $e->getMessage());
    }
}

function fetch($query, $params = [])
{
    $stmt = query($query, $params);
    return $stmt->fetch();
}

function fetchAll($query, $params = [])
{
    $stmt = query($query, $params);
    return $stmt->fetchAll();
}

function insert($table, $data)
{
    global $pdo;
    $columns = implode(", ", array_keys($data));
    $placeholders = implode(", :", array_keys($data));

    $query = "INSERT INTO $table ($columns) VALUES ($placeholders)";
    $stmt = $pdo->prepare($query);
    $stmt->execute($data);

    return $pdo->lastInsertId();
}

function update($table, $data, $where, $whereParams = [])
{
    global $pdo;
    $set = [];
    foreach ($data as $key => $value) {
        $set[] = "{$key} = :{$key}";
    }
    $set = implode(", ", $set);
    $query = "UPDATE $table SET $set WHERE $where";
    $stmt = $pdo->prepare($query);
    $stmt->execute(array_merge($data, $whereParams));
    return $stmt->rowCount();
}

function delete($table, $where, $whereParams = [])
{
    global $pdo;
    $query = "DELETE FROM $table WHERE $where";
    $stmt = $pdo->prepare($query);
    $stmt->execute($whereParams);
    return $stmt->rowCount();
}

function exists($table, $column, $value)
{
    $sql = "SELECT COUNT(*) as count FROM $table WHERE $column = ?";
    $result = fetch($sql, [$value]);
    return $result['count'] > 0;
}

function redirect($url)
{
    header("Location: $url");
    exit();
}

function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        die("CSRF token verification failed");
    }
}

function uploadFile($file, $targetDir = 'uploads/') {
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $fileName = uniqid() . '.' . $extension;
    $targetFile = $targetDir . $fileName;

    $check = getimagesize($file['tmp_name']);
    if ($check === false) {
        throw new Exception("Invalid image file");
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception("File size exceeds the limit of 5MB");
    }

    $allowedFormats = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($extension, $allowedFormats)) {
        throw new Exception("Invalid file format. Only JPG, JPEG, PNG, and GIF are allowed");
    }

    if (!move_uploaded_file($file['tmp_name'], $targetFile)) {
        throw new Exception("Error uploading file");
    }

    return $targetFile;
}
?>