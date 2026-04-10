<?php
if (!isset($admin_title)) {
    $admin_title = "Панель управления";
}

if (!isset($admin_description)) {
    $admin_description = "Управление сайтом и каталогом.";
}

if (!isset($admin_actions) || !is_array($admin_actions)) {
    $admin_actions = array();
}

if (!isset($admin_main_class)) {
    $admin_main_class = "";
}

$current_admin_page = basename($_SERVER["PHP_SELF"]);
$admin_menu = array(
    array(
        "href" => "index.php",
        "label" => "Обзор",
        "desc" => "Статистика и быстрые действия",
        "icon" => "OV"
    ),
    array(
        "href" => "products.php",
        "label" => "Товары",
        "desc" => "Каталог и карточки",
        "icon" => "PR"
    ),
    array(
        "href" => "categories.php",
        "label" => "Категории",
        "desc" => "Разделы и иконки",
        "icon" => "CT"
    ),
    array(
        "href" => "banners.php",
        "label" => "Баннеры",
        "desc" => "Слайдер на главной",
        "icon" => "BN"
    ),
    array(
        "href" => "orders.php",
        "label" => "Заказы",
        "desc" => "Статусы и состав",
        "icon" => "OR"
    ),
    array(
        "href" => "users.php",
        "label" => "Пользователи",
        "desc" => "Роли и аккаунты",
        "icon" => "US"
    ),
    array(
        "href" => "promocodes.php",
        "label" => "Промокоды",
        "desc" => "Скидки и активность",
        "icon" => "PC"
    ),
    array(
        "href" => "settings.php",
        "label" => "Настройки",
        "desc" => "Тексты и контакты",
        "icon" => "ST"
    )
);
?>

<div class="container admin-shell">
    <aside class="admin-sidebar">
        <div class="admin-sidebar-top">
            <div class="admin-chip">MiPoint Control</div>
            <h2>Админ-панель</h2>
            <p>Все основные разделы управления собраны в одном месте.</p>
        </div>

        <nav class="admin-side-nav">
            <?php foreach ($admin_menu as $item) { ?>
                <a href="<?= $item["href"] ?>" class="admin-side-link <?= $current_admin_page == $item["href"] ? "active" : "" ?>">
                    <span class="admin-side-icon"><?= $item["icon"] ?></span>
                    <span class="admin-side-copy">
                        <strong><?= $item["label"] ?></strong>
                        <small><?= $item["desc"] ?></small>
                    </span>
                </a>
            <?php } ?>
        </nav>

        <div class="admin-side-panel">
            <h3>Быстрые переходы</h3>
            <div class="admin-side-shortcuts">
                <a href="<?= site_url("index.php") ?>">Открыть витрину</a>
                <a href="<?= site_url("account/profile.php") ?>">Личный кабинет</a>
            </div>
            <div class="admin-side-user">
                <span>Текущий пользователь</span>
                <strong><?= clear_value(user_name()) ?></strong>
            </div>
        </div>
    </aside>

    <section class="admin-main <?= htmlspecialchars($admin_main_class, ENT_QUOTES, "UTF-8") ?>">
        <div class="admin-head">
            <div class="admin-head-copy">
                <div class="admin-kicker">Панель управления</div>
                <h1><?= $admin_title ?></h1>
                <p><?= $admin_description ?></p>
            </div>
            <?php if (!empty($admin_actions)) { ?>
                <div class="admin-head-actions">
                    <?php foreach ($admin_actions as $action) { ?>
                        <a href="<?= $action["href"] ?>" class="<?= isset($action["class"]) ? $action["class"] : "button button-light" ?>">
                            <?= $action["label"] ?>
                        </a>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
