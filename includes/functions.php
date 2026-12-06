<!-- functions used througpout the project-->

<?php
// Shared helpers for session access, form security, and safe HTML output.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function require_login() {
    if (empty($_SESSION['username'])) {
        header('Location: login_page.php');
        exit;
    }
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_valid() {
    return isset($_POST['csrf_token']) && hash_equals(csrf_token(), (string)$_POST['csrf_token']);
}

function flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function take_flash() {
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

function page_start($title) {
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<meta name="theme-color" content="#101f3c">';
    echo '<title>' . e($title) . ' | Zoey\'s Library</title>';
    echo '<link rel="stylesheet" href="includes/style.css">';
    echo '<script src="includes/navigation.js" defer></script>';
    echo '</head><body>';
}

function page_end() {
    echo '</body></html>';
}
