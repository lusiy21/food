<?php
session_start();
require_once 'config.php';

echo '<h2>Статус входа:</h2>';
if (isset($_SESSION['user_id'])) {
    echo '<p style="color: green;"> Вы авторизованы!</p>';
    echo '<pre>';
    print_r($_SESSION);
    echo '</pre>';
    echo '<a href="logout.php">Выйти</a>';
} else {
    echo '<p style="color: red;"> Вы не авторизованы</p>';
    echo '<a href="login.php">Войти</a>';
}

echo '<h2>Пользователи в БД:</h2>';
$sql = "SELECT id, name, email, login FROM users";
$result = mysqli_query($connect, $sql);
echo '<table border="1" cellpadding="8">';
echo '<tr><th>ID</th><th>Имя</th><th>Email</th><th>Логин</th></tr>';
while ($row = mysqli_fetch_assoc($result)) {
    echo '<tr>';
    echo '<td>' . $row['id'] . '</td>';
    echo '<td>' . htmlspecialchars($row['name']) . '</td>';
    echo '<td>' . htmlspecialchars($row['email']) . '</td>';
    echo '<td>' . htmlspecialchars($row['login']) . '</td>';
    echo '</tr>';
}
echo '</table>';
?>