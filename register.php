<?php
include 'header.php';
$error = '';
if (isset($_POST['submit'])) {
    if ($_POST['password'] !== $_POST['password_reply']) {
        $error = 'пароли не совпадают';
    } else {
        $username = $_POST['username'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $name = $_POST['name'];

        if (empty($username) || empty($password) || empty($name)) {
            $error = 'Пожалуйста, заполните все поля';
        }
        if(!validateEmail($username)){
            if(!validatePhone($username)){
                $error = 'Невалидное поле логина (нужен телефон либо Email)';
            }else{
                $username = validatePhone($username);
            }
        }

        if(empty($error)) {
            try {
                $mysqli = new mysqli("localhost", "root", "root", 'php_schema', 3306);


                $stmt = $mysqli->prepare('SELECT * FROM users WHERE username = ?');
                $stmt->bind_param('s', $username);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows == 0) {
                    $stmt = $mysqli->prepare('INSERT INTO users (username, password, name) VALUES (?, ?, ?)');
                    $stmt->bind_param('sss', $username, $password, $name);
                    $stmt->execute();
                    header('Location: login.php');
                } else {
                    $error = 'Пользователь с таким логином существует' ;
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
}

?>

<body>
<div class="reg-form">
    <h2>Регистрация</h2>
    <!-- Вывод ошибки -->
    <?php if (!empty($error)): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="post" action="register.php">
        <div class="form-group">
            <label for="username">Логин:</label>
            <input type="text" id="username" name="username">
        </div>
        <div class="form-group">
            <label for="name">Имя:</label>
            <input type="text" id="name" name="name">
        </div>
        <div class="form-group">
            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password">
        </div>
        <div class="form-group">
            <label for="password_reply">Повторите пароль:</label>
            <input type="password" id="password_reply" name="password_reply">
        </div>

        <button type="submit" name="submit">Регистрация</button>
    </form>

</div>
</body>
</html>