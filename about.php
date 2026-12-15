<?php
require_once 'config.php';
include 'header.php';
?>

<main>
    <!-- Hero секция с фоновым изображением -->
    <section class="about-hero">
        <div class="hero-bg">
            <img src="images/about-hero-bg.jpg" alt="Вкусная еда">
            <div class="hero-overlay"></div>
        </div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <span class="hero-tag">О КОМПАНИИ</span>
                    <h1>Мы доставляем <span class="accent">вкус</span> с 2020 года</h1>
                    <p>За 6 лет мы стали не просто сервисом доставки, а настоящей кулинарной традицией для тысяч москвичей.</p>
                </div>
                <div class="hero-stats">
                    <div class="stat">
                        <span class="stat-number">25 мин</span>
                        <span class="stat-label">средняя доставка</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">98%</span>
                        <span class="stat-label">довольных клиентов</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Наша история -->
    <section class="about-history">
        <div class="container">
            <div class="history-grid">
                <div class="history-content">
                    <h2>Наша история</h2>
                    <p>Компания FoodMarket была основана в 2020 году группой профессиональных поваров и рестораторов. Начав с небольшой кухни, мы выросли в один из крупнейших сервисов доставки готовой еды в Москве.</p>
                    <p>За 6 лет работы мы выполнили более 50 000 заказов и порадовали вкусной едой тысячи довольных клиентов.</p>
                </div>
                <div class="history-image">
                    <img src="images/about-history.jpg" alt="История FoodMarket">
                </div>
            </div>
        </div>
    </section>

    <!-- Наши преимущества -->
    <section class="about-advantages">
        <div class="container">
            <h2 class="section-title">Наши преимущества</h2>
            <div class="advantages-grid">
                <div class="advantage-card">
                    <h3>Свежие продукты</h3>
                    <p>Закупаем продукты ежедневно у проверенных фермеров</p>
                </div>
                <div class="advantage-card">
                    <h3>Команда профессионалов</h3>
                    <p>Шеф-повара с опытом работы в лучших ресторанах</p>
                </div>
                <div class="advantage-card">
                    <h3>Быстрая доставка</h3>
                    <p>Собственная курьерская служба, доставка 45-60 минут</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Призыв к действию -->
    <style>
    .about-cta {
        background-image: url('images/cta-bg.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }
    </style>
    <section class="about-cta">
        <div class="container">
            <h2>Готовы попробовать?</h2>
            <p>Первый заказ — скидка 10%</p>
            <a href="catalog.php" class="btn-cta">Перейти в меню →</a>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>