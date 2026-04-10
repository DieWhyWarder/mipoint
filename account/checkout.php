<?php
include "../components/core.php";
need_auth();

if (empty($_SESSION["cart"])) {
    go_to("catalog/index.php");
}

$user = user_data();
$cities = city_list();
$promo_message = "";
$promo_ok = false;
$discount_percent_preview = 0;

if (isset($_POST["check_promocode"]) || isset($_POST["create_order"])) {
    $promocode_preview = strtoupper(safe_value($_POST["promocode"]));

    if ($promocode_preview != "") {
        $promo = $link->query("SELECT * FROM promocodes WHERE code = '$promocode_preview' AND is_active = 1");

        if ($promo && $promo->num_rows != 0) {
            $promo = $promo->fetch_assoc();
            $discount_percent_preview = (int)$promo["discount_percent"];
            $promo_ok = true;
            $promo_message = "Промокод активен. Скидка: " . $discount_percent_preview . "%";
        } else {
            $promo_message = "Промокод недоступен или не найден.";
        }
    } elseif (isset($_POST["check_promocode"])) {
        $promo_message = "Введите промокод для проверки.";
    }
}

if (isset($_POST["check_promocode"])) {
    if ($promo_message != "") {
        if ($promo_ok) {
            $success = $promo_message;
        } else {
            $error = $promo_message;
        }
    }
}

if (isset($_POST["create_order"])) {
    $customer_name = safe_value($_POST["customer_name"]);
    $email = safe_value($_POST["email"]);
    $phone = safe_value($_POST["phone"]);
    $city = safe_value($_POST["city"]);
    $address = safe_value($_POST["address"]);
    $delivery_type = safe_value($_POST["delivery_type"]);
    $payment_type = safe_value($_POST["payment_type"]);
    $comment = safe_value($_POST["comment"]);
    $promocode = strtoupper(safe_value($_POST["promocode"]));
    $phone_digits = preg_replace("/\D+/", "", $phone);

    if ($customer_name == "" || $email == "" || $phone == "" || $city == "" || $address == "" || $delivery_type == "" || $payment_type == "") {
        $error = "Заполните все обязательные поля.";
    } elseif (!valid_fullname($customer_name)) {
        $error = "Укажите корректное имя и фамилию.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Укажите корректный email.";
    } elseif (mb_strlen(preg_replace('/\D/u', '', $phone)) != 11) {
        $error = "Укажите корректный телефон.";
    } elseif (!in_array($city, $cities)) {
        $error = "Выберите город из списка.";
    } elseif (!valid_address($address)) {
        $error = "Укажите корректный адрес: улица, дом и при необходимости квартира или офис.";
    } elseif (!valid_comment($comment)) {
        $error = "Комментарий содержит недопустимые символы или слишком короткий.";
    } elseif ($promocode != "" && !$promo_ok) {
        $error = "Промокод не найден или недоступен.";
    } else {
        $subtotal = cart_sum();
        $discount_percent = $discount_percent_preview;
        $total = $subtotal;

        if ($discount_percent > 0) {
            $total = $subtotal - ($subtotal * $discount_percent / 100);
        }

        $user_id = (int)$_SESSION["user"]["id"];
        $order_status = "Новый";

        $link->query("INSERT INTO orders(user_id, customer_name, email, phone, city, address, delivery_type, payment_type, comment, promocode, discount_percent, subtotal, total, status) 
        VALUES ('$user_id', '$customer_name', '$email', '$phone', '$city', '$address', '$delivery_type', '$payment_type', '$comment', '$promocode', '$discount_percent', '$subtotal', '$total', '$order_status')");

        $order_id = $link->insert_id;

        foreach ($_SESSION["cart"] as $product_id => $qty) {
            $product_id = (int)$product_id;
            $qty = (int)$qty;
            $product = $link->query("SELECT * FROM products WHERE id = '$product_id'");

            if ($product && $product->num_rows != 0) {
                $product = $product->fetch_assoc();
                $product_name = safe_value($product["name"]);
                $price = (float)$product["price"];
                $line_total = $price * $qty;

                $link->query("INSERT INTO order_items(order_id, product_id, product_name, price, quantity, line_total) 
                VALUES ('$order_id', '$product_id', '$product_name', '$price', '$qty', '$line_total')");
            }
        }

        $_SESSION["cart"] = array();
        go_to("account/order.php?id=" . $order_id);
    }
}

include "../components/header.php";
?>

<div class="container">
    <div class="title-row">
        <div>
            <h1 style="margin:0;">Оформление заказа</h1>
            <p class="muted" style="margin:10px 0 0;">Контакты, доставка, способ оплаты и итог заказа в одном месте.</p>
        </div>
    </div>

    <?php if (isset($error)) { ?>
        <div class="notice notice-bad"><?= $error ?></div>
    <?php } ?>

    <?php if (isset($success)) { ?>
        <div class="notice notice-ok"><?= $success ?></div>
    <?php } ?>

    <div class="cart-layout">
        <section class="form-box">
            <form action="" method="post">
                <div class="form-grid">
                    <div class="field">
                        <label>Имя и фамилия</label>
                        <input class="input" type="text" name="customer_name" value="<?= isset($_POST["customer_name"]) ? clear_value($_POST["customer_name"]) : clear_value($user["fullname"]) ?>">
                    </div>

                    <div class="field">
                        <label>Email</label>
                        <input class="input" type="email" name="email" value="<?= isset($_POST["email"]) ? clear_value($_POST["email"]) : clear_value($user["email"]) ?>">
                    </div>

                    <div class="field">
                        <label>Телефон</label>
                        <input class="input" type="text" name="phone" data-phone value="<?= isset($_POST["phone"]) ? clear_value($_POST["phone"]) : clear_value($user["phone"]) ?>">
                    </div>

                    <div class="field">
                        <label>Город</label>
                        <select name="city">
                            <option value="">Выберите город</option>
                            <?php foreach ($cities as $city) { ?>
                                <option value="<?= $city ?>" <?= isset($_POST["city"]) && $_POST["city"] == $city ? "selected" : "" ?>><?= $city ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <div class="field" style="margin-top:16px;">
                    <label>Адрес</label>
                    <input class="input" type="text" name="address" placeholder="Улица, дом, квартира / офис" value="<?= isset($_POST["address"]) ? clear_value($_POST["address"]) : "" ?>">
                </div>

                <div class="form-grid" style="margin-top:16px;">
                    <div class="field">
                        <label>Способ доставки</label>
                        <select name="delivery_type">
                            <option value="">Выберите вариант</option>
                            <option value="pickup" <?= isset($_POST["delivery_type"]) && $_POST["delivery_type"] == "pickup" ? "selected" : "" ?>>Самовывоз</option>
                            <option value="courier" <?= isset($_POST["delivery_type"]) && $_POST["delivery_type"] == "courier" ? "selected" : "" ?>>Курьером</option>
                            <option value="cdek" <?= isset($_POST["delivery_type"]) && $_POST["delivery_type"] == "cdek" ? "selected" : "" ?>>СДЭК</option>
                            <option value="post" <?= isset($_POST["delivery_type"]) && $_POST["delivery_type"] == "post" ? "selected" : "" ?>>Почта России</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Способ оплаты</label>
                        <select name="payment_type">
                            <option value="">Выберите вариант</option>
                            <option value="card" <?= isset($_POST["payment_type"]) && $_POST["payment_type"] == "card" ? "selected" : "" ?>>Банковская карта</option>
                            <option value="cash" <?= isset($_POST["payment_type"]) && $_POST["payment_type"] == "cash" ? "selected" : "" ?>>Наличными</option>
                            <option value="sbp" <?= isset($_POST["payment_type"]) && $_POST["payment_type"] == "sbp" ? "selected" : "" ?>>СБП</option>
                            <option value="installment" <?= isset($_POST["payment_type"]) && $_POST["payment_type"] == "installment" ? "selected" : "" ?>>Рассрочка</option>
                        </select>
                    </div>
                </div>

                <div class="form-grid" style="margin-top:16px;">
                    <div class="field">
                        <label>Промокод</label>
                        <div class="inline-field">
                            <input class="input" type="text" name="promocode" placeholder="Например, MIPOINT10" value="<?= isset($_POST["promocode"]) ? clear_value($_POST["promocode"]) : "" ?>">
                            <button class="button button-light button-fit" type="submit" name="check_promocode" formnovalidate>Проверить</button>
                        </div>
                    </div>

                    <div class="field">
                        <label>Комментарий</label>
                        <input class="input" type="text" name="comment" placeholder="Дополнительные детали к заказу" value="<?= isset($_POST["comment"]) ? clear_value($_POST["comment"]) : "" ?>">
                    </div>
                </div>

                <div class="block-actions">
                    <button class="button button-main" type="submit" name="create_order">Подтвердить заказ</button>
                    <a href="<?= site_url("account/cart.php") ?>" class="button button-light">Вернуться в корзину</a>
                </div>
            </form>
        </section>

        <aside class="summary-box">
            <h2 style="margin-top:0;">Ваш заказ</h2>

            <?php
            foreach ($_SESSION["cart"] as $product_id => $qty) {
                $product_id = (int)$product_id;
                $qty = (int)$qty;
                $product = $link->query("SELECT * FROM products WHERE id = '$product_id'");
                if ($product && $product->num_rows != 0) {
                    $product = $product->fetch_assoc();
            ?>
                    <div style="display:flex;justify-content:space-between;gap:12px;margin-bottom:12px;">
                        <span><?= $product["name"] ?> × <?= $qty ?></span>
                        <strong><?= format_price($product["price"] * $qty) ?></strong>
                    </div>
            <?php
                }
            }
            ?>

            <hr style="border:none;border-top:1px solid rgba(39,54,76,0.08);margin:18px 0;">

            <div class="summary-list">
                <div><span>Товаров</span><strong><?= cart_count() ?></strong></div>
                <div><span>Сумма</span><strong><?= format_price(cart_sum()) ?></strong></div>
                <div><span>Скидка</span><strong><?= $discount_percent_preview > 0 ? $discount_percent_preview . "%" : "—" ?></strong></div>
                <div><span>Итого</span><strong><?= format_price($discount_percent_preview > 0 ? cart_sum() - (cart_sum() * $discount_percent_preview / 100) : cart_sum()) ?></strong></div>
                <div><span>Оплата</span><strong>Карта, СБП, наличные, рассрочка</strong></div>
            </div>
        </aside>
    </div>
</div>

<?php include "../components/footer.php"; ?>
