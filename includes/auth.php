<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

function requireDoctor() {
    requireLogin();
    if ($_SESSION['user_type'] !== 'doctor') {
        header('Location: dashboard.php');
        exit();
    }
}

function requireClient() {
    requireLogin();
    if ($_SESSION['user_type'] !== 'cliente') {
        header('Location: dashboard.php');
        exit();
    }
}

function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'nombre' => $_SESSION['user_name'],
        'email' => $_SESSION['user_email'],
        'tipo' => $_SESSION['user_type'],
        'especialidad' => $_SESSION['user_especialidad'] ?? null
    ];
}

function logout() {
    session_destroy();
    header('Location: login.php');
    exit();
}
?>