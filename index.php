<?php
include 'header.php';
function runDockerCompose()
{
    $containerName = 'php'; // избегаем имени 'php' — оно может конфликтовать
    $rootPassword = 'root'; // надёжный пароль
    $port = 3306; // используем другой порт, чтобы избежать конфликтов


    // Очистка: останавливаем и удаляем старый контейнер, если он есть
//    shell_exec("docker stop $containerName 2>/dev/null");
//    shell_exec("docker rm $containerName 2>/dev/null");

    $command = "docker run --name $containerName " .
        "-e MYSQL_ROOT_PASSWORD=$rootPassword " .
        "-e MYSQL_DATABASE=php_schema " .
        "-p $port:3306 " . // проброс на порт 3307 хоста
        "-v clean_mysql_data:/var/lib/mysql " .
        "-d mysql:latest";

    $output = shell_exec($command . ' 2>&1');
    echo $output;


}

function killAndRemoveContainer($containerName)
{
    echo "Попытка остановить контейнер $containerName...<br>";

    // Корректная остановка
    $stopResult = shell_exec("docker stop $containerName 2>&1");
    echo $stopResult . "<br>";

    // Принудительная остановка, если не получилось
    if (strpos($stopResult, 'Error') !== false) {
        echo "Корректная остановка не удалась. Принудительно убиваем контейнер...<br>";
        $killResult = shell_exec("docker kill $containerName 2>&1");
        echo $killResult . "<br>";
    }

    // Удаление контейнера
    echo "Удаляем контейнер...<br>";
    $rmResult = shell_exec("docker rm $containerName 2>&1");
    echo $rmResult . "<br>";
    $cleanResult = shell_exec("docker volume rm clean_mysql_data 2>&1");
    echo $cleanResult . "<br>";
}

if (isset($_GET['submit'])) {
    killAndRemoveContainer("php");

    runDockerCompose();
    sleep(20);
    $mysqli = new mysqli('localhost', 'root', 'root', 'php_schema', 3306);

    echo "MySQL готов к работе!\n";
    $createTableSql = <<<SQL
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(50)
)
SQL;

// Диагностика 1: проверяем подключение
    if (!$mysqli) {
        echo "✗ Переменная \$mysqli не инициализирована<br>";
        exit;
    }
    if ($mysqli->connect_error) {
        echo "✗ Ошибка подключения к MySQL: " . htmlspecialchars($mysqli->connect_error) . "<br>";
        exit;
    }
    echo "✓ Подключение к MySQL активно<br>";

// Диагностика 2: проверяем базу данных
    $dbResult = $mysqli->query("SELECT DATABASE()");
    if ($dbResult) {
        $row = $dbResult->fetch_row();
        echo "✓ Текущая база данных: " . htmlspecialchars($row[0]) . "<br>";
    }

// Диагностика 3: выполняем создание таблицы
    echo "Выполняем создание таблицы...<br>";
    $result = $mysqli->query($createTableSql);

    if ($result === TRUE) {
        echo "✓ Таблица 'users' успешно создана или уже существует.<br>";
    } else {
        echo "✗ Ошибка выполнения SQL‑запроса:<br>";
        echo "Код ошибки: " . $mysqli->errno . "<br>";
        echo "Сообщение: " . htmlspecialchars($mysqli->error) . "<br>";
        echo "Полный запрос:<br><pre>" . htmlspecialchars($createTableSql) . "</pre><br>";
    }

// Дополнительно: проверяем, что таблица действительно создана
    $checkTable = $mysqli->query("SHOW TABLES LIKE 'users'");
    if ($checkTable && $checkTable->num_rows > 0) {
        echo "✓ Таблица 'users' подтверждена в базе данных.<br>";
    } else {
        echo "✗ Таблица 'users' не найдена после создания.<br>";
    }

    $mysqli->close();
    header('Location: login.php');
}
?>
<body>
<div class="reg-form">
    <h2>ВНИМАНИЕ! запусти докер, убедись что у тебя нет своего контейнера "php" и только после этого запускай
    иначе контейнер потеряешь</h2>
    <form method="get" action="index.php">
        <button type="submit" name="submit">я прочитал и согласен</button>
    </form>

</div>
</body>
</html>
