<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

// Autoloader for App namespace
spl_autoload_register(function ($class) {
    // Prefix: App\
    $prefix = 'App\\';
    // Adjusted path: app is in the same directory as this index.php
    $base_dir = __DIR__ . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

require_once __DIR__ . '/config/database.php';

// Simple Router
$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

// Map 'dashboard' to DashboardController, 'auth' to AuthController, etc.
// Handle underscores: poli_master -> PoliMaster
$className = str_replace(' ', '', ucwords(str_replace('_', ' ', $page)));
$controllerName = 'App\\Controllers\\' . $className . 'Controller';

// Special case for login redirect if not session
// Special case for login redirect if not session
if (!isset($_SESSION['user_id']) && $page !== 'auth' && $page !== 'setup' && $page !== 'seeder' && $page !== 'display' && $page !== 'landing') {
    // If trying to access dashboard/other protected pages, allow viewing landing instead of forced login
    // BUT if they explicitly asked for dashboard, maybe we should still redirect to login?
    // User requested "Landng page" implying it should be the front door.
    // So if no session, go to landing.
    header("Location: " . base_url('?page=landing'));
    exit;
}

// SINGLE SESSION ENFORCEMENT
if (isset($_SESSION['user_id'])) {
    $stmtToken = $pdo->prepare("SELECT session_token FROM users WHERE id = :id");
    $stmtToken->execute(['id' => $_SESSION['user_id']]);
    $dbToken = $stmtToken->fetchColumn();

    $currentSessionToken = $_SESSION['session_token'] ?? '';

    // If token mismatched or empty in DB (meaning forced logout)
    if ($dbToken !== $currentSessionToken) {
        session_destroy();
        // Redirect with alert for better UX
        header("Location: " . base_url('?page=auth&action=login&error=single_session'));
        exit;
    }
}

if (class_exists($controllerName)) {
    $controller = new $controllerName($pdo); // Inject PDO
    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        echo "Method $action not found in $controllerName";
    }
} else {
    // If controller not found, maybe show login or 404
    if ($page === 'dashboard') {
        // Dashboard controller might not exist yet, redirect to login as fallback
        header("Location: " . base_url('?page=auth&action=login'));
        exit;
    }
    echo "Controller $controllerName not found.";
}
