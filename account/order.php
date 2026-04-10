<?php
include "../components/core.php";
need_auth();

if (!isset($_GET["id"])) {
    go_to("account/orders.php");
}

$id = (int)$_GET["id"];
$user_id = (int)$_SESSION["user"]["id"];

if (user_admin()) {
    $order = $link->query("SELECT * FROM orders WHERE id = '$id'");
} else {
    $order = $link->query("SELECT * FROM orders WHERE id = '$id' AND user_id = '$user_id'");
}

if ($order->num_rows == 0) {
    go_to("account/orders.php");
}

$order = $order->fetch_assoc();
$items = $link->query("SELECT * FROM order_items WHERE order_id = '$id' ORDER BY id ASC");

include "../components/header.php";
?>

<div class="container">
    <div class="title-row">
        <div>
            <h1 style="margin:0;font-size:48px;">Заказ #<?= $order["id"] ?></h1>
            <p class="muted" style="margin:10px 0 0;">Подробный просмотр состава заказа, контактов и параметров доставки.</p>
        </div>
        <a href="<?= user_admin() ? site_url("admin/orders.php") : site_url("account/orders.php") ?>" class="button button-light">Назад</a>
    </div>

    <div class="cart-layout">
        <section class="order-box">
            <h2 style="margin-top:0;">Состав заказа</h2>

            <?php while ($item = $items->fetch_assoc()) { ?>
                <div style="display:flex;justify-content:space-between;gap:12px;padding:16px;border-radius:20px;background:rgba(255,255,255,0.48);margin-bottom:12px;">
                    <div>
                        <strong><?= $item["product_name"] ?></strong>
                        <div class="muted">Количество: <?= $item["quantity"] ?></div>
                    </div>
                    <strong><?= format_price($item["line_total"]) ?></strong>
                </div>
            <?php } ?>
        </section>

        <aside class="summary-box">
            <h2 style="margin-top:0;">Данные заказа</h2>
            <div class="summary-list">
                <div><span>Покупатель</span><strong><?= $order["customer_name"] ?></strong></div>
                <div><span>Email</span><strong><?= $order["email"] ?></strong></div>
                <div><span>Телефон</span><strong><?= $order["phone"] ?></strong></div>
                <div><span>Город</span><strong><?= $order["city"] ?></strong></div>
                <div><span>Адрес</span><strong><?= $order["address"] ?></strong></div>
                <div><span>Доставка</span><strong><?= delivery_name($order["delivery_type"]) ?></strong></div>
                <div><span>Оплата</span><strong><?= payment_name($order["payment_type"]) ?></strong></div>
                <div><span>Промокод</span><strong><?= $order["promocode"] != "" ? $order["promocode"] : "—" ?></strong></div>
                <div><span>Скидка</span><strong><?= (int)$order["discount_percent"] ?>%</strong></div>
                <div><span>Сумма</span><strong><?= format_price($order["subtotal"]) ?></strong></div>
                <div><span>Итого</span><strong><?= format_price($order["total"]) ?></strong></div>
                <div><span>Статус</span><strong><?= strip_tags(order_status_badge($order["status"])) ?></strong></div>
            </div>
        </aside>
    </div>
</div>

<?php include "../components/footer.php"; ?>