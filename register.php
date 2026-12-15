<?php
session_start();
require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $password_confirm = trim($_POST['password_confirm'] ?? '');
    $agree = isset($_POST['agree']) ? true : false;
    
    $errors = [];
    
    if (empty($name)) $errors[] = 'Введите ваше имя';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Введите корректный email';
    if (empty($password)) $errors[] = 'Введите пароль';
    if (strlen($password) < 6) $errors[] = 'Пароль должен быть не менее 6 символов';
    if ($password !== $password_confirm) $errors[] = 'Пароли не совпадают';
    if (!$agree) $errors[] = 'Подтвердите согласие с условиями';
    
    // Проверка на существование пользователя
    if (empty($errors)) {
        $check_sql = "SELECT id FROM users WHERE email = ?";
        $check_stmt = mysqli_prepare($connect, $check_sql);
        mysqli_stmt_bind_param($check_stmt, "s", $email);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);
        
        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $errors[] = 'Пользователь с таким email уже существует';
        }
        mysqli_stmt_close($check_stmt);
    }
    
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $login = strtolower(explode('@', $email)[0]);
        
        $sql = "INSERT INTO users (name, email, phone, login, password, role, created_at) VALUES (?, ?, ?, ?, ?, 'user', NOW())";
        $stmt = mysqli_prepare($connect, $sql);
        mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $phone, $login, $hashed_password);
        
        if (mysqli_stmt_execute($stmt)) {
            $user_id = mysqli_insert_id($connect);
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            $_SESSION['is_admin'] = false;
            $success = true;
        } else {
            $errors[] = 'Ошибка регистрации. Попробуйте позже.';
        }
        mysqli_stmt_close($stmt);
    }
    
    if (!empty($errors)) {
        $error = implode('<br>', $errors);
    }
}

include 'header.php';
?>

<main>
    <div class="auth-page">
        <div class="container">
            <div class="auth-container">
                <div class="auth-box">
                    <div class="auth-header">
                        <h1>Регистрация</h1>
                        <p>Создайте аккаунт и получайте бонусы</p>
                    </div>
                    
                    <?php if ($success): ?>
                        <div class="auth-success">
                            Регистрация успешна! Перенаправление...
                        </div>
                        <script>setTimeout(() => { window.location.href = 'index.php'; }, 2000);</script>
                    <?php else: ?>
                        <?php if ($error): ?>
                            <div class="auth-error">
                                <?php echo $error; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" class="auth-form">
                            <div class="form-group">
                                <label for="name">Ваше имя</label>
                                <input type="text" id="name" name="name" class="form-control" placeholder="Иван Иванов" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="example@mail.ru" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Телефон</label>
                                <input type="tel" id="phone" name="phone" class="form-control" placeholder="+7 (___) ___-__-__">
                            </div>
                            
                            <div class="form-group">
                                <label for="password">Пароль</label>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Минимум 6 символов" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="password_confirm">Подтверждение пароля</label>
                                <input type="password" id="password_confirm" name="password_confirm" class="form-control" placeholder="Повторите пароль" required>
                            </div>
                            
                            <div class="form-group checkbox-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="agree" required>
                                    <span>Я согласен с <a href="#">условиями использования</a></span>
                                </label>
                            </div>
                            
                            <button type="submit" name="register" class="btn-auth">Зарегистрироваться</button>
                        </form>
                        
                        <div class="auth-footer">
                            <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="auth-info">
                    <h2>После регистрации вы получите:</h2>
                    <ul>
                        <li>Скидку 10% на первый заказ</li>
                        <li>Бесплатную доставку от 1500 ₽</li>
                        <li>Бонусную программу 5% от суммы</li>
                        <li>Подарок на день рождения</li>
                        <li>Удобный личный кабинет</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>



<?php include 'footer.php'; ?>