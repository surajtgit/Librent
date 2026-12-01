<?php
require_once __DIR__ . '/includes/functions.php'; // Includes session_start()

// Clear all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to the login page with a success message
setFlashMessage('success', 'You have been successfully logged out.');
redirect('login.php');
?>