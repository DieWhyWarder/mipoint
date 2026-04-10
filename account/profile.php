<?php
include "../components/core.php";
need_auth();

$user = user_data();

if (isset($_POST["save_profile"])) {
    $fullname = safe_value($_POST["fullname"]);
    $email = safe_value($_POST["email"]);
    $phone = safe_value($_POST["phone"]);
    $login = safe_value($_POST["login"]);
    $id = (int)$_SESSION["user"]["id"];

    $check_user = $link->query("SELECT * FROM users WHERE (login = '$login' OR email = '$email') AND id != '$id'");

    if ($check_user->num_rows != 0) {
        $error = "Пользователь с таким логином или email уже существует.";
    } else {
        $link->query("UPDATE users SET fullname = '$fullname', email = '$email', phone = '$phone', login = '$login' WHERE id = '$id'");
        update_user_session();
        $user = user_data();
        $success = "Профиль обновлён.";
    }
}

if (isset($_POST["save_password"])) {
    $password = $_POST["password"];
    $password_repeat = $_POST["password_repeat"];
    $id = (int)$_SESSION["user"]["id"];

    if (mb_strlen($password) < 6) {
        $error = "Новый пароль должен содержать минимум 6 символов.";
    } elseif ($password != $password_repeat) {
        $error = "Пароли не совпадают.";
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $link->query("UPDATE users SET password = '$password_hash' WHERE id = '$id'");
        $success = "Пароль успешно изменён.";
    }
}

$last_orders = $link->query("SELECT * FROM orders WHERE user_id = '" . (int)$_SESSION["user"]["id"] . "' ORDER BY id DESC LIMIT 3");

include "../components/header.php";
?>

<div class="container">
    <div class="title-row">
        <div>
            <h1 style="margin:0;font-size:48px;">Профиль</h1>
            <p class="muted" style="margin:10px 0 0;">Личные данные, смена пароля и быстрый доступ к последним заказам.</p>
        </div>
    </div>

    <?php if (isset($success)) { ?>
        <div class="notice notice-ok"><?= $success ?></div>
    <?php } ?>

    <?php if (isset($error)) { ?>
        <div class="notice notice-bad"><?= $error ?></div>
    <?php } ?>

    <div class="profile-grid">
        <section class="profile-box">
            <h2 style="margin-top:0;">Личные данные</h2>
            <form action="" method="post">
                <div class="field">
                    <label>ФИО</label>
                    <input class="input" type="text" name="fullname" required value="<?= clear_value($user["fullname"]) ?>">
                </div>

                <div class="field" style="margin-top:16px;">
                    <label>Email</label>
                    <input class="input" type="email" name="email" required value="<?= clear_value($user["email"]) ?>">
                </div>

                <div class="field" style="margin-top:16px;">
                    <label>Телефон</label>
                    <input class="input" type="text" name="phone" data-phone required value="<?= clear_value($user["phone"]) ?>">
                </div>

                <div class="field" style="margin-top:16px;">
                    <label>Логин</label>
                    <input class="input" type="text" name="login" required value="<?= clear_value($user["login"]) ?>">
                </div>

                <div class="block-actions">
                    <button class="button button-main" type="submit" name="save_profile">Сохранить</button>
                </div>
            </form>
        </section>

        <section class="profile-box">
            <h2 style="margin-top:0;">Смена пароля</h2>
            <form action="" method="post">
                <div class="field">
                    <label>Новый пароль</label>
                    <input class="input" type="password" name="password" minlength="6" required>
                </div>

                <div class="field" style="margin-top:16px;">
                    <label>Повтор пароля</label>
                    <input class="input" type="password" name="password_repeat" minlength="6" required>
                </div>

                <div class="block-actions">
                    <button class="button button-main" type="submit" name="save_password">Обновить пароль</button>
                </div>
            </form>
        </section>

        <section class="profile-box">
            <h2 style="margin-top:0;">Быстрые действия</h2>
            <div class="block-actions">
                <a href="<?= site_url("account/orders.php") ?>" class="button button-main">Все заказы</a>
                <a href="<?= site_url("account/favorites.php") ?>" class="button button-light">Избранное</a>
                <a href="<?= site_url("catalog/index.php") ?>" class="button button-outline">Каталог</a>
                <a href="<?= site_url("account/logout.php") ?>" class="button button-dark">Выйти из аккаунта</a>
            </div>
        </section>
    </div>

    <section class="section">
        <div class="section-head">
            <div>
                <h2>Последние заказы</h2>
                <p>Быстрый переход к полному просмотру каждой покупки.</p>
            </div>
            <a href="<?= site_url("account/orders.php") ?>" class="button button-outline">Вся история</a>
        </div>

        <div class="table-box">
            <?php if ($last_orders->num_rows == 0) { ?>
                <div class="empty">Пока нет оформленных заказов.</div>
            <?php } else { ?>
                <div class="table-wrap">
                    <table>
                        <tr>
                            <th>Заказ</th>
                            <th>Дата</th>
                            <th>Доставка</th>
                            <th>Оплата</th>
                            <th>Сумма</th>
                            <th>Статус</th>
                            <th></th>
                        </tr>
                        <?php while ($order = $last_orders->fetch_assoc()) { ?>
                            <tr>
                                <td>#<?= $order["id"] ?></td>
                                <td><?= date("d.m.Y H:i", strtotime($order["created_at"])) ?></td>
                                <td><?= delivery_name($order["delivery_type"]) ?></td>
                                <td><?= payment_name($order["payment_type"]) ?></td>
                                <td><?= format_price($order["total"]) ?></td>
                                <td><?= order_status_badge($order["status"]) ?></td>
                                <td><a href="<?= site_url("account/order.php?id=" . $order["id"]) ?>" class="button button-light">Подробнее</a></td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
            <?php } ?>
        </div>
    </section>
</div>

<?php include "../components/footer.php"; ?>