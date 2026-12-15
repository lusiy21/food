<?php
session_start();
require_once 'config.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Обработка действий с корзиной
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        
        switch ($_POST['action']) {
            case 'add':
                if ($product_id > 0) {
                    if (isset($_SESSION['cart'][$product_id])) {
                        $_SESSION['cart'][$product_id] += $quantity;
                    } else {
                        $_SESSION['cart'][$product_id] = $quantity;
                    }
                }
                break;
                
            case 'update':
                if ($product_id > 0 && $quantity > 0) {
                    $_SESSION['cart'][$product_id] = $quantity;
                }
                break;
                
            case 'remove':
                if ($product_id > 0) {
                    unset($_SESSION['cart'][$product_id]);
                }
                break;
                
            case 'clear':
                $_SESSION['cart'] = [];
                break;
        }
        
        // Возвращаем JSON для AJAX запросов
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
            $cart_count = array_sum($_SESSION['cart']);
            
            // Пересчитываем общую сумму
            $total = 0;
            if (!empty($_SESSION['cart'])) {
                $ids = array_keys($_SESSION['cart']);
                $ids_string = implode(',', $ids);
                $sql = "SELECT id, price FROM products WHERE id IN ($ids_string)";
                $result = mysqli_query($connect, $sql);
                while ($product = mysqli_fetch_assoc($result)) {
                    $total += $product['price'] * $_SESSION['cart'][$product['id']];
                }
            }
            
            $delivery_cost = 0;
            if ($total > 0 && $total < 1500) {
                $delivery_cost = 300;
            }
            $final_total = $total + $delivery_cost;
            
            echo json_encode([
                'success' => true, 
                'cart_count' => $cart_count,
                'total' => $total,
                'delivery_cost' => $delivery_cost,
                'final_total' => $final_total,
                'items_count' => $cart_count,
                'item_total' => isset($product_id) ? $quantity * (isset($product['price']) ? $product['price'] : 0) : 0
            ]);
            exit;
        }
        
        // Перенаправление для обычных запросов
        header('Location: cart.php');
        exit;
    }
}

// Получаем товары в корзине
$cart_items = [];
$total = 0;
$items_count = 0;

if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $ids_string = implode(',', $ids);
    $sql = "SELECT * FROM products WHERE id IN ($ids_string)";
    $result = mysqli_query($connect, $sql);
    
    while ($product = mysqli_fetch_assoc($result)) {
        $product_id = $product['id'];
        $quantity = $_SESSION['cart'][$product_id];
        $item_total = $product['price'] * $quantity;
        
        // Получаем изображение для отображения
        $product_image = '';
        if (!empty($product['image'])) {
            $product_image = $product['image'];
        }
        if (empty($product_image)) {
            $product_image = 'images/no-image.jpg';
        }
        
        $cart_items[] = [
            'id' => $product_id,
            'name' => $product['name'],
            'price' => $product['price'],
            'old_price' => $product['old_price'],
            'quantity' => $quantity,
            'total' => $item_total,
            'image' => $product_image,
            'category' => $product['category_id']
        ];
        $total += $item_total;
        $items_count += $quantity;
    }
}

// Рассчитываем стоимость доставки
$delivery_cost = 0;
if ($total > 0 && $total < 1500) {
    $delivery_cost = 300;
}
$final_total = $total + $delivery_cost;

include 'header.php';
?>

<main>
    <div class="container">
        <div class="cart-header">
            <h1 class="cart-title">Корзина</h1>
            <p class="cart-subtitle" id="cart-subtitle"><?php echo $items_count; ?> блюда на сумму <?php echo number_format($total, 0, '', ' '); ?> ₽</p>
        </div>
        
        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <div class="empty-cart-icon">🛒</div>
                <h2>Ваша корзина пуста</h2>
                <p>Добавьте блюда в корзину, чтобы оформить заказ</p>
                <a href="catalog.php" class="btn btn-primary">Перейти в меню</a>
            </div>
        <?php else: ?>
            <div class="cart-container">
                <div class="cart-items" id="cart-items">
                    <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item" data-id="<?php echo $item['id']; ?>" id="cart-item-<?php echo $item['id']; ?>">
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="cart-item-img" onerror="this.src='images/no-image.jpg'">
                        <div class="cart-item-info">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <div class="cart-item-price" data-price="<?php echo $item['price']; ?>"><?php echo number_format($item['price'], 0, '', ' '); ?> ₽</div>
                        </div>
                        <div class="cart-item-quantity">
                            <button class="qty-btn minus" onclick="updateQuantity(<?php echo $item['id']; ?>, -1)">-</button>
                            <input type="number" id="qty_<?php echo $item['id']; ?>" value="<?php echo $item['quantity']; ?>" min="1" max="99" class="qty-input" onchange="updateQuantity(<?php echo $item['id']; ?>, 0, this.value)">
                            <button class="qty-btn plus" onclick="updateQuantity(<?php echo $item['id']; ?>, 1)">+</button>
                        </div>
                        <div class="cart-item-total" id="total_<?php echo $item['id']; ?>"><?php echo number_format($item['total'], 0, '', ' '); ?> ₽</div>
                        <button class="remove-item" onclick="removeFromCart(<?php echo $item['id']; ?>)" aria-label="Удалить">✕</button>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-summary" id="cart-summary">
                    <h3>Итого</h3>
                    <div class="summary-row">
                        <span>Товары (<span id="items-count"><?php echo $items_count; ?></span>)</span>
                        <span id="total-sum"><?php echo number_format($total, 0, '', ' '); ?> ₽</span>
                    </div>
                    <div class="summary-row">
                        <span>Доставка</span>
                        <span id="delivery-cost">
                            <?php if ($delivery_cost > 0): ?>
                                <?php echo number_format($delivery_cost, 0, '', ' '); ?> ₽
                            <?php else: ?>
                                Бесплатно
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="free-delivery-notice" id="free-delivery-notice">
                        <?php if ($total < 1500 && $total > 0): ?>
                            <span>Добавьте блюд на <?php echo number_format(1500 - $total, 0, '', ' '); ?> ₽ для бесплатной доставки</span>
                        <?php elseif ($total >= 1500): ?>
                            <span> Доставка бесплатная!</span>
                        <?php endif; ?>
                    </div>
                    <div class="summary-row total">
                        <span>Общая стоимость</span>
                        <span id="final-total"><?php echo number_format($final_total, 0, '', ' '); ?> ₽</span>
                    </div>
                    <a href="checkout.php" class="btn-checkout">Оформить заказ</a>
                    <a href="catalog.php" class="btn-continue">Продолжить покупки</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
// Функция форматирования цены
function formatPrice(price) {
    return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ") + " ₽";
}

// Обновление количества товара
function updateQuantity(productId, delta, newValue = null) {
    let quantity;
    const input = document.getElementById('qty_' + productId);
    
    if (newValue !== null) {
        quantity = parseInt(newValue);
    } else {
        let currentQty = parseInt(input.value);
        quantity = currentQty + delta;
    }
    
    if (isNaN(quantity)) quantity = 1;
    if (quantity < 1) quantity = 1;
    if (quantity > 99) quantity = 99;
    
    fetch('cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: 'action=update&product_id=' + productId + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Обновляем количество в поле
            input.value = quantity;
            
            // Обновляем счетчик в шапке
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) cartCount.textContent = data.cart_count;
            
            // Обновляем сумму для этого товара
            const priceEl = document.querySelector('#cart-item-' + productId + ' .cart-item-price');
            const price = parseInt(priceEl.getAttribute('data-price'));
            const itemTotal = price * quantity;
            document.getElementById('total_' + productId).textContent = formatPrice(itemTotal);
            
            // Обновляем общие суммы
            document.getElementById('items-count').textContent = data.cart_count;
            document.getElementById('total-sum').textContent = formatPrice(data.total);
            document.getElementById('cart-subtitle').innerHTML = data.cart_count + ' блюда на сумму ' + formatPrice(data.total);
            
            // Обновляем доставку
            if (data.delivery_cost > 0) {
                document.getElementById('delivery-cost').innerHTML = formatPrice(data.delivery_cost);
            } else {
                document.getElementById('delivery-cost').innerHTML = 'Бесплатно';
            }
            
            // Обновляем уведомление о бесплатной доставке
            const deliveryNotice = document.getElementById('free-delivery-notice');
            if (data.total < 1500 && data.total > 0) {
                deliveryNotice.innerHTML = '<span>Добавьте блюд на ' + formatPrice(1500 - data.total) + ' для бесплатной доставки</span>';
            } else if (data.total >= 1500) {
                deliveryNotice.innerHTML = '<span> Доставка бесплатная!</span>';
            } else {
                deliveryNotice.innerHTML = '';
            }
            
            // Обновляем итоговую сумму
            document.getElementById('final-total').textContent = formatPrice(data.final_total);
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

// Удаление товара из корзины
function removeFromCart(productId) {
    if (confirm('Удалить товар из корзины?')) {
        fetch('cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: 'action=remove&product_id=' + productId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Удаляем элемент из DOM
                const itemElement = document.getElementById('cart-item-' + productId);
                if (itemElement) itemElement.remove();
                
                // Обновляем счетчик в шапке
                const cartCount = document.querySelector('.cart-count');
                if (cartCount) cartCount.textContent = data.cart_count;
                
                // Проверяем, остались ли товары
                const remainingItems = document.querySelectorAll('.cart-item').length;
                
                if (remainingItems === 0) {
                    // Если корзина пуста, перезагружаем страницу для показа пустой корзины
                    location.reload();
                } else {
                    // Обновляем общие суммы
                    document.getElementById('items-count').textContent = data.cart_count;
                    document.getElementById('total-sum').textContent = formatPrice(data.total);
                    document.getElementById('cart-subtitle').innerHTML = data.cart_count + ' блюда на сумму ' + formatPrice(data.total);
                    
                    // Обновляем доставку
                    if (data.delivery_cost > 0) {
                        document.getElementById('delivery-cost').innerHTML = formatPrice(data.delivery_cost);
                    } else {
                        document.getElementById('delivery-cost').innerHTML = 'Бесплатно';
                    }
                    
                    // Обновляем уведомление о бесплатной доставке
                    const deliveryNotice = document.getElementById('free-delivery-notice');
                    if (data.total < 1500 && data.total > 0) {
                        deliveryNotice.innerHTML = '<span>Добавьте блюд на ' + formatPrice(1500 - data.total) + ' для бесплатной доставки</span>';
                    } else if (data.total >= 1500) {
                        deliveryNotice.innerHTML = '<span> Доставка бесплатная!</span>';
                    } else {
                        deliveryNotice.innerHTML = '';
                    }
                    
                    // Обновляем итоговую сумму
                    document.getElementById('final-total').textContent = formatPrice(data.final_total);
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }
}
</script>

<?php include 'footer.php'; ?>