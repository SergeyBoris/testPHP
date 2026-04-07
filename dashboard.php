<?php
include 'header.php';
session_start();
$current_username = '';
$current_name = '';
$error = '';
$success = '';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
if (!$user_id) {
    header('Location: login.php');
    exit();
} else {
    try {
        $mysqli = new mysqli("localhost", "root", "root", 'php_schema', 3306);


        $stmt = $mysqli->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->bind_param('i', $user_id);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $current_username = $row['username'];
        $current_name = $row['name'];
        if (isset($_POST['edit'])) {
            if ($_POST['password'] !== $_POST['password_reply']) {
                $error = 'пароли не совпадают';
            }
            if ($_POST['username'] !== $current_username && empty($error)) {
                if (!validateEmail($_POST['username'])) {
                    if (!validatePhone($_POST['username'])) {
                        $error = 'Невалидное поле логина (нужен телефон либо Email)';
                    } else {
                        $valid_username = validatePhone($_POST['username']);
                    }
                }
                if (empty($error)) {
                    $stmt = $mysqli->prepare('UPDATE users SET username = ? WHERE id = ? ');
                    $stmt->bind_param('si', $_POST['username'], $user_id);
                    $stmt->execute();
                    $success = 'Логин изменен успешно';
                    $current_username = $_POST['username'];
                }

            }
            if ($_POST['name'] !== $current_name && empty($error)) {
                $stmt = $mysqli->prepare('UPDATE users SET name = ? WHERE id = ? ');
                $stmt->bind_param('si', $_POST['name'], $user_id);
                $stmt->execute();
                $success = 'Имя изменено успешно';
                $current_name = $_POST['name'];

            }
            if (!empty($_POST['password']) && empty($error)) {
                $enc_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $stmt = $mysqli->prepare('UPDATE users SET password = ? WHERE id = ? ');
                $stmt->bind_param('si', $enc_password, $user_id);
                sleep(3);
                $stmt->execute();
                $success = 'Пароль изменен успешно';

            }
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


?>
<body>
<div class="reg-form">
    <h2>Мои данные</h2>
    <!-- Вывод ошибки -->
    <?php if (!empty($error)): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <form method="post" action="dashboard.php">
        <div class="form-group">
            <label for="username">Логин:</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($current_username); ?>">
        </div>
        <div class="form-group">
            <label for="name">Имя:</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($current_name); ?>">
        </div>
        <div class="form-group">
            <label for="password">Пароль:</label>
            <input type="password" id="password" name="password">
        </div>
        <div class="form-group">
            <label for="password_reply">Повторите пароль:</label>
            <input type="password" id="password_reply" name="password_reply">
        </div>

        <button type="submit" name="edit">Изменить</button>
    </form>

</div>
</body>
</html>