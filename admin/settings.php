<?php
include "../components/core.php";
need_admin();

if (isset($_POST["save_settings"])) {
    foreach ($_POST["settings"] as $key => $value) {
        $key = safe_value($key);
        $value = safe_value($value);

        $setting = $link->query("SELECT * FROM settings WHERE `key` = '$key'");

        if ($setting && $setting->num_rows != 0) {
            $link->query("UPDATE settings SET `value` = '$value' WHERE `key` = '$key'");
        } else {
            $link->query("INSERT INTO settings(`key`, `value`) VALUES ('$key', '$value')");
        }
    }

    $success = "Настройки обновлены.";
}

$admin_title = "Настройки сайта";
$admin_description = "Название магазина, контакты, текст о компании и подписи, которые видит пользователь на публичной части сайта.";
$admin_main_class = "narrow";

include "../components/header.php";
include "../components/admin_menu.php";
?>

<?php if (isset($success)) { ?>
    <div class="notice notice-ok"><?= $success ?></div>
<?php } ?>

<div class="admin-form-layout">
    <div class="form-box">
        <form action="" method="post">
            <div class="form-grid">
                <div class="field">
                    <label>Название магазина</label>
                    <input class="input" type="text" name="settings[site_title]" value="<?= clear_value(site_setting("site_title", "MiPoint")) ?>">
                </div>
                <div class="field">
                    <label>Подпись</label>
                    <input class="input" type="text" name="settings[site_subtitle]" value="<?= clear_value(site_setting("site_subtitle", "Техника Xiaomi")) ?>">
                </div>
                <div class="field">
                    <label>Телефон</label>
                    <input class="input" type="text" name="settings[contact_phone]" value="<?= clear_value(site_setting("contact_phone", "+7 (900) 123-45-67")) ?>">
                </div>
                <div class="field">
                    <label>Email</label>
                    <input class="input" type="text" name="settings[contact_email]" value="<?= clear_value(site_setting("contact_email", "info@mipoint.store")) ?>">
                </div>
                <div class="field">
                    <label>Город</label>
                    <input class="input" type="text" name="settings[contact_city]" value="<?= clear_value(site_setting("contact_city", "Москва")) ?>">
                </div>
            </div>

            <div class="field" style="margin-top:16px;">
                <label>Текст о магазине</label>
                <textarea name="settings[about_text]"><?= clear_value(site_setting("about_text", "MiPoint — магазин техники Xiaomi, Redmi и POCO с акцентом на аккуратный каталог, подробные карточки товаров и удобный пользовательский путь от выбора до получения заказа.")) ?></textarea>
            </div>

            <div class="field" style="margin-top:16px;">
                <label>Текст в футере</label>
                <textarea name="settings[footer_text]"><?= clear_value(site_setting("footer_text", "Техника Xiaomi, Redmi и POCO с удобным каталогом, личным кабинетом и полноценным оформлением заказов.")) ?></textarea>
            </div>

            <div class="block-actions">
                <button class="button button-main" type="submit" name="save_settings">Сохранить настройки</button>
            </div>
        </form>
    </div>

    <aside class="admin-side-help">
        <div class="admin-card">
            <h3>Что можно менять</h3>
            <ul class="admin-checklist">
                <li>Название магазина и подпись в шапке.</li>
                <li>Телефон, email и город на странице контактов.</li>
                <li>Описание компании на странице о магазине.</li>
                <li>Текст в футере, который отображается на всех страницах.</li>
            </ul>
        </div>
        <div class="admin-card">
            <h3>Совет</h3>
            <p>Старайся писать коротко и по делу: это поможет сохранить чистый и аккуратный вид публичной части сайта.</p>
        </div>
    </aside>
</div>

<?php include "../components/admin_end.php"; ?>
<?php include "../components/footer.php"; ?>
