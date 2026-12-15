<?php
session_start();
require_once 'config.php';

// Если пользователь уже авторизован, перенаправляем на главную
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

// Обработка формы входа
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $remember = isset($_POST['remember']) ? true : false;
    
    if (!empty($email) && !empty($password)) {
        // Поиск пользователя в БД
        $sql = "SELECT * FROM users WHERE email = ? OR login = ?";
        $stmt = mysqli_prepare($connect, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $email, $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($user = mysqli_fetch_assoc($result)) {
            // Проверка пароля
            if (password_verify($password, $user['password'])) {
                
                // ==============================================
                // === ВОТ ЗДЕСЬ ДОЛЖЕН БЫТЬ ЭТОТ КОД ===
                // ==============================================
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_login'] = $user['login'];
                $_SESSION['is_admin'] = ($user['role'] === 'admin');
                // ==============================================
                
                // Запоминание пользователя (30 дней)
                if ($remember) {
                    $token = bin2hex(random_bytes(32));
                    setcookie('remember_token', $token, time() + (86400 * 30), '/');
                    $update_sql = "UPDATE users SET remember_token = ? WHERE id = ?";
                    $update_stmt = mysqli_prepare($connect, $update_sql);
                    mysqli_stmt_bind_param($update_stmt, "si", $token, $user['id']);
                    mysqli_stmt_execute($update_stmt);
                    mysqli_stmt_close($update_stmt);
                }
                
                // Перенаправление на главную
                header('Location: index.php');
                exit;
            } else {
                $error = 'Неверный email/логин или пароль';
            }
        } else {
            $error = 'Пользователь не найден';
        }
        mysqli_stmt_close($stmt);
    } else {
        $error = 'Пожалуйста, заполните все поля';
    }
}

include 'header.php';
?>

<!-- HTML форма входа -->
<main>
    <div class="auth-page">
        <div class="container">
            <div class="auth-container">
                <div class="auth-box">
                    <div class="auth-header">
                        <h1>Вход в аккаунт</h1>
                        <p>Добро пожаловать! Войдите, чтобы продолжить</p>
                    </div>
                    
                    <?php if ($error): ?>
                        <div class="auth-error">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" class="auth-form">
                        <div class="form-group">
                            <label for="email">Email или Логин</label>
                            <input type="text" id="email" name="email" class="form-control" placeholder="example@mail.ru" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="password">Пароль</label>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Введите пароль" required>
                        </div>
                        
                        <div class="form-options">
                            <label class="checkbox-label">
                                <input type="checkbox" name="remember">
                                <span>Запомнить меня</span>
                            </label>
                            <a href="#" class="forgot-link" id="forgotPasswordLink">Забыли пароль?</a>
                        </div>
                        
                        <button type="submit" name="login" class="btn-auth">Войти</button>
                    </form>
                    
                    <div class="auth-footer">
                        <p>Ещё нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
                    </div>
                </div>
                
                <div class="auth-info">
                    <h2>Преимущества регистрации</h2>
                    <ul>
                        <li>Быстрое оформление заказов</li>
                        <li>История заказов всегда под рукой</li>
                        <li>Персональные скидки и акции</li>
                        <li>Накопительная система бонусов</li>
                        <li>Экспресс-доставка постоянным клиентам</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Модальное окно восстановления пароля -->
    <div class="modal" id="forgotModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Восстановление пароля</h3>
                <button class="modal-close" id="closeModal">&times;</button>
            </div>
            <form method="POST" action="" id="forgotForm">
                <p>Введите email, указанный при регистрации. Мы отправим инструкцию по восстановлению.</p>
                <div class="form-group">
                    <input type="email" name="reset_email" class="form-control" placeholder="Email" required>
                </div>
                <button type="submit" name="reset_password" class="btn-auth">Отправить</button>
            </form>
        </div>
    </div>
</main>

<script>
// Модальное окно
const modal = document.getElementById('forgotModal');
const forgotLink = document.getElementById('forgotPasswordLink');
const closeBtn = document.getElementById('closeModal');

if (forgotLink) {
    forgotLink.onclick = function(e) {
        e.preventDefault();
        modal.classList.add('active');
    };
}

if (closeBtn) {
    closeBtn.onclick = function() {
        modal.classList.remove('active');
    };
}

window.onclick = function(e) {
    if (e.target === modal) {
        modal.classList.remove('active');
    }
};
</script>

<?php
// Обработка восстановления пароля
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reset_password'])) {
    $reset_email = trim($_POST['reset_email'] ?? '');
    if (!empty($reset_email)) {
        echo '<script>alert("Инструкция по восстановлению отправлена на ' . htmlspecialchars($reset_email) . '");</script>';
    }
}

// Подвал подключается в самом конце файла
include 'footer.php'; 
?>