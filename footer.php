</main>

<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h4>FoodMarket</h4>
                <p>Доставка вкусной еды с 2020 года. Готовим с любовью!</p>
            </div>
            <div class="footer-col">
                <h4>Навигация</h4>
                <ul>
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="catalog.php">Меню</a></li>
                    <li><a href="about.php">О нас</a></li>
                    <li><a href="contacts.php">Контакты</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Контакты</h4>
                <ul>
                    <li>+7 (999) 123-45-67</li>
                    <li>info@foodmarket.ru</li>
                    <li>г. Москва, ул. Гастрономическая, 15</li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Мы в соцсетях</h4>
                <div class="social-links">
                    <a href="#">VK</a>
                    <a href="#">Telegram</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2020-2026 FoodMarket. Все права защищены.</p>
        </div>
    </div>
</footer>

<a href="#" class="scroll-top" aria-label="Наверх" title="Наверх">↑</a>

<script>
// Прозрачная шапка — появляется фон при скролле
window.addEventListener('scroll', function() {
    const header = document.querySelector('.header');
    if (window.scrollY > 50) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
});

// Мобильное меню
const mobileBtn = document.querySelector('.mobile-menu-btn');
const navList = document.querySelector('.nav-list');

if (mobileBtn && navList) {
    mobileBtn.addEventListener('click', function() {
        navList.classList.toggle('active');
        this.textContent = navList.classList.contains('active') ? '✕' : '☰';
    });
    
    navList.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            navList.classList.remove('active');
            if (mobileBtn) mobileBtn.textContent = '☰';
        });
    });
}

// Кнопка "Наверх"
let scrollBtn = document.querySelector('.scroll-top');
if (scrollBtn) {
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
            scrollBtn.classList.add('visible');
        } else {
            scrollBtn.classList.remove('visible');
        }
    });
    
    scrollBtn.addEventListener('click', function(e) {
        e.preventDefault();
        window.scrollTo({top: 0, behavior: 'smooth'});
    });
}
</script>

</body>
</html>