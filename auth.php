<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/inc/db.php';

function require_login() {
    if (empty($_SESSION['user'])) {
        header('Location: /velocity/login.php');
        exit;
    }
}
function require_admin() {
    if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
        header('Location: /velocity/login.php');
        exit;
    }
}
?>