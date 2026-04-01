<?php
class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Реєстрація користувача
    public function register($login, $password, $email, $first_name, $last_name) {
        // Перевірка, чи користувач існує
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE login=? OR email=?");
        $stmt->execute([$login, $email]);
        if ($stmt->fetch()) {
            return false; // користувач вже існує
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO users (login,password,email,first_name,last_name) VALUES (?,?,?,?,?)");
        $stmt->execute([$login, $hashed, $email, $first_name, $last_name]);
        return true;
    }

    // Логін
    public function login($login, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE login=?");
        $stmt->execute([$login]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['login'] = $user['login'];
            return true;
        }
        return false;
    }

    // Редагування профілю
    public function update($id, $email, $first_name, $last_name, $password=null) {
        if ($password) {
            $password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare("UPDATE users SET email=?, first_name=?, last_name=?, password=? WHERE id=?");
            $stmt->execute([$email,$first_name,$last_name,$password,$id]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE users SET email=?, first_name=?, last_name=? WHERE id=?");
            $stmt->execute([$email,$first_name,$last_name,$id]);
        }
    }

    // Видалення профілю
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id=?");
        $stmt->execute([$id]);
        session_destroy();
    }
}