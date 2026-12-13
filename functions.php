<?php
// RELAY - functions.php
// Shared helper functions used across all pages.

// ---- Session helpers ----

function startSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function currentUser() {
    return $_SESSION['user'] ?? false;
}

function requireLogin() {
    if (!currentUser()) {
        redirect('login.php');
    }
}

// Save user data into the session (called after login or register)
function loginUser($row) {
    $_SESSION['user'] = [
        'id'       => (int)$row['id'],
        'prenom'   => $row['prenom'],
        'nom'      => $row['nom'],
        'email'    => $row['email'],
        'role'     => $row['role'],
        'initials' => Utilisateur::initials($row['prenom'], $row['nom'])
    ];
    session_regenerate_id(true);
}

// ---- Redirect ----

function redirect($url) {
    header('Location: ' . $url, true, 303);
    exit;
}

// ---- Security ----

// Escape output to prevent XSS
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Generate a CSRF token stored in session
function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Return a hidden CSRF input field
function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

// Verify the submitted CSRF token
function checkCsrf() {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals(csrfToken(), $token)) {
        die('Invalid form token. Please go back and try again.');
    }
}

// ---- Input helpers ----

function post($key, $default = '') {
    return trim($_POST[$key] ?? $default);
}

// ---- Flash messages ----

function flash($type, $msg) {
    $_SESSION['flash'][$type] = $msg;
}

function getFlash($type) {
    $msg = $_SESSION['flash'][$type] ?? null;
    unset($_SESSION['flash'][$type]);
    return $msg;
}

// ---- Display helpers ----

// Get CSS avatar color class based on user id (cycles through 5 colors)
function avatarColor($userId) {
    return 'avatar-' . ((int)$userId % 5);
}
