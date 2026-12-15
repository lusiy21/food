<?php
require_once 'config.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? $_GET['category'] : 'all';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'default';

// ПОЛУЧАЕМ КАТЕГОРИИ ИЗ БАЗЫ ДАННЫХ
$categories = [];
$cat_result = mysqli_query($connect, "SELECT * FROM categories ORDER BY id");
if ($cat_result) {
    $categories = mysqli_fetch_all($cat_result, MYSQLI_ASSOC);
}

// Соответствие code => id
$category_map = [];
foreach ($categories as $cat) {
    $category_map[$cat['code']] = $cat['id'];
}

// Формируем WHERE условия
$where = [];

if ($search != '') {
    $search_escaped = mysqli_real_escape_string($connect, $search);
    $where[] = "p.name LIKE '%$search_escaped%'";
}

if ($category_filter != 'all' && isset($category_map[$category_filter])) {
    $cat_id = $category_map[$category_filter];
    $where[] = "p.category_id = $cat_id";
}

$where_sql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// Формируем ORDER BY для сортировки
$order_sql = "";
switch ($sort) {
    case 'price-asc':
        $order_sql = "ORDER BY p.price ASC";
        break;
    case 'price-desc':
        $order_sql = "ORDER BY p.price DESC";
        break;
    default:
        $order_sql = "ORDER BY p.id";
        break;
}

// Полный SQL запрос с JOIN для получения названия категории
$sql = "SELECT p.*, c.name as category_name, c.code as category_code
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id
        $where_sql 
        $order_sql";

$result = mysqli_query($connect, $sql);
$products = [];
if ($result) {
    $products = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

include 'header.php';
?>

<style>
.catalog-page {
    background-image: url('images/background-food.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    background-repeat: no-repeat;
    padding: 60px 0;
    min-height: 100vh;
}

.container {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 24px;
}

.catalog-title {
    text-align: center;
    font-size: 48px;
    font-weight: 800;
    color: white;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    margin-bottom: 16px;
}

.catalog-subtitle {
    text-align: center;
    font-size: 18px;
    color: rgba(255,255,255,0.9);
    margin-bottom: 40px;
}

.search-box {
    margin-bottom: 30px;
}

.search-box form {
    display: flex;
    gap: 10px;
    max-width: 500px;
    margin: 0 auto;
}

.search-box input {
    flex: 1;
    padding: 14px 20px;
    border: none;
    border-radius: 50px;
    font-size: 16px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.search-box input:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(230,126,34,0.3);
}

.search-box button {
    background: #e67e22;
    color: white;
    border: none;
    padding: 14px 30px;
    border-radius: 50px;
    cursor: pointer;
    font-weight: 600;
    transition: background 0.3s;
}

.search-box button:hover {
    background: #d35400;
}

.filter-categories {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 30px;
    justify-content: center;
}

.filter-btn {
    background: rgba(255,255,255,0.9);
    padding: 10px 24px;
    border-radius: 40px;
    text-decoration: none;
    font-weight: 500;
    color: #2c3e50;
    transition: all 0.3s;
    backdrop-filter: blur(5px);
}

.filter-btn:hover {
    background: white;
    transform: translateY(-2px);
}

.filter-btn.active {
    background: #e67e22;
    color: white;
}

.sort-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px;
    margin-bottom: 30px;
}

.sort-label-title {
    color: white;
    font-size: 14px;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
}

.sort-buttons {
    display: flex;
    gap: 10px;
}

.sort-label {
    background: rgba(255,255,255,0.9);
    padding: 8px 18px;
    border-radius: 40px;
    text-decoration: none;
    font-weight: 500;
    color: #2c3e50;
    transition: all 0.3s;
}

.sort-label:hover {
    background: white;
}

.sort-label.active {
    background: #e67e22;
    color: white;
}

.search-result-info {
    text-align: center;
    margin-bottom: 20px;
    color: white;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
}

.products-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 30px;
    margin-top: 20px;
}

.product-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    transition: all 0.3s;
    position: relative;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
}

.product-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    z-index: 10;
}

.product-badge.hit {
    background: #e67e22;
    color: white;
}

.product-badge.new {
    background: #2ecc71;
    color: white;
}

.product-badge.sale {
    background: #e74c3c;
    color: white;
}

.product-image-wrapper {
    height: 220px;
    overflow: hidden;
    cursor: pointer;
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
    padding: 20px;
}

.product-info h3 {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 5px;
    color: #2c3e50;
    cursor: pointer;
}

.product-category {
    color: #999;
    font-size: 13px;
    margin-bottom: 12px;
}

.product-price {
    margin-bottom: 15px;
}

.old-price {
    text-decoration: line-through;
    color: #999;
    font-size: 14px;
    margin-right: 8px;
}

.current-price {
    font-size: 22px;
    font-weight: bold;
    color: #e67e22;
}

.btn-add-to-cart {
    display: block;
    width: 100%;
    text-align: center;
    background: #e67e22;
    color: white;
    padding: 12px;
    border-radius: 40px;
    border: none;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-add-to-cart:hover {
    background: #d35400;
    transform: translateY(-2px);
}

.no-results {
    text-align: center;
    padding: 60px;
    background: rgba(255,255,255,0.9);
    border-radius: 20px;
    grid-column: 1 / -1;
}

.btn-reset {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 25px;
    background: #e67e22;
    color: white;
    border-radius: 40px;
    text-decoration: none;
    font-weight: 600;
}

.btn-reset:hover {
    background: #d35400;
}

@media (max-width: 768px) {
    .catalog-title {
        font-size: 32px;
    }
    
    .products-container {
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }
    
    .product-info {
        padding: 12px;
    }
    
    .product-info h3 {
        font-size: 14px;
    }
    
    .current-price {
        font-size: 16px;
    }
    
    .btn-add-to-cart {
        padding: 8px;
        font-size: 12px;
    }
    
    .filter-categories {
        gap: 8px;
    }
    
    .filter-btn {
        padding: 6px 14px;
        font-size: 12px;
    }
}

@media (max-width: 480px) {
    .products-container {
        grid-template-columns: 1fr;
    }
    
    .search-box form {
        flex-direction: column;
    }
    
    .search-box button {
        width: 100%;
    }
}
</style>

<section class="catalog-page">
    <div class="container">
        <h1 class="catalog-title">Наше меню</h1>
        <p class="catalog-subtitle">Выберите любимые блюда и оформите заказ</p>

        <!-- ПОИСК -->
        <div class="search-box">
            <form method="GET" action="catalog.php">
                <input type="text" name="search" placeholder="Поиск блюд..." value="<?php echo htmlspecialchars($search); ?>">
                <?php if ($category_filter != 'all'): ?>
                    <input type="hidden" name="category" value="<?php echo htmlspecialchars($category_filter); ?>">
                <?php endif; ?>
                <?php if ($sort != 'default'): ?>
                    <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort); ?>">
                <?php endif; ?>
                <button type="submit">Найти</button>
            </form>
        </div>

        <!-- ФИЛЬТРЫ ПО КАТЕГОРИЯМ (динамические из БД) -->
        <div class="filter-categories">
            <a href="?category=all&sort=<?php echo $sort; ?><?php echo $search ? '&search='.urlencode($search) : ''; ?>" class="filter-btn <?php echo $category_filter == 'all' ? 'active' : ''; ?>">Все блюда</a>
            <?php foreach ($categories as $cat): ?>
                <a href="?category=<?php echo $cat['code']; ?>&sort=<?php echo $sort; ?><?php echo $search ? '&search='.urlencode($search) : ''; ?>" class="filter-btn <?php echo $category_filter == $cat['code'] ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($cat['name']); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- СОРТИРОВКА -->
        <div class="sort-wrapper">
            <span class="sort-label-title">Сортировать:</span>
            <div class="sort-buttons">
                <a href="?<?php echo http_build_query(array_merge($_GET, ['sort' => 'default'])); ?>" class="sort-label <?php echo $sort == 'default' ? 'active' : ''; ?>">По умолчанию</a>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['sort' => 'price-asc'])); ?>" class="sort-label <?php echo $sort == 'price-asc' ? 'active' : ''; ?>">Цена ↑</a>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['sort' => 'price-desc'])); ?>" class="sort-label <?php echo $sort == 'price-desc' ? 'active' : ''; ?>">Цена ↓</a>
            </div>
        </div>

        <!-- РЕЗУЛЬТАТЫ ПОИСКА -->
        <?php if ($search != ''): ?>
            <div class="search-result-info">
                <p>Результаты поиска по запросу: <strong>"<?php echo htmlspecialchars($search); ?>"</strong> — найдено <strong><?php echo count($products); ?></strong> блюд</p>
            </div>
        <?php endif; ?>

        <!-- СЕТКА ТОВАРОВ -->
        <div class="products-container">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product): 
                    $badge = '';
                    $badge_class = '';
                    
                    if (!empty($product['old_price']) && $product['old_price'] > $product['price']) {
                        $discount_percent = round((1 - $product['price'] / $product['old_price']) * 100);
                        $badge = "Скидка {$discount_percent}%";
                        $badge_class = 'sale';
                    } elseif ($product['id'] == 1 || $product['id'] == 3) {
                        $badge = 'Хит';
                        $badge_class = 'hit';
                    } elseif ($product['id'] == 4 || $product['id'] == 10) {
                        $badge = 'Новинка';
                        $badge_class = 'new';
                    }
                    
                    $product_image = '';
                    if (!empty($product['image'])) {
                        $product_image = $product['image'];
                    }
                    if (empty($product_image)) {
                        $product_image = 'images/no-image.jpg';
                    }
                ?>
                <div class="product-card">
                    <?php if ($badge): ?>
                        <div class="product-badge <?php echo $badge_class; ?>"><?php echo $badge; ?></div>
                    <?php endif; ?>
                    <div class="product-image-wrapper" onclick="location.href='product.php?id=<?php echo $product['id']; ?>'">
                        <img src="<?php echo htmlspecialchars($product_image); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    <div class="product-info">
                        <h3 onclick="location.href='product.php?id=<?php echo $product['id']; ?>'"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-category"><?php echo htmlspecialchars($product['category_name'] ?? 'Без категории'); ?></p>
                        <div class="product-price">
                            <?php if (!empty($product['old_price']) && $product['old_price'] > $product['price']): ?>
                                <span class="old-price"><?php echo number_format($product['old_price'], 0, '', ' '); ?> ₽</span>
                                <span class="current-price"><?php echo number_format($product['price'], 0, '', ' '); ?> ₽</span>
                            <?php else: ?>
                                <span class="current-price"><?php echo number_format($product['price'], 0, '', ' '); ?> ₽</span>
                            <?php endif; ?>
                        </div>
                        <button class="btn-add-to-cart" data-id="<?php echo $product['id']; ?>">В корзину</button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-results">
                    <p>Блюда не найдены. Попробуйте изменить параметры поиска.</p>
                    <a href="catalog.php" class="btn-reset">Сбросить фильтры</a>
                </div>
            <?php endif; ?>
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
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) {
                cartCount.textContent = data.cart_count;
            }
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
        const productId = this.getAttribute('data-id');
        addToCart(productId, 1);
    });
});
</script>

<?php include 'footer.php'; ?>