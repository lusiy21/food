<?php
require_once 'config.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    header('Location: catalog.php');
    exit;
}

$sql = "SELECT p.*, 
        CASE 
            WHEN p.category_id = 1 THEN 'Пицца'
            WHEN p.category_id = 2 THEN 'Суши и роллы'
            WHEN p.category_id = 3 THEN 'Бургеры'
            WHEN p.category_id = 4 THEN 'Салаты'
            WHEN p.category_id = 5 THEN 'Паста'
            WHEN p.category_id = 6 THEN 'Десерты'
            WHEN p.category_id = 7 THEN 'Напитки'
            ELSE 'Без категории'
        END as category_name,
        CASE 
            WHEN p.category_id = 1 THEN 'pizza'
            WHEN p.category_id = 2 THEN 'sushi'
            WHEN p.category_id = 3 THEN 'burgers'
            WHEN p.category_id = 4 THEN 'salads'
            WHEN p.category_id = 5 THEN 'pasta'
            WHEN p.category_id = 6 THEN 'desserts'
            WHEN p.category_id = 7 THEN 'drinks'
            ELSE ''
        END as category_code
        FROM products p 
        WHERE p.id = $product_id";
$result = mysqli_query($connect, $sql);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    include 'header.php';
    echo '<div class="container"><div class="product-not-found"><h2>Товар не найден</h2><a href="catalog.php" class="btn btn-primary">Вернуться в каталог</a></div></div>';
    include 'footer.php';
    exit;
}

// Декодируем характеристики из JSON
$specs = [];
if (isset($product['specs']) && !empty($product['specs'])) {
    $decoded = json_decode($product['specs'], true);
    if (is_array($decoded)) {
        $specs = $decoded;
    }
}

// Получаем изображение
$product_image = '';
if (!empty($product['image'])) {
    $product_image = $product['image'];
}
if (empty($product_image)) {
    $product_image = 'images/no-image.jpg';
}

// Получаем похожие товары из той же категории
$related_products = [];
if (isset($product['category_id']) && $product['category_id'] > 0) {
    $related_sql = "SELECT * FROM products WHERE category_id = {$product['category_id']} AND id != $product_id LIMIT 4";
    $related_result = mysqli_query($connect, $related_sql);
    if ($related_result) {
        $related_products = mysqli_fetch_all($related_result, MYSQLI_ASSOC);
    }
}

include 'header.php';
?>

<style>
/* Фоновое изображение для всей страницы товара */
main {
    background-image: url('images/backgroundfood.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    background-repeat: no-repeat;
    padding-bottom: 40px;
}

/* Делаем все блоки с контентом непрозрачными, чтобы фон не просвечивал */

/* Хлебные крошки */
.breadcrumbs {
    background-color: white;
    padding: 12px 20px;
    border-radius: 30px;
    margin-bottom: 20px;
    display: inline-block;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

/* Основной блок с товаром (левая и правая колонки вместе) */
.product-detail {
    background-color: white;
    border-radius: 24px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    display: flex;
    flex-wrap: wrap;
    gap: 40px;
}

/* Левая колонка с изображением */
.product-gallery {
    flex: 1;
    min-width: 250px;
}

/* Правая колонка с информацией */
.product-info-detail {
    flex: 1;
    min-width: 250px;
}

/* Блок с вкладками (Описание и Характеристики) */
.product-tabs {
    background-color: white;
    border-radius: 24px;
    padding: 0;
    margin-bottom: 40px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

/* Кнопки вкладок */
.tab-buttons {
    display: flex;
    background-color: #f5f5f5;
    border-bottom: 1px solid #e0e0e0;
}

.tab-btn {
    background-color: transparent;
    border: none;
    padding: 15px 30px;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s;
}

.tab-btn.active {
    background-color: white;
    border-bottom: 3px solid #ff6600;
    color: #ff6600;
    font-weight: bold;
}

/* Содержимое вкладок */
.tab-content {
    display: none;
    padding: 25px 30px;
    background-color: white;
}

.tab-content.active {
    display: block;
}

/* Таблица характеристик */
.specs-table {
    width: 100%;
    border-collapse: collapse;
    background-color: white;
}

.specs-table tr {
    border-bottom: 1px solid #eee;
}

.specs-table td {
    padding: 12px 15px;
}

.spec-name {
    font-weight: bold;
    width: 40%;
    background-color: #f9f9f9;
}

/* Список ингредиентов */
.ingredients-list {
    list-style: none;
    padding: 0;
}

.ingredients-list li {
    padding: 8px 0;
    padding-left: 25px;
    position: relative;
}

.ingredients-list li:before {
    content: "•";
    color: #ff6600;
    font-size: 20px;
    position: absolute;
    left: 0;
    top: 4px;
}

/* Блок с похожими товарами */
.related-products {
    background-color: white;
    border-radius: 24px;
    padding: 25px 30px;
    margin-bottom: 30px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.related-products .section-title {
    margin-top: 0;
    margin-bottom: 25px;
    color: #333;
}

/* Сетка похожих товаров */
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 25px;
}

/* Карточки товаров */
.product-card {
    background-color: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    transition: transform 0.2s, box-shadow 0.2s;
    cursor: pointer;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.product-image-wrapper {
    height: 180px;
    overflow: hidden;
}

.product-image-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.product-card:hover .product-image-wrapper img {
    transform: scale(1.05);
}

.product-info {
    padding: 15px;
}

.product-info h3 {
    margin: 0 0 10px;
    font-size: 18px;
}

.product-price {
    font-size: 20px;
    font-weight: bold;
    color: #ff6600;
    margin: 10px 0;
}

.product-price .old-price {
    font-size: 14px;
    color: #999;
    text-decoration: line-through;
    font-weight: normal;
    margin-left: 8px;
}

.btn-add-to-cart {
    background-color: #ff6600;
    color: white;
    border: none;
    padding: 10px 16px;
    border-radius: 30px;
    cursor: pointer;
    font-size: 14px;
    transition: background-color 0.2s;
    width: 100%;
}

.btn-add-to-cart:hover {
    background-color: #e55a00;
}

/* Цены и доставка */
.product-price-block {
    margin: 20px 0;
}

.current-price {
    font-size: 32px;
    font-weight: bold;
    color: #ff6600;
}

.old-price {
    font-size: 20px;
    color: #999;
    text-decoration: line-through;
    margin-left: 15px;
}

.stock-status {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 20px;
}

.status-dot {
    width: 10px;
    height: 10px;
    background-color: #4caf50;
    border-radius: 50%;
    display: inline-block;
}

.status-text {
    color: #4caf50;
}

.delivery-info {
    background-color: #f9f9f9;
    padding: 15px;
    border-radius: 12px;
    margin-bottom: 25px;
}

.delivery-item {
    padding: 5px 0;
}

.add-to-cart-section {
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.quantity-selector {
    display: flex;
    align-items: center;
    border: 1px solid #ddd;
    border-radius: 40px;
    overflow: hidden;
}

.qty-btn {
    width: 40px;
    height: 40px;
    background-color: #f5f5f5;
    border: none;
    font-size: 18px;
    cursor: pointer;
    transition: background-color 0.2s;
}

.qty-btn:hover {
    background-color: #e0e0e0;
}

.qty-input {
    width: 50px;
    height: 40px;
    text-align: center;
    border: none;
    font-size: 16px;
}

.product-category-tag {
    display: inline-block;
    background-color: #f0f0f0;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 14px;
    margin-bottom: 15px;
}

/* Главное изображение */
.main-image {
    border-radius: 20px;
    overflow: hidden;
}

.main-image img {
    width: 100%;
    border-radius: 20px;
}
</style>

<main>
    <div class="container">
        <!-- Хлебные крошки -->
        <div class="breadcrumbs">
            <a href="index.php">Главная</a> → 
            <a href="catalog.php">Каталог</a> → 
            <a href="catalog.php?category=<?php echo $product['category_code']; ?>"><?php echo htmlspecialchars($product['category_name']); ?></a> → 
            <span><?php echo htmlspecialchars($product['name']); ?></span>
        </div>

        <!-- Основная информация о товаре -->
        <div class="product-detail">
            <!-- Левая колонка - изображение -->
            <div class="product-gallery">
                <div class="main-image">
                    <img src="<?php echo htmlspecialchars($product_image); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
            </div>

            <!-- Правая колонка - информация -->
            <div class="product-info-detail">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="product-category-tag"><?php echo htmlspecialchars($product['category_name']); ?></div>
                
                <div class="product-price-block">
                    <?php if (!empty($product['old_price']) && $product['old_price'] > $product['price']): ?>
                        <span class="old-price"><?php echo number_format($product['old_price'], 0, '', ' '); ?> ₽</span>
                        <span class="current-price"><?php echo number_format($product['price'], 0, '', ' '); ?> ₽</span>
                    <?php else: ?>
                        <span class="current-price"><?php echo number_format($product['price'], 0, '', ' '); ?> ₽</span>
                    <?php endif; ?>
                </div>
                
                <div class="stock-status">
                    <span class="status-dot"></span>
                    <span class="status-text">В наличии</span>
                </div>
                
                <div class="delivery-info">
                    <div class="delivery-item">
                        <div class="delivery-text">Бесплатная доставка при заказе от 1500 ₽</div>
                    </div>
                    <div class="delivery-item">
                        <div class="delivery-text">Доставка 45-60 минут</div>
                    </div>
                    <div class="delivery-item">
                        <div class="delivery-text">Самовывоз: сегодня с 12:00</div>
                    </div>
                </div>
                
                <!-- Добавление в корзину -->
                <div class="add-to-cart-section">
                    <div class="quantity-selector">
                        <button type="button" class="qty-btn minus" onclick="changeQuantity(-1)">-</button>
                        <input type="number" id="quantity" value="1" min="1" max="99" class="qty-input">
                        <button type="button" class="qty-btn plus" onclick="changeQuantity(1)">+</button>
                    </div>
                    <button type="button" class="btn-add-to-cart" onclick="addToCart(<?php echo $product['id']; ?>)">
                        В корзину
                    </button>
                </div>
            </div>
        </div>

        <!-- Вкладки с описанием и характеристиками -->
        <div class="product-tabs">
            <div class="tab-buttons">
                <button type="button" class="tab-btn active" onclick="openTab('description', this)">Описание</button>
                <button type="button" class="tab-btn" onclick="openTab('characteristics', this)">Характеристики</button>
            </div>
            
            <div class="tab-content active" id="description">
                <div class="description-content">
                    <h3>О блюде</h3>
                    <p><?php echo isset($product['description']) ? nl2br(htmlspecialchars($product['description'])) : 'Описание временно отсутствует.'; ?></p>
                    
                    <h3>Состав</h3>
                    <ul class="ingredients-list">
                        <li>Свежие продукты высокого качества</li>
                        <li>Приготовлено по оригинальному рецепту</li>
                        <li>Без консервантов и искусственных добавок</li>
                    </ul>
                </div>
            </div>
            
            <div class="tab-content" id="characteristics">
                <h3>Характеристики</h3>
                <table class="specs-table">
                    <?php if (!empty($specs)): ?>
                        <?php foreach ($specs as $key => $value): ?>
                        <tr>
                            <td class="spec-name"><?php echo htmlspecialchars($key); ?></td>
                            <td class="spec-value"><?php echo htmlspecialchars($value); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td class="spec-name">Категория</td>
                            <td class="spec-value"><?php echo htmlspecialchars($product['category_name']); ?></td>
                        </tr>
                        <tr>
                            <td class="spec-name">Вес порции</td>
                            <td class="spec-value">250 г</td>
                        </tr>
                        <tr>
                            <td class="spec-name">Калорийность</td>
                            <td class="spec-value">~350 ккал</td>
                        </tr>
                        <tr>
                            <td class="spec-name">Время приготовления</td>
                            <td class="spec-value">15-20 минут</td>
                        </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>

        <!-- Похожие товары -->
        <?php if (!empty($related_products)): ?>
        <div class="related-products">
            <h2 class="section-title">Похожие блюда</h2>
            <div class="products-grid">
                <?php foreach ($related_products as $related): 
                    $related_image = '';
                    if (!empty($related['image'])) {
                        $related_image = $related['image'];
                    }
                    if (empty($related_image)) {
                        $related_image = 'images/no-image.jpg';
                    }
                ?>
                <div class="product-card" onclick="location.href='product.php?id=<?php echo $related['id']; ?>'">
                    <div class="product-image-wrapper">
                        <img src="<?php echo htmlspecialchars($related_image); ?>" alt="<?php echo htmlspecialchars($related['name']); ?>">
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($related['name']); ?></h3>
                        <div class="product-price">
                            <?php echo number_format($related['price'], 0, '', ' '); ?> ₽
                            <?php if (!empty($related['old_price']) && $related['old_price'] > $related['price']): ?>
                                <span class="old-price"><?php echo number_format($related['old_price'], 0, '', ' '); ?> ₽</span>
                            <?php endif; ?>
                        </div>
                      <button type="button" class="btn-add-to-cart" data-id="<?php echo $product['id']; ?>">В корзину</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</main>

<script>
// Переключение вкладок
function openTab(tabId, btn) {
    var tabs = document.querySelectorAll('.tab-btn');
    for (var i = 0; i < tabs.length; i++) {
        tabs[i].classList.remove('active');
    }
    var contents = document.querySelectorAll('.tab-content');
    for (var i = 0; i < contents.length; i++) {
        contents[i].classList.remove('active');
    }
    btn.classList.add('active');
    document.getElementById(tabId).classList.add('active');
}

// Изменение количества товара
function changeQuantity(delta) {
    var input = document.getElementById('quantity');
    var value = parseInt(input.value) + delta;
    if (value < 1) value = 1;
    if (value > 99) value = 99;
    input.value = value;
}

// Добавление в корзину
function addToCart(productId, quantity) {
    fetch('handlers/add_to_cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'product_id=' + productId + '&quantity=' + quantity
    })
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        if (data.success) {
            alert('Блюдо добавлено в корзину!');
            var cartCount = document.querySelector('.cart-count');
            if (cartCount) {
                cartCount.textContent = data.cart_count;
            }
        } else {
            if (data.message && (data.message.includes('войти') || data.message.includes('авторизоваться'))) {
                var confirmLogin = confirm('Для добавления в корзину необходимо войти в аккаунт. Перейти на страницу входа?');
                if (confirmLogin) {
                    window.location.href = 'login.php';
                }
            } else {
                alert('Ошибка: ' + (data.message || 'Неизвестная ошибка'));
            }
        }
    })
    .catch(function(error) {
        console.error('Error:', error);
        alert('Ошибка при добавлении в корзину');
    });
}

// Кнопка "В корзину" на странице товара (ОДИН обработчик - удалите onclick с кнопки)
document.querySelector('.btn-add-to-cart')?.addEventListener('click', function(e) {
    e.preventDefault();
    var quantity = document.getElementById('quantity').value;
    addToCart(<?php echo $product['id']; ?>, quantity);
});

// Кнопки "В корзину" в похожих товарах
document.querySelectorAll('.related-products .btn-add-to-cart').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var productId = this.getAttribute('data-id');
        if (productId) {
            addToCart(productId, 1);
        }
    });
});
</script>