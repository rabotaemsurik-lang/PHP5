<?php
require 'db_connection.php';
require 'classes/User.php';
session_start();
$user = new User($pdo);

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $password = $_POST['password'] ?: null;

    $user->update($id,$email,$first_name,$last_name,$password);
    echo "Дані оновлено!";
}

// Отримати поточні дані
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch();
?>

<form method="post">
    Email: <input name="email" value="<?= htmlspecialchars($data['email']) ?>"><br>
    First Name: <input name="first_name" value="<?= htmlspecialchars($data['first_name']) ?>"><br>
    Last Name: <input name="last_name" value="<?= htmlspecialchars($data['last_name']) ?>"><br>
    New Password (optional): <input name="password" type="password"><br>
    <button type="submit">Update</button>
</form>