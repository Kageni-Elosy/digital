<?php
// config-infinity-free-example.php
// Copy this and update with your Infinity Free credentials from cPanel

// ⚠️ IMPORTANT: Get your database details from cPanel
// In cPanel → MySQL Databases, you'll see:
// - Database name (looks like: if0_XXXXXXX_maize_db)
// - Username (looks like: if0_XXXXXXX_maize_user)
// - Your password (what you set)

// LOCAL DEVELOPMENT (XAMPP)
// Uncomment these if you're developing locally:
/*
$host = "localhost";
$dbname = "digital_maize_system";
$username = "root";
$password = "";
*/

// INFINITY FREE PRODUCTION
// Update these with your cPanel MySQL details:
$host = "localhost";  // Keep as localhost for Infinity Free
$dbname = "if0_XXXXXXX_maize_db";  // CHANGE THIS to your database name from cPanel
$username = "if0_XXXXXXX_maize_user";  // CHANGE THIS to your username from cPanel
$password = "your_password_here";  // CHANGE THIS to your password

try {
    // Create PDO connection
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Set error mode
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Optional: Show success message in development
    // echo "✓ Connected to database successfully!";

} catch (PDOException $e) {
    die("❌ Connection failed: " . $e->getMessage());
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
