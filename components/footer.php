</main>

<footer class="footer">
    <div class="container footer-grid">
        <div>
            <div class="footer-title"><?= site_setting("site_title", "MiPoint") ?></div>
            <p class="footer-text"><?= site_setting("footer_text", "Техника Xiaomi, Redmi и POCO с удобным каталогом, личным кабинетом и полноценным оформлением заказов.") ?></p>
        </div>
        <div>
            <div class="footer-title">Навигация</div>
            <a href="<?= site_url("catalog/index.php") ?>">Каталог</a>
            <a href="<?= site_url("catalog/promotions.php") ?>">Акции</a>
            <a href="<?= site_url("delivery.php") ?>">Доставка и оплата</a>
            <a href="<?= site_url("about.php") ?>">О магазине</a>
        </div>
        <div>
            <div class="footer-title">Покупателям</div>
            <a href="<?= site_url("contacts.php") ?>">Контакты</a>
            <a href="<?= site_url("account/favorites.php") ?>">Избранное</a>
            <a href="<?= site_url("account/cart.php") ?>">Корзина</a>
            <?php if (user_auth()) { ?><a href="<?= site_url("account/profile.php") ?>">Профиль</a><?php } ?>
        </div>
        <div>
            <div class="footer-title">Контакты</div>
            <a href="tel:<?= site_setting("contact_phone", "+7 (900) 123-45-67") ?>"><?= site_setting("contact_phone", "+7 (900) 123-45-67") ?></a>
            <a href="mailto:<?= site_setting("contact_email", "info@mipoint.store") ?>"><?= site_setting("contact_email", "info@mipoint.store") ?></a>
            <span><?= site_setting("contact_city", "Москва") ?></span>
        </div>
    </div>
</footer>

<script src="<?= site_url("scripts/main.js") ?>"></script>
</body>
</html>
