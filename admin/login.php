<?php
session_start();

// Allow config includes
define('ROOT_PATH', true);

// Load core config and database
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: ' . ADMIN_URL . 'dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? ($_POST['email'] ?? ''));
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = "Please enter both username and password.";
    } else {
        try {
            // Prepare statement to get admin user
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? AND is_active = 1 LIMIT 1");
            $stmt->execute([$username]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                // DEBUG: Check if password is hashed (uncomment for debugging)
                // echo "Stored hash: " . $row['password'] . "<br>";
                // echo "Hash starts with $2y$: " . (substr($row['password'], 0, 4) === '$2y$' ? 'Yes' : 'No') . "<br>";
                
                // Check if password is hashed or plain text
                if (substr($row['password'], 0, 4) === '$2y$' || substr($row['password'], 0, 4) === '$2a$' || substr($row['password'], 0, 4) === '$2b$') {
                    // Password is hashed - use password_verify
                    if (password_verify($password, $row['password'])) {
                        // Login successful
                        session_regenerate_id(true);
                        
                        $_SESSION['admin_logged_in'] = true;
                        $_SESSION['admin_user'] = $row['username'];
                        $_SESSION['admin_id'] = $row['id'];
                        $_SESSION['admin_full_name'] = $row['full_name'] ?? $row['username'];
                        $_SESSION['admin_role'] = $row['role'] ?? 'admin';

                        // Update last login
                        $updateStmt = $pdo->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?");
                        $updateStmt->execute([$row['id']]);

                        header("Location: " . ADMIN_URL . "dashboard.php");
                        exit;
                    } else {
                        $error = "Invalid credentials. Please try again.";
                    }
                } else {
                    // Password might be plain text (for backward compatibility)
                    if ($password === $row['password']) {
                        // Upgrade to hashed password
                        $newHash = password_hash($password, PASSWORD_DEFAULT);
                        $updateStmt = $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?");
                        $updateStmt->execute([$newHash, $row['id']]);
                        
                        // Login successful
                        session_regenerate_id(true);
                        
                        $_SESSION['admin_logged_in'] = true;
                        $_SESSION['admin_user'] = $row['username'];
                        $_SESSION['admin_id'] = $row['id'];
                        $_SESSION['admin_full_name'] = $row['full_name'] ?? $row['username'];
                        $_SESSION['admin_role'] = $row['role'] ?? 'admin';

                        $updateStmt = $pdo->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?");
                        $updateStmt->execute([$row['id']]);

                        header("Location: " . ADMIN_URL . "dashboard.php");
                        exit;
                    } else {
                        $error = "Invalid credentials. Please try again.";
                    }
                }
            } else {
                $error = "Invalid credentials. Please try again.";
            }
        } catch (PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            $error = "System error. Please try again later.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>css/login.css">
</head>
<body class="login-page">
    <div class="login-layout">
        <section class="login-panel">
            <div class="login-card">
                <div class="login-card-head">
                    <div class="login-brand">
                        <div class="login-brand-mark">
                            <img src="<?php echo ASSETS_URL; ?>images/fav.png" alt="BHCRB Admin">
                        </div>
                        <div class="login-brand-copy">
                            <span class="login-brand-kicker">BHCRB Admin Panel</span>
                            <span class="login-brand-title">Welcome back</span>
                            <span class="login-brand-subtitle">Sign in to continue to the admin panel.</span>
                        </div>
                    </div>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="login-alert">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="post" class="login-form">
                    <label class="login-label" for="username">Username</label>
                    <div class="login-input-wrap">
                        <i class="fas fa-user"></i>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            class="login-input"
                            placeholder="Enter your username"
                            autocomplete="username"
                            required
                            value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                    </div>

                    <label class="login-label" for="password">Password</label>
                    <div class="login-input-wrap login-input-wrap-password">
                        <i class="fas fa-lock"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="login-input"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required>
                        <button type="button" class="login-password-toggle" id="togglePassword" aria-label="Show password">
                            <i class="fas fa-eye-slash"></i>
                        </button>
                    </div>

                    <button type="submit" name="login" class="btn-login">
                        <i class="fas fa-right-to-bracket"></i>
                        <span>Sign In</span>
                    </button>
                </form>

                <div class="login-links">
                    <a href="<?php echo BASE_URL; ?>" class="login-link" target="_blank" rel="noopener noreferrer">
                        <i class="fas fa-arrow-up-right-from-square"></i>
                        <span>Open website</span>
                    </a>
                    <span class="login-link-separator"></span>
                    <span class="login-link-muted">Admin access only</span>
                </div>
            </div>
        </section>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword?.addEventListener('click', function () {
            const icon = this.querySelector('i');
            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';
            icon.classList.toggle('fa-eye-slash', !isPassword);
            icon.classList.toggle('fa-eye', isPassword);
        });

        // Auto-focus on username field
        document.addEventListener('DOMContentLoaded', function() {
            const usernameField = document.getElementById('username');
            if (usernameField) {
                usernameField.focus();
            }
        });
    </script>
</body>
</html>