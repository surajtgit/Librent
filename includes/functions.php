<?php
// Force display errors for troubleshooting (can be removed in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start a session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Gets the base URL of the application.
 * This function dynamically determines the base URL, including port and project folder.
 * @return string The base URL (e.g., "http://localhost:8080/PROJECT/").
 */
function getBaseUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST']; // This includes the port if not default (e.g., localhost:8080)
    $script_name = $_SERVER['SCRIPT_NAME']; // e.g., /PROJECT/signup.php
    $script_dir = dirname($script_name); // e.g., /PROJECT
    
    // Ensure the base URL ends with a slash
    return $protocol . "://" . $host . rtrim($script_dir, '/') . '/';
}


/**
 * Redirects to a specified URL, prepending the base URL if it's a relative path.
 * @param string $path The path to redirect to (e.g., 'login.php' or 'admin_dashboard.php').
 */
function redirect($path) {
    // Get the base URL dynamically
    $base_url = getBaseUrl();

    // Check if the path is already an absolute URL (e.g., starts with http/https)
    if (filter_var($path, FILTER_VALIDATE_URL)) {
        header("Location: " . $path);
    } else {
        // Prepend the base URL for relative paths
        header("Location: " . $base_url . $path);
    }
    exit();
}

/**
 * Hashes a password for secure storage.
 * @param string $password The plain text password.
 * @return string The hashed password.
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * Verifies a password against a hash.
 * @param string $password The plain text password.
 * @param string $hash The stored hash.
 * @return bool True if the password matches, false otherwise.
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Sets a flash message to be displayed on the next page load.
 * @param string $type 'success' or 'error'
 * @param string $message The message content.
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = ['type' => $type, 'content' => $message];
}

/**
 * Displays and clears any flash message.
 */
function displayFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message_type = $_SESSION['flash_message']['type'];
        $message_content = $_SESSION['flash_message']['content'];
        echo "<div class='message $message_type'>$message_content</div>";
        unset($_SESSION['flash_message']); // Clear the message after display
    }
}
?>