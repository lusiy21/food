<?php
// Запускаем сессию в самом начале header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;

$cart_count = 0;
if (isset($_SESSION['cart'])) {
    $cart_count = array_sum($_SESSION['cart']);
}

// Определяем текущую страницу
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodMarket - Доставка вкусной еды</title>
    <link rel="icon" type="image/svg+xml" href="images/icon.svg">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<header class="header">
    <div class="container">
        <a href="index.php" class="logo">
            <span class="logo-text gradient-text">FoodMarket</span>
            <img src="images/favicon.png" alt="FoodMarket" class="logo-img">
        </a>
        <nav class="nav">
            <ul class="nav-list">
                <li><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Главная</a></li>
                <li><a href="catalog.php" class="<?php echo $current_page == 'catalog.php' ? 'active' : ''; ?>">Меню</a></li>
                <li><a href="about.php" class="<?php echo $current_page == 'about.php' ? 'active' : ''; ?>">О нас</a></li>
                <li><a href="contacts.php" class="<?php echo $current_page == 'contacts.php' ? 'active' : ''; ?>">Контакты</a></li>
            </ul>
            <div class="user-actions">
                <a href="cart.php" class="cart-icon">
                    🛒
                    <span class="cart-count"><?php echo $cart_count; ?></span>
                </a>
                <?php if ($isLoggedIn): ?>
                    <span class="user-name"><?php echo htmlspecialchars($userName); ?></span>
                    <?php if ($isAdmin): ?>
                        <a href="admin/index.php" class="btn-outline">Админ</a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn-outline">Выйти</a>
                <?php else: ?>
                    <a href="login.php" class="btn-outline">Войти</a>
                <?php endif; ?>
            </div>
            <button class="mobile-menu-btn">☰</button>
        </nav>
    </div>
</header>

<main>