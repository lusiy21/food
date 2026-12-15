<?php
require_once 'config.php';
include 'header.php';
?>

    <!-- Слайдер -->
    <section class="hero-slider">
        <div class="css-slider">
            <input type="radio" name="slider" id="slide1" checked>
            <input type="radio" name="slider" id="slide2">
            <input type="radio" name="slider" id="slide3">
            
            <div class="slides">
                <div class="slide s1">
                    <div class="slide-content">
                        <h2>Свежая итальянская пицца</h2>
                        <p>Традиционные рецепты и лучшие ингредиенты</p>
                        <a href="catalog.php?category=pizza" class="btn btn-primary">Заказать</a>
                    </div>
                    <img src="images/slide-pizza.jpg" alt="Пицца">
                </div>
                <div class="slide s2">
                    <div class="slide-content">
                        <h2>Японские суши и роллы</h2>
                        <p>Свежая рыба, авторские рецепты</p>
                        <a href="catalog.php?category=rolls" class="btn btn-primary">В меню</a>
                    </div>
                    <img src="images/slide-sushi.jpg" alt="Суши">
                </div>
                <div class="slide s3">
                    <div class="slide-content">
                        <h2>Горячие бургеры</h2>
                        <p>Сочная говядина, свежие овощи</p>
                        <a href="catalog.php?category=burgers" class="btn btn-primary">Выбрать</a>
                    </div>
                    <img src="images/slide-burger.jpg" alt="Бургер">
                </div>
            </div>
            
            <div class="slider-dots">
                <label for="slide1" class="dot"></label>
                <label for="slide2" class="dot"></label>
                <label for="slide3" class="dot"></label>
            </div>
        </div>
    </section>

    <!-- Популярные блюда -->
    <section class="popular-products">
        <div class="container">
            <h2 class="section-title">Популярные блюда</h2>
            <div class="products-grid">
                <?php
                $products_sql = "SELECT p.*, 
                        CASE 
                            WHEN p.category_id = 1 THEN 'Пицца'
                            WHEN p.category_id = 2 THEN 'Роллы'
                            WHEN p.category_id = 3 THEN 'Бургеры'
                            WHEN p.category_id = 4 THEN 'Салаты'
                            WHEN p.category_id = 5 THEN 'Паста'
                            WHEN p.category_id = 6 THEN 'Десерты'
                            WHEN p.category_id = 7 THEN 'Напитки'
                            ELSE 'Без категории'
                        END as category_name
                FROM products p 
                LIMIT 8";
                $products_result = mysqli_query($connect, $products_sql);
                
                if ($products_result && mysqli_num_rows($products_result) > 0) {
                    $products = mysqli_fetch_all($products_result, MYSQLI_ASSOC);
                } else {
                    $products = [
                        ['id' => 1, 'name' => 'Пицца Маргарита', 'price' => 450, 'old_price' => null, 'image' => 'images/pizza-margherita.jpg', 'badge' => 'Хит', 'category_name' => 'Пицца'],
                        ['id' => 2, 'name' => 'Пицца Пепперони', 'price' => 520, 'old_price' => 650, 'image' => 'images/pizza-pepperoni.jpg', 'badge' => 'Скидка', 'category_name' => 'Пицца'],
                        ['id' => 3, 'name' => 'Роллы Филадельфия', 'price' => 580, 'old_price' => null, 'image' => 'images/roll-philadelphia.jpg', 'badge' => 'Хит', 'category_name' => 'Роллы'],
                        ['id' => 4, 'name' => 'Роллы Калифорния', 'price' => 550, 'old_price' => 690, 'image' => 'images/roll-california.jpg', 'badge' => 'Новинка', 'category_name' => 'Роллы'],
                        ['id' => 5, 'name' => 'Бургер Классик', 'price' => 350, 'old_price' => null, 'image' => 'images/burger-classic.jpg', 'badge' => '', 'category_name' => 'Бургеры'],
                        ['id' => 6, 'name' => 'Цезарь с курицей', 'price' => 380, 'old_price' => 450, 'image' => 'images/caesar-salad.jpg', 'badge' => 'Скидка', 'category_name' => 'Салаты'],
                        ['id' => 7, 'name' => 'Тирамису', 'price' => 320, 'old_price' => null, 'image' => 'images/tiramisu.jpg', 'badge' => '', 'category_name' => 'Десерты'],
                        ['id' => 8, 'name' => 'Лимонад', 'price' => 180, 'old_price' => null, 'image' => 'images/lemonadi.jpg', 'badge' => '', 'category_name' => 'Напитки']
                    ];
                }
                
                foreach ($products as $product):
                ?>
                <div class="product-card" onclick="location.href='product.php?id=<?php echo $product['id']; ?>'">
                    <?php if (!empty($product['badge'])): ?>
                        <div class="product-badge"><?php echo $product['badge']; ?></div>
                    <?php endif; ?>
                    <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                    <div class="product-info">
                        <h3><?php echo $product['name']; ?></h3>
                        <p class="product-category"><?php echo $product['category_name']; ?></p>
                        <div class="product-price">
                            <?php if ($product['old_price']): ?>
                                <span class="old-price"><?php echo number_format($product['old_price'], 0, '', ' '); ?> ₽</span>
                                <?php echo number_format($product['price'], 0, '', ' '); ?> ₽
                            <?php else: ?>
                                <?php echo number_format($product['price'], 0, '', ' '); ?> ₽
                            <?php endif; ?>
                        </div>
                        <button class="btn-add-to-cart" data-id="<?php echo $product['id']; ?>">В корзину</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center">
                <a href="catalog.php" class="btn btn-outline">Все блюда</a>
            </div>
        </div>
    </section>

    <!-- Акции и предложения -->
    <section class="promotions">
        <div class="container">
            <h2 class="section-title">Акции и предложения</h2>
            <div class="promo-grid">
                <div class="promo-card promo-card-1">
                    <div class="promo-content">
                        <h3>Скидка 20% на пиццу</h3>
                        <p>При заказе от 1500 ₽</p>
                        <a href="catalog.php?category=pizza" class="btn-promo">Заказать →</a>
                    </div>
                </div>
                <div class="promo-card promo-card-2">
                    <div class="promo-content">
                        <h3>Бесплатная доставка</h3>
                        <p>При заказе от 2000 ₽</p>
                        <a href="catalog.php" class="btn-promo">В меню →</a>
                    </div>
                </div>
                <div class="promo-card promo-card-3">
                    <div class="promo-content">
                        <h3>Подарок к заказу</h3>
                        <p>При заказе от 2500 ₽</p>
                        <a href="catalog.php" class="btn-promo">Выбрать →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

<script>
// Добавление в корзину
function addToCart(productId, quantity) {
    fetch('handlers/add_to_cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'product_id=' + productId + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Блюдо добавлено в корзину!');
            let cartCount = document.querySelector('.cart-count');
            if (cartCount) cartCount.textContent = data.cart_count;
        } else {
            if (data.message && (data.message.includes('войти') || data.message.includes('авторизоваться'))) {
                let confirmLogin = confirm('Для добавления в корзину необходимо войти в аккаунт. Перейти на страницу входа?');
                if (confirmLogin) {
                    window.location.href = 'login.php';
                }
            } else {
                alert('Ошибка: ' + (data.message || 'Неизвестная ошибка'));
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Ошибка при добавлении в корзину');
    });
}

// Кнопки "В корзину" на карточках
document.querySelectorAll('.btn-add-to-cart').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        let productId = this.getAttribute('data-id');
        addToCart(productId, 1);
    });
});
</script>

<?php include 'footer.php'; ?>