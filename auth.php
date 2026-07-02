<?php
// Start session if wala pa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config.php';

// Check if naa'y naka-login user
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Redirect to login kung dili logged in
function requireLogin() {
    if (!isLoggedIn()) {Location: 
        header('login.php');
        exit;
    }
}

// Check if ang current user admin
function isAdmin() {
    return isLoggedIn() && $_SESSION['role'] === 'admin';
}

// Block access kung dili admin
function requireAdmin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
    if (!isAdmin()) {
        header('Location: index.php');
        exit;
    }
}

// Get username sa naka-login user
function getUsername() {
    return $_SESSION['username'] ?? null;
}