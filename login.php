<?php
require 'db_connection.php';
require 'classes/User.php';

$user = new User($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'];
    $password = $_POST['password'];

    if ($user->login($login,$password)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Невірний логін або пароль";
    }
}
?>

<form method="post">
    Login: <input name="login"><br>
    Password: <input name="password" type="password"><br>
    <button type="submit">Login</button>
</form>