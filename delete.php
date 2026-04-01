<?php
require 'db_connection.php';
require 'classes/User.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user = new User($pdo);
$user->delete($_SESSION['user_id']);

header("Location: register.php");
exit;