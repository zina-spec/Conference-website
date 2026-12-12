
<?php
session_start();

require_once __DIR__ . '/../config/database.php';

// Accept POST requests only.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    $_SESSION['login_error'] = 'Please enter your username and password.';
    header('Location: login.php');
    exit;
}

try {
    $stmt = $pdo->prepare(
        "SELECT admin_id, username, password_hash, is_active
         FROM admin_users
         WHERE username = :username
         LIMIT 1"
    );

    $stmt->execute([':username' => $username]);
    $admin = $stmt->fetch();

    if (
        !$admin ||
        !$admin['is_active'] ||
        !password_verify($password, $admin['password_hash'])
    ) {
        $_SESSION['login_error'] = 'Invalid username or password.';
        header('Location: login.php');
        exit;
    }

    // Prevent session fixation.
    session_regenerate_id(true);

    $_SESSION['admin_id'] = $admin['admin_id'];
    $_SESSION['admin_username'] = $admin['username'];

    // Record the successful login.
    $update = $pdo->prepare(
        "UPDATE admin_users
         SET last_login = NOW()
         WHERE admin_id = :admin_id"
    );

    $update->execute([':admin_id' => $admin['admin_id']]);

    header('Location: dashboard.php');
    exit;

} catch (PDOException $e) {
    error_log($e->getMessage());

    $_SESSION['login_error'] = 'A system error occurred. Please try again.';
    header('Location: login.php');
    exit;
}
