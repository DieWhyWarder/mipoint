<?php
include "components/core.php";

if (isset($_POST["send_message"])) {
    $name = safe_value($_POST["name"]);
    $phone = safe_value($_POST["phone"]);
    $message = safe_value($_POST["message"]);

    if ($name == "" || $phone == "" || $message == "") {
        $error = "Заполните все поля формы.";
    } else {
        $success = "Сообщение отправлено. Мы свяжемся с вами.";
    }
}

include "components/header.php";
?>

<div class="container">
    <div class="cart-layout">
        <section class="hero-mini">
            <h1>Контакты</h1>
            <p>Связаться с магазином можно по телефону, email или через форму обратной связи.</p>

            <div class="info-list" style="margin-top:22px;">
                <div><span>Телефон</span><strong><?= site_setting("contact_phone", "+7 (900) 123-45-67") ?></strong></div>
                <div><span>Email</span><strong><?= site_setting("contact_email", "info@mipoint.store") ?></strong></div>
                <div><span>Город</span><strong><?= site_setting("contact_city", "Москва") ?></strong></div>
            </div>
        </section>

        <aside class="form-box">
            <?php if (isset($success)) { ?>
                <div class="notice notice-ok"><?= $success ?></div>
            <?php } ?>

            <?php if (isset($error)) { ?>
                <div class="notice notice-bad"><?= $error ?></div>
            <?php } ?>

            <form action="" method="post">
                <div class="field">
                    <label>Ваше имя</label>
                    <input class="input" type="text" name="name" required>
                </div>

                <div class="field" style="margin-top:16px;">
                    <label>Телефон</label>
                    <input class="input" type="text" name="phone" data-phone required>
                </div>

                <div class="field" style="margin-top:16px;">
                    <label>Сообщение</label>
                    <textarea name="message" required placeholder="Напишите, чем можем помочь"></textarea>
                </div>

                <div class="block-actions">
                    <button class="button button-main" type="submit" name="send_message">Отправить</button>
                </div>
            </form>
        </aside>
    </div>
</div>

<?php include "components/footer.php"; ?>