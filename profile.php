<?php
session_start();

require 'config/db.php';
require 'classes/User.php';

$pdo = getPDO();
$userModel = new User($pdo);

if (!isset($_SESSION['user'])) {
    die("Access denied");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userModel->update($_SESSION['user']['id'], $_POST);
    echo "Updated!";
}
?>

<form method="POST">
    <input name="email" placeholder="Email">
    <input name="first_name" placeholder="First name">
    <input name="last_name" placeholder="Last name">
    <button>Update</button>
</form>

<a href="delete.php">Delete account</a>
