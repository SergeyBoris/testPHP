<?php

include 'header.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    if(!validateEmail($username)){
        if(!validatePhone($username)){
            $error = 'Невалидное поле логина (нужен телефон либо Email)';
        }else{
            $username = validatePhone($username);
        }
    }

    if (empty($username) || empty($password)) {
        $error = 'Пожалуйста, заполните все поля';
    } else {
        try {
            $mysqli = new mysqli('localhost', 'root', 'root', 'php_schema', 3306);


            $stmt = $mysqli->prepare('SELECT * FROM users WHERE username = ?');
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $result = $stmt->get_result();

            $user = $result->fetch_assoc();
            if ($result->num_rows !== 0 && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Неверный логин или пароль';
            }
        } catch (Exception $e) {
            echo '<div class="error-message">';
            echo 'Извините, в данный момент сервис недоступен. Мы уже работаем над устранением проблемы.';
            echo '</div>';
            exit;
        }
        $stmt->close();
        $mysqli->close();
    }
}
?>
<!DOCTYPE html>
<html lang="ru">

<body>
<div class="login-form">
    <h2>Авторизация</h2>
    <?php if (!empty($error)): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="post" action="login.php">
        <div class="form-group">
            <label for="username">Логин:</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit">Войти</button>
    </form>
    <br>
    <form action="register.php" method="get" style="display: inline;">
        <button type="submit" class="btn-register">Зарегистрироваться</button>
    </form>

</div>
</body>
</html>