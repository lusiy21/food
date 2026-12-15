<?php
require_once 'config.php';
include 'header.php';

$message_sent = false;
$message_error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_contact'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $topic = trim($_POST['topic'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $agreement = isset($_POST['agreement']);
    
    $errors = [];
    
    if (empty($name)) $errors[] = 'Введите ваше имя';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Введите корректный email';
    if (empty($topic)) $errors[] = 'Выберите тему обращения';
    if (empty($message)) $errors[] = 'Введите сообщение';
    if (!$agreement) $errors[] = 'Подтвердите согласие на обработку данных';
    
    if (empty($errors)) {
        // Сохраняем в БД (если есть таблица messages, иначе в файл)
        $sql = "INSERT INTO messages (name, email, phone, topic, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = mysqli_prepare($connect, $sql);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $phone, $topic, $message);
            if (mysqli_stmt_execute($stmt)) {
                $message_sent = true;
            } else {
                // Если таблицы нет, сохраняем в файл
                $data = date('Y-m-d H:i:s') . " | $name | $email | $phone | $topic | $message\n";
                file_put_contents('messages.txt', $data, FILE_APPEND);
                $message_sent = true;
            }
            mysqli_stmt_close($stmt);
        } else {
            $message_error = 'Ошибка отправки. Попробуйте позже.';
        }
    } else {
        $message_error = implode('<br>', $errors);
    }
}
?>

<main>
    <!-- Hero секция -->
    <section class="contacts-hero">
        <div class="hero-bg">
            <img src="images/contacts-hero-bg.jpg" alt="Контакты FoodMarket">
            <div class="hero-overlay"></div>
        </div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <span class="hero-tag">КОНТАКТЫ</span>
                    <h1>Мы всегда на <span class="accent">связи</span></h1>
                    <p>Остались вопросы? Напишите нам, и мы ответим в течение часа. Или звоните — мы на связи 24/7.</p>
                </div>
                <div class="hero-stats">
                    <div class="stat">
                        <span class="stat-number">24/7</span>
                        <span class="stat-label">поддержка</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">1 час</span>
                        <span class="stat-label">средний ответ</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Контактные карточки -->
    <section class="contacts-cards">
        <div class="container">
            <div class="cards-grid">
                <div class="contact-card">
                    <h3>Телефоны</h3>
                    <div class="card-contacts">
                        <p><a href="tel:+79991234567">+7 (999) 123-45-67</a></p>
                        <p><a href="tel:+79997654321">+7 (999) 765-43-21</a></p>
                    </div>
                    <span class="card-note">Бесплатно по России</span>
                </div>
                <div class="contact-card">
                    <h3>Email</h3>
                    <div class="card-contacts">
                        <p><a href="mailto:info@foodmarket.ru">info@foodmarket.ru</a></p>
                        <p><a href="mailto:orders@foodmarket.ru">orders@foodmarket.ru</a></p>
                    </div>
                    <span class="card-note">Отвечаем в течение часа</span>
                </div>
                <div class="contact-card">
                    <h3>Адрес</h3>
                    <div class="card-contacts">
                        <p>г. Москва, ул. Гастрономическая, 15</p>
                        <p>ТЦ "Гурман", 1 этаж</p>
                    </div>
                    <span class="card-note">Бесплатная парковка</span>
                </div>
                <div class="contact-card">
                    <h3>Режим работы</h3>
                    <div class="card-contacts">
                        <p>Пн-Пт: 9:00 - 22:00</p>
                        <p>Сб-Вс: 10:00 - 22:00</p>
                        <p class="delivery-note">Доставка до 23:00</p>
                    </div>
                    <span class="card-note">Без выходных</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Карта и форма -->
    <section class="contacts-map-form">
        <div class="container">
            <div class="map-form-grid">
                <div class="map-block">
                    <div class="map-container">
                        <iframe 
                            src="https://yandex.ru/map-widget/v1/?ll=37.617698,55.755864&z=16&pt=37.617698,55.755864,pm2orl"
                            width="100%" 
                            height="400" 
                            frameborder="0" 
                            allowfullscreen="true" 
                            style="border-radius: 20px; border: none;">
                        </iframe>
                    </div>
                    <div class="map-address">
                        <div class="address-item">
                            <span> м. Курская, выход на ул. Гастрономическую</span>
                        </div>
                        <div class="address-item">
                            <span> остановка "Гастрономическая улица"</span>
                        </div>
                        <div class="address-item">
                            <span> бесплатная парковка у ТЦ "Гурман"</span>
                        </div>
                    </div>
                </div>

                <div class="form-block">
                    <h2>Напишите нам</h2>
                    <p>Задайте вопрос или оставьте отзыв. Мы обязательно ответим.</p>
                    
                    <?php if ($message_sent): ?>
                        <div class="success-message" style="display: block;">
                            <div class="success-icon">✓</div>
                            <h3>Сообщение отправлено!</h3>
                            <p>Спасибо за обращение. Мы свяжемся с вами в ближайшее время.</p>
                        </div>
                    <?php else: ?>
                        <?php if ($message_error): ?>
                            <div class="auth-error" style="margin-bottom: 20px;">
                                <?php echo $message_error; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" class="contact-form">
                            <div class="form-group">
                                <input type="text" name="name" placeholder="Ваше имя *" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <input type="email" name="email" placeholder="Email *" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <input type="tel" name="phone" placeholder="Телефон" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <select name="topic" required>
                                    <option value="">Тема обращения *</option>
                                    <option value="order" <?php echo (isset($_POST['topic']) && $_POST['topic'] == 'order') ? 'selected' : ''; ?>>Вопрос по заказу</option>
                                    <option value="delivery" <?php echo (isset($_POST['topic']) && $_POST['topic'] == 'delivery') ? 'selected' : ''; ?>>Доставка</option>
                                    <option value="menu" <?php echo (isset($_POST['topic']) && $_POST['topic'] == 'menu') ? 'selected' : ''; ?>>Предложение по меню</option>
                                    <option value="cooperation" <?php echo (isset($_POST['topic']) && $_POST['topic'] == 'cooperation') ? 'selected' : ''; ?>>Сотрудничество</option>
                                    <option value="other" <?php echo (isset($_POST['topic']) && $_POST['topic'] == 'other') ? 'selected' : ''; ?>>Другое</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <textarea name="message" rows="5" placeholder="Ваше сообщение *" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                            </div>
                            <div class="form-group checkbox">
                                <label class="agreement">
                                    <input type="checkbox" name="agreement" required <?php echo isset($_POST['agreement']) ? 'checked' : ''; ?>>
                                    <span>Я согласен на обработку <a href="#">персональных данных</a></span>
                                </label>
                            </div>
                            <button type="submit" name="submit_contact" class="btn-submit">Отправить сообщение</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>