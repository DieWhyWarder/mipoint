<?php
include "../components/core.php";
need_admin();

$products_count = $link->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()["total"];
$categories_count = $link->query("SELECT COUNT(*) as total FROM categories")->fetch_assoc()["total"];
$users_count = $link->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()["total"];
$orders_count = $link->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()["total"];
$revenue = $link->query("SELECT SUM(total) as total FROM orders WHERE status != 'Отменен'")->fetch_assoc()["total"];
$active_banners = $link->query("SELECT COUNT(*) as total FROM banners WHERE is_active = 1")->fetch_assoc()["total"];
$active_promocodes = $link->query("SELECT COUNT(*) as total FROM promocodes WHERE is_active = 1")->fetch_assoc()["total"];
$new_orders = $link->query("SELECT COUNT(*) as total FROM orders WHERE status = 'Новый'")->fetch_assoc()["total"];
$low_stock_count = $link->query("SELECT COUNT(*) as total FROM products WHERE stock <= 5 AND is_active = 1")->fetch_assoc()["total"];
$recent_orders = $link->query("SELECT id, customer_name, total, status, created_at FROM orders ORDER BY id DESC LIMIT 6");
$low_stock_products = $link->query("SELECT id, name, stock FROM products WHERE stock <= 5 AND is_active = 1 ORDER BY stock ASC, id DESC LIMIT 6");

$admin_title = "Панель управления";
$admin_description = "Удобный обзор магазина: каталог, баннеры, заказы, пользователи, промокоды и ключевые показатели в одной рабочей зоне.";
$admin_actions = array(
    array("href" => site_url("index.php"), "label" => "Открыть сайт", "class" => "button button-light"),
    array("href" => "product_form.php", "label" => "Добавить товар", "class" => "button button-main")
);

include "../components/header.php";
include "../components/admin_menu.php";
?>

<div class="summary-cards">
    <div class="summary-card"><span>Товаров</span><strong><?= $products_count ?></strong></div>
    <div class="summary-card"><span>Категорий</span><strong><?= $categories_count ?></strong></div>
    <div class="summary-card"><span>Пользователей</span><strong><?= $users_count ?></strong></div>
    <div class="summary-card"><span>Заказов</span><strong><?= $orders_count ?></strong></div>
    <div class="summary-card"><span>Выручка</span><strong><?= format_price($revenue ? $revenue : 0) ?></strong></div>
</div>

<div class="dashboard-grid">
    <div class="admin-card">
        <div class="admin-toolbar">
            <div>
                <h3>Основные разделы</h3>
                <p>Быстрый переход к самым востребованным действиям администратора.</p>
            </div>
        </div>

        <div class="quick-grid">
            <a href="products.php" class="quick-link-card">
                <h3>Товары</h3>
                <p>Управление карточками, изображениями, остатками и ценами.</p>
                <span class="badge badge-info">Всего <?= $products_count ?></span>
                <span class="button button-light">Открыть раздел</span>
            </a>
            <a href="orders.php" class="quick-link-card">
                <h3>Заказы</h3>
                <p>Контроль статусов, клиентских данных и состава оформленных заказов.</p>
                <span class="badge badge-wait">Новых <?= $new_orders ?></span>
                <span class="button button-light">Открыть раздел</span>
            </a>
            <a href="categories.php" class="quick-link-card">
                <h3>Категории</h3>
                <p>Структура витрины, сортировка и загрузка иконок разделов.</p>
                <span class="badge badge-ok">Активных <?= $categories_count ?></span>
                <span class="button button-light">Открыть раздел</span>
            </a>
            <a href="settings.php" class="quick-link-card">
                <h3>Настройки</h3>
                <p>Название магазина, контакты и текстовые блоки публичной части.</p>
                <span class="badge badge-info">Баннеров <?= $active_banners ?></span>
                <span class="button button-light">Открыть раздел</span>
            </a>
        </div>
    </div>

    <div class="admin-side-help">
        <div class="admin-card">
            <h3>Что требует внимания</h3>
            <div class="mini-stat-grid" style="margin-top:16px;">
                <div class="mini-stat">
                    <span>Новых заказов</span>
                    <strong><?= $new_orders ?></strong>
                </div>
                <div class="mini-stat">
                    <span>Активных промокодов</span>
                    <strong><?= $active_promocodes ?></strong>
                </div>
                <div class="mini-stat">
                    <span>Баннеров на главной</span>
                    <strong><?= $active_banners ?></strong>
                </div>
                <div class="mini-stat">
                    <span>Низкий остаток</span>
                    <strong><?= $low_stock_count ?></strong>
                </div>
            </div>
        </div>

        <div class="admin-card">
            <h3>Последние заказы</h3>
            <div class="admin-list" style="margin-top:16px;">
                <?php while ($order = $recent_orders->fetch_assoc()) { ?>
                    <div class="admin-list-item">
                        <div>
                            <strong>Заказ #<?= $order["id"] ?></strong>
                            <small><?= clear_value($order["customer_name"]) ?></small>
                        </div>
                        <div style="text-align:right;">
                            <b><?= format_price($order["total"]) ?></b>
                            <small><?= $order["status"] ?></small>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

        <div class="admin-card">
            <h3>Низкий остаток</h3>
            <div class="admin-list" style="margin-top:16px;">
                <?php if ($low_stock_products->num_rows == 0) { ?>
                    <div class="admin-note">Товаров с критически низким остатком сейчас нет.</div>
                <?php } else { ?>
                    <?php while ($item = $low_stock_products->fetch_assoc()) { ?>
                        <div class="admin-list-item">
                            <div>
                                <strong><?= clear_value($item["name"]) ?></strong>
                                <small>ID: <?= $item["id"] ?></small>
                            </div>
                            <div style="text-align:right;">
                                <b><?= $item["stock"] ?> шт.</b>
                                <small>Осталось на складе</small>
                            </div>
                        </div>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<?php include "../components/admin_end.php"; ?>
<?php include "../components/footer.php"; ?>
