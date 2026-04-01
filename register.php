<?php
require 'db_connection.php';
require 'classes/User.php';

$user = new User($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];

    if ($user->register($login,$password,$email,$first_name,$last_name)) {
        echo "Реєстрація успішна!";
    } else {
        echo "Користувач з таким логіном або email вже існує.";
    }
}
?>

<form method="post">
    Login: <input name="login"><br>
    Password: <input name="password" type="password"><br>
    Email: <input name="email"><br>
    First Name: <input name="first_name"><br>
    Last Name: <input name="last_name"><br>
    <button type="submit">Register</button>
</form>