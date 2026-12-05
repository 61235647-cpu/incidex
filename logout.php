<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/AuthController.php';

$auth = new AuthController($pdo);
$auth->logout();
header('Location: index.php?page=login');
exit;