<?php
session_start();

if (isset($_SESSION['user'])) {
    echo "Hello, " . $_SESSION['user']['login'];
    echo "<br><a href='profile.php'>Profile</a>";
    echo "<br><a href='logout.php'>Logout</a>";
} else {
    ?>
    <form method="POST" action="login.php">
        <input name="login" placeholder="Login">
        <input name="password" type="password" placeholder="Password">
        <button type="submit">Login</button>
    </form>

    <a href="register.php">Register</a>
    <?php
}