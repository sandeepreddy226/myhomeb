<?php
// fix_password.php - Fix admin password
define('ROOT_PATH', true);
require_once __DIR__ . '/config/db.php';

$username = 'admin@gmail.com';
$new_password = 'admin@123';

echo "<h2>Fixing Admin Password</h2>";

try {
    // Check if admin exists
    $stmt = $pdo->prepare("SELECT id, username, password FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Generate new hash
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    
    if ($row) {
        // Update existing admin
        $updateStmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = ?");
        $updateStmt->execute([$hashed_password, $username]);
        
        echo "<p style='color:green;'><strong>✅ Password updated successfully!</strong></p>";
        echo "<p>Username: <strong>{$username}</strong></p>";
        echo "<p>Password: <strong>{$new_password}</strong></p>";
        echo "<p>New Hash: <code style='background:#f0f0f0;padding:5px;'>{$hashed_password}</code></p>";
        
        // Verify the password
        if (password_verify($new_password, $hashed_password)) {
            echo "<p style='color:green;'><strong>✅ Password verification successful!</strong></p>";
        }
    } else {
        // Create new admin
        $insertStmt = $pdo->prepare("INSERT INTO admins (username, password, full_name, email, role, is_active) VALUES (?, ?, ?, ?, ?, ?)");
        $insertStmt->execute([$username, $hashed_password, 'Super Admin', $username, 'super_admin', 1]);
        
        echo "<p style='color:green;'><strong>✅ Admin user created successfully!</strong></p>";
        echo "<p>Username: <strong>{$username}</strong></p>";
        echo "<p>Password: <strong>{$new_password}</strong></p>";
        echo "<p>New Hash: <code style='background:#f0f0f0;padding:5px;'>{$hashed_password}</code></p>";
    }
    
    echo "<br><p><a href='login.php'>Go to Login Page</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
}
?>