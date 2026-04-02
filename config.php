<?php
// config.php - Database Configuration
// Load environment variables for deployment

// Get database credentials from environment or use defaults for local development
$host = getenv('DB_HOST') ?: 'localhost';
$dbname = getenv('DB_DATABASE') ?: 'digital_maize_system';
$username = getenv('DB_USERNAME') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';

try {
    // Create PDO connection
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Set error mode
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}


// Helper function to check if user exists
function userExists($conn, $username, $email) {

    $sql = "SELECT id FROM users WHERE username = :username OR email = :email";
    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':username' => $username,
        ':email' => $email
    ]);

    return $stmt->rowCount() > 0;
}


// Helper function to get user details
function getUserDetails($conn, $username) {

    $sql = "SELECT * FROM users WHERE username = :username";
    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':username' => $username
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

?>