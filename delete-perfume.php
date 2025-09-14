<?php
session_start();
require_once 'admin.php';
require_once 'perfume.php';

$admin = new Admin();

if (!$admin->isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: perfumes.php');
    exit();
}

$perfume = new Perfume();

if ($perfume->delete($id)) {
    $_SESSION['success'] = 'Perfume deleted successfully';
} else {
    $_SESSION['error'] = 'Failed to delete perfume';
}

header('Location: perfumes.php');
exit();
?>