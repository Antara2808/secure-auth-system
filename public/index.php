<?php
require_once '../config/config.php';

// Simple routing based on action parameter
$action = isset($_GET['action']) ? $_GET['action'] : 'home';

switch ($action) {
    case 'login':
        include '../views/auth/login.php';
        break;
    case 'register':
        include '../views/auth/register.php';
        break;
    case 'dashboard':
        include '../views/auth/dashboard.php';
        break;
    case 'logout':
        // Handle logout
        session_start();
        session_destroy();
        header('Location: index.php');
        break;
    default:
        // Default home page
        echo "<h1>Welcome to the Secure Authentication System</h1>";
        echo "<p><a href='index.php?action=login'>Login</a> | <a href='index.php?action=register'>Register</a></p>";
        break;
}