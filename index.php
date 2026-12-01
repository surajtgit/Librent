<?php
require_once __DIR__ . '/includes/functions.php';

// If user is not logged in, redirect to login page
if (!isset($_SESSION['user_id'])) {
    redirect('login.php');
} else {
    // Redirect based on user role
    if ($_SESSION['role'] === 'Admin') {
        redirect('admin_dashboard.php');
    } else {
        redirect('student_dashboard.php');
    }
}
?>