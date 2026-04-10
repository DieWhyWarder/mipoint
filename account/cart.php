<?php
include "../components/core.php";

if (isset($_POST["update_cart"])) {
    if (isset($_POST["qty"])) {
        foreach ($_POST["qty"] as $product_id => $qty) {
            $product_id = (int)$product_id;
            $qty = (int)$qty;

            if ($qty <= 0) {
                unset($_SESSION["cart"][$product_id]);
            } else {
                $_SESSION["cart"][$product_id] = $qty;
            }
        }
    }

    set_flash("ok", "Корзина обновлена.");
    go_to("account/cart.php");
}

if (isset($_POST["remove_item"])) {
    $product_id = (int)$_POST["remove_item"];
    unset($_SESSION["cart"][$product_id]);
    set_flash("ok", "Товар удалён из корзины.");
    go_to("account/cart.php");
}

if (isset($_POST["clear_cart"])) {
    $_SESSION["cart"] = array();
    set_flash("ok", "Корзина очищена.");
    go_to("account/cart.php");
}

include "../components/header.php";
?>

<div class="container">
    <div class="title-row">
        <div>
            <h1 style="margin:0;font-size:48px;">Корзина</h1>
            <p class="muted" style="margin:10px 0 0;">Проверьте состав заказа, количество товаров и переходите к оформлению.</p>
        </div>
    </div>

        <div class="cart-layout">
        <section class="table-box">
            <?php if (empty($_SESSION["cart"])) { ?>
                <div class="empty">В корзине пока нет товаров. Добавьте позиции из каталога.</div>
            <?php } else { ?>
                <form action="" method="post">
                    <?php
                    foreach ($_SESSION["cart"] as $product_id => $qty) {
                        $product_id = (int)$product_id;
                        $qty = (int)$qty;
                        $product = $link->query("SELECT * FROM products WHERE id = '$product_id'");

                        if ($product && $product->num_rows != 0) {
                            $product = $product->fetch_assoc();
                    ?>
                            <div class="cart-item">
                                <img src="<?= asset_url($product["main_image"]) ?>" alt="<?= $product["name"] ?>">
                                <div>
                                    <h3><?= $product["name"] ?></h3>
                                    <p><?= $product["short_description"] ?></p>
                                    <div class="price-row">
                                        <div class="price-main"><?= format_price($product["price"]) ?></div>
                                        <?php if ($product["old_price"] > $product["price"]) { ?>
                                            <div class="price-old"><?= format_price($product["old_price"]) ?></div>
                                        <?php } ?>
                                    </div>
                                </div>
                                <div>
                                    <div class="field" style="margin-bottom:10px;">
                                        <label>Количество</label>
                                        <input class="input" style="width:110px;" type="number" name="qty[<?= $product["id"] ?>]" min="1" value="<?= $qty ?>">
                                    </div>

                                    <button class="button button-outline" type="submit" name="remove_item" value="<?= $product["id"] ?>">Удалить</button>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>

                    <div class="block-actions">
                        <button class="button button-main" type="submit" name="update_cart">Обновить корзину</button>
                        <a href="<?= site_url("catalog/index.php") ?>" class="button button-light">Продолжить покупки</a>
                    </div>
                </form>
            <?php } ?>
        </section>

        <aside class="summary-box">
            <h2 style="margin-top:0;">Итог по корзине</h2>

            <div class="summary-list">
                <div><span>Товаров</span><strong><?= cart_count() ?></strong></div>
                <div><span>Сумма</span><strong><?= format_price(cart_sum()) ?></strong></div>
                <div><span>Доставка</span><strong>Выбирается на следующем шаге</strong></div>
            </div>

            <div class="block-actions">
                <a href="<?= site_url("account/checkout.php") ?>" class="button button-main">Оформить заказ</a>
                <form action="" method="post">
                    <button class="button button-outline" type="submit" name="clear_cart">Очистить корзину</button>
                </form>
            </div>
        </aside>
    </div>
</div>

<?php include "../components/footer.php"; ?>