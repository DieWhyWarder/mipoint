<?php
$site_title = site_setting("site_title", "MiPoint");
$site_subtitle = site_setting("site_subtitle", "Техника Xiaomi");
$flash = pull_flash();
$current_script = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"]);
$is_admin_page = strpos($current_script, "/admin/") !== false;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $site_title ?></title>
    <link rel="icon" href="<?= site_url("images/logo.svg") ?>?v=adminfix1">
    <link rel="stylesheet" href="<?= site_url("styles/style.css") ?>?v=adminfix1">
    <?php if ($is_admin_page) { ?>
        <link rel="stylesheet" href="<?= site_url("styles/admin.css") ?>?v=adminfix1">
    <?php } ?>
</head>
<body>
<header class="header" id="mainHeader">
    <div class="container header-row">
        <a href="<?= site_url("index.php") ?>" class="logo">
            <img src="<?= site_url("images/logo.svg") ?>" alt="<?= $site_title ?>">
        </a>

        <nav class="main-nav">
            <a href="<?= site_url("index.php") ?>">Главная</a>
            <a href="<?= site_url("catalog/index.php") ?>">Каталог</a>
            <a href="<?= site_url("delivery.php") ?>">Доставка и оплата</a>
            <a href="<?= site_url("contacts.php") ?>">Контакты</a>
        </nav>

        <div class="header-actions">
            <a href="<?= site_url("account/favorites.php") ?>" class="mini-link">Избранное</a>
            <a href="<?= site_url("account/cart.php") ?>" class="mini-link cart-link">Корзина <span class="counter"><?= cart_count() ?></span></a>

            <?php if (!user_auth()) { ?>
                <a href="<?= site_url("account/login.php") ?>" class="mini-link">Вход</a>
                <a href="<?= site_url("account/reg.php") ?>" class="button button-dark">Регистрация</a>
            <?php } else { ?>
                <?php if (user_admin()) { ?>
                    <a href="<?= site_url("admin/index.php") ?>" class="mini-link">Админка</a>
                <?php } ?>
                <a href="<?= site_url("account/profile.php") ?>" class="button button-profile"><?= user_name() ?></a>
            <?php } ?>
        </div>

        <button class="burger" type="button" id="burgerButton">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>

    <div class="mobile-nav" id="mobileNav">
        <a href="<?= site_url("index.php") ?>">Главная</a>
        <a href="<?= site_url("catalog/index.php") ?>">Каталог</a>
        <a href="<?= site_url("catalog/promotions.php") ?>">Акции</a>
        <a href="<?= site_url("delivery.php") ?>">Доставка и оплата</a>
        <a href="<?= site_url("about.php") ?>">О магазине</a>
        <a href="<?= site_url("contacts.php") ?>">Контакты</a>
        <a href="<?= site_url("account/favorites.php") ?>">Избранное</a>
        <a href="<?= site_url("account/cart.php") ?>">Корзина</a>
        <?php if (!user_auth()) { ?>
            <a href="<?= site_url("account/login.php") ?>">Вход</a>
            <a href="<?= site_url("account/reg.php") ?>">Регистрация</a>
        <?php } else { ?>
            <?php if (user_admin()) { ?>
                <a href="<?= site_url("admin/index.php") ?>">Админка</a>
            <?php } ?>
            <a href="<?= site_url("account/profile.php") ?>">Профиль</a>
        <?php } ?>
    </div>
</header>

<?php if ($is_admin_page && basename($current_script) != "index.php") { ?>
    <div class="admin-backbar">
        <div class="container">
            <a href="<?= site_url("admin/index.php") ?>" class="admin-backlink">← Назад в админку</a>
        </div>
    </div>
<?php } ?>

<main class="page">
<?php if ($flash) { ?>
    <div class="container">
        <div class="notice <?= $flash["type"] == "ok" ? "notice-ok" : "notice-bad" ?>"><?= htmlspecialchars($flash["message"], ENT_QUOTES, "UTF-8") ?></div>
    </div>
<?php } ?>
