<?php
include "components/core.php";
include "components/header.php";
?>

<div class="container">
    <section class="hero-mini">
        <h1>О магазине</h1>
        <p><?= site_setting("about_text", "MiPoint — магазин техники Xiaomi, Redmi и POCO с акцентом на аккуратный каталог, подробные карточки товаров и удобный пользовательский путь от выбора до получения заказа.") ?></p>
    </section>

    <section class="section">
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3>Быстрое оформление</h3>
                <p>Корзина, расчёт доставки и оформление заказа собраны в одной понятной последовательности без лишних шагов.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📦</div>
                <h3>Управление заказами</h3>
                <p>В личном кабинете видно историю покупок, статусы доставки и все контактные данные по оформленному заказу.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🛠</div>
                <h3>Полный контроль</h3>
                <p>Панель администратора помогает управлять товарами, категориями, баннерами, пользователями, заказами, промокодами и настройками сайта.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="products-grid">
            <div class="info-box">
                <h2 style="margin-top:0;">Каталог и карточки</h2>
                <p class="muted">Товары разбиты по категориям, поддерживают фильтрацию, сортировку, подробную карточку и подбор похожих позиций.</p>
            </div>

            <div class="info-box">
                <h2 style="margin-top:0;">Личный кабинет</h2>
                <p class="muted">Покупатель может редактировать профиль, смотреть историю заказов, открывать детали покупки и сохранять избранное.</p>
            </div>

            <div class="info-box">
                <h2 style="margin-top:0;">Административная часть</h2>
                <p class="muted">Для управления сайтом доступны товары, категории, баннеры, заказы, пользователи, промокоды и текстовые настройки магазина.</p>
            </div>
        </div>
    </section>
</div>

<?php include "components/footer.php"; ?>