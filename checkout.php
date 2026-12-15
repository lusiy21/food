<?php
session_start();
require_once 'config.php';

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
// Проверяем, есть ли товары в корзине
$cart_count = 0;
$cart_total = 0;
$cart_items = [];

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $ids_string = implode(',', $ids);
    $sql = "SELECT * FROM products WHERE id IN ($ids_string)";
    $result = mysqli_query($connect, $sql);
    
    if ($result) {
        while ($product = mysqli_fetch_assoc($result)) {
            $product_id = $product['id'];
            $quantity = $_SESSION['cart'][$product_id];
            $item_total = $product['price'] * $quantity;
            $cart_items[] = [
                'id' => $product_id,
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => $quantity,
                'total' => $item_total
            ];
            $cart_total += $item_total;
            $cart_count += $quantity;
        }
    }
}

// Если корзина пуста, перенаправляем в каталог
if (empty($cart_items)) {
    header('Location: catalog.php');
    exit;
}

// Обработка отправки формы
$order_success = false;
$order_error = '';
$order_id = 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_order'])) {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $delivery = trim($_POST['delivery'] ?? '');
    $payment = trim($_POST['payment'] ?? '');
    $comment = trim($_POST['comment'] ?? '');
    $agree = isset($_POST['agree']) ? true : false;
    
    $errors = [];
    
    if (empty($name)) $errors[] = 'Введите ваше имя';
    if (empty($phone)) $errors[] = 'Введите телефон';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Введите корректный email';
    if ($delivery != 'pickup' && empty($address)) $errors[] = 'Введите адрес доставки';
    if (!$agree) $errors[] = 'Подтвердите согласие с условиями';
    
    // Рассчитываем стоимость доставки
    $delivery_cost = 0;
    if ($delivery == 'courier') {
        $delivery_cost = ($cart_total >= 1500) ? 0 : 300;
    } elseif ($delivery == 'post') {
        $delivery_cost = 500;
    }
    
    $total = $cart_total + $delivery_cost;
    
    if (empty($errors)) {
        // Сохраняем заказ в БД
        $sql = "INSERT INTO orders (name, email, phone, address, delivery, payment, comment, total, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'new', NOW())";
        $stmt = mysqli_prepare($connect, $sql);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssssssi", $name, $email, $phone, $address, $delivery, $payment, $comment, $total);
            
            if (mysqli_stmt_execute($stmt)) {
                $order_id = mysqli_insert_id($connect);
                
                // Сохраняем товары заказа
                $item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
                $item_stmt = mysqli_prepare($connect, $item_sql);
                
                if ($item_stmt) {
                    foreach ($cart_items as $item) {
                        mysqli_stmt_bind_param($item_stmt, "iiii", $order_id, $item['id'], $item['quantity'], $item['price']);
                        mysqli_stmt_execute($item_stmt);
                    }
                    mysqli_stmt_close($item_stmt);
                }
                
                // Очищаем корзину
                $_SESSION['cart'] = [];
                $order_success = true;
            } else {
                $order_error = 'Ошибка при оформлении заказа. Попробуйте позже.';
            }
            mysqli_stmt_close($stmt);
        } else {
            $order_error = 'Ошибка подготовки запроса. Попробуйте позже.';
        }
    } else {
        $order_error = implode('<br>', $errors);
    }
}

include 'header.php';
?>

<main>
    <div class="container">
        <div class="checkout-header">
            <h1 class="checkout-title">Оформление заказа</h1>
            <p class="checkout-subtitle">Заполните данные для доставки</p>
        </div>

        <?php if ($order_success): ?>
            <div class="order-success">
                <h2>Заказ успешно оформлен!</h2>
                <p>Номер вашего заказа: <strong>#<?php echo $order_id; ?></strong></p>
                <p>Наш менеджер свяжется с вами в ближайшее время для подтверждения заказа.</p>
                <div class="success-actions">
                    <a href="catalog.php" class="btn-primary">Вернуться в меню</a>
                    <a href="index.php" class="btn-outline">На главную</a>
                </div>
            </div>
        <?php else: ?>
            <div class="checkout-wrapper">
                <form method="POST" action="" class="checkout-form">
                    <div class="checkout-grid">
                        <!-- Данные покупателя -->
                        <div class="checkout-section">
                            <div class="section-header">
                                <h3>Данные покупателя</h3>
                            </div>
                            <div class="form-group">
                                <label for="name">Ваше имя *</label>
                                <input type="text" id="name" name="name" required placeholder="Иван Иванов" value="<?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="phone">Телефон *</label>
                                <input type="tel" id="phone" name="phone" required placeholder="+7 (___) ___-__-__">
                            </div>
                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" name="email" required placeholder="example@mail.ru" value="<?php echo isset($_SESSION['user_email']) ? htmlspecialchars($_SESSION['user_email']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="address">Адрес доставки <span class="required-hint">*</span></label>
                                <textarea id="address" name="address" rows="3" placeholder="Город, улица, дом, квартира"></textarea>
                            </div>
                        </div>

                        <!-- Способ доставки -->
                        <div class="checkout-section">
                            <div class="section-header">
                                <h3>Способ доставки</h3>
                            </div>
                            <div class="options-list">
                                <label class="option-item">
                                    <input type="radio" name="delivery" value="courier" checked>
                                    <div class="option-content">
                                        <span class="option-title">Курьерская доставка</span>
                                        <span class="option-price" id="courierPrice">
                                            <?php echo ($cart_total >= 1500) ? 'Бесплатно' : '300 ₽'; ?>
                                        </span>
                                        <span class="option-desc">
                                            Доставка по Москве в течение 45-60 минут
                                        </span>
                                    </div>
                                </label>
                                <label class="option-item">
                                    <input type="radio" name="delivery" value="pickup">
                                    <div class="option-content">
                                        <span class="option-title">Самовывоз</span>
                                        <span class="option-price">Бесплатно</span>
                                        <span class="option-desc">ул. Гастрономическая, 15 (ежедневно с 10:00 до 21:00)</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Способ оплаты -->
                        <div class="checkout-section">
                            <div class="section-header">
                                <h3>Способ оплаты</h3>
                            </div>
                            <div class="options-list">
                                <label class="option-item">
                                    <input type="radio" name="payment" value="card" checked>
                                    <div class="option-content">
                                        <span class="option-title">Банковской картой</span>
                                        <span class="option-desc">Visa, Mastercard, МИР</span>
                                    </div>
                                </label>
                                <label class="option-item">
                                    <input type="radio" name="payment" value="cash">
                                    <div class="option-content">
                                        <span class="option-title">Наличными</span>
                                        <span class="option-desc">Оплата при получении</span>
                                    </div>
                                </label>
                                <label class="option-item">
                                    <input type="radio" name="payment" value="sbp">
                                    <div class="option-content">
                                        <span class="option-title">СБП</span>
                                        <span class="option-desc">Оплата через Систему быстрых платежей</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Комментарий -->
                        <div class="checkout-section">
                            <div class="section-header">
                                <h3>Комментарий к заказу</h3>
                            </div>
                            <textarea name="comment" rows="4" placeholder="Пожелания к заказу, удобное время доставки..."></textarea>
                        </div>
                    </div>

                    <!-- Блок с заказом -->
                    <div class="order-preview">
                        <h3>Ваш заказ</h3>
                        <div class="order-items">
                            <?php foreach ($cart_items as $item): ?>
                            <div class="order-item">
                                <span class="item-name"><?php echo htmlspecialchars($item['name']); ?></span>
                                <span class="item-quantity">x<?php echo $item['quantity']; ?></span>
                                <span class="item-price"><?php echo number_format($item['total'], 0, '', ' '); ?> ₽</span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="order-totals">
                            <div class="total-row">
                                <span>Сумма заказа:</span>
                                <span><?php echo number_format($cart_total, 0, '', ' '); ?> ₽</span>
                            </div>
                            <div class="total-row delivery-total">
                                <span>Доставка:</span>
                                <span class="delivery-cost-display">
                                    <?php echo ($cart_total >= 1500) ? 'Бесплатно' : '300 ₽'; ?>
                                </span>
                            </div>
                            <div class="total-row grand-total">
                                <span>Итого:</span>
                                <span class="grand-total-value">
                                    <?php 
                                    $delivery_fee = ($cart_total >= 1500) ? 0 : 300;
                                    echo number_format($cart_total + $delivery_fee, 0, '', ' '); ?> ₽
                                </span>
                            </div>
                        </div>
                        <?php if ($cart_total < 1500): ?>
                        <div class="free-delivery-hint">
                             Добавьте блюд на <strong><?php echo number_format(1500 - $cart_total, 0, '', ' '); ?> ₽</strong> для бесплатной доставки
                        </div>
                        <?php else: ?>
                        <div class="free-delivery-active">
                             Бесплатная доставка уже применена к вашему заказу!
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($order_error): ?>
                        <div class="error-message">
                            <span>⚠️</span> <?php echo $order_error; ?>
                        </div>
                    <?php endif; ?>

                    <div class="checkout-confirm">
                        <label class="agreement">
                            <input type="checkbox" name="agree" required>
                            <span>Я согласен с <a href="#">условиями обработки персональных данных</a></span>
                        </label>
                        <button type="submit" name="submit_order" class="btn-submit">Подтвердить заказ</button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>
</main>


<script>
// Обновление суммы при выборе способа доставки
function updateDeliveryCost() {
    const cartTotal = <?php echo $cart_total; ?>;
    const selectedDelivery = document.querySelector('input[name="delivery"]:checked').value;
    let deliveryCost = 0;
    
    if (selectedDelivery === 'courier') {
        deliveryCost = (cartTotal >= 1500) ? 0 : 300;
    } else if (selectedDelivery === 'post') {
        deliveryCost = 500;
    }
    
    const total = cartTotal + deliveryCost;
    
    const deliveryDisplay = document.querySelector('.delivery-cost-display');
    const grandTotal = document.querySelector('.grand-total-value');
    
    if (deliveryDisplay) {
        deliveryDisplay.textContent = deliveryCost === 0 ? 'Бесплатно' : deliveryCost + ' ₽';
    }
    if (grandTotal) {
        grandTotal.textContent = total.toLocaleString() + ' ₽';
    }
    
    // Обновляем отображение цены курьерской доставки
    const courierPrice = document.getElementById('courierPrice');
    if (courierPrice) {
        courierPrice.textContent = (cartTotal >= 1500) ? 'Бесплатно' : '300 ₽';
    }
}

document.querySelectorAll('input[name="delivery"]').forEach(radio => {
    radio.addEventListener('change', updateDeliveryCost);
});


// Маска для телефона
const phoneInput = document.getElementById('phone');
if (phoneInput) {
    phoneInput.addEventListener('input', function(e) {
        let value = this.value.replace(/\D/g, '');
        if (value.length > 11) value = value.slice(0, 11);
        let formatted = '';
        if (value.length > 0) formatted = '+' + value;
        this.value = formatted;
    });
}
</script>

<?php include 'footer.php'; ?>