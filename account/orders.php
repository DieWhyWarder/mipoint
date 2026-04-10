<?php
include "../components/core.php";
need_auth();

$orders = $link->query("SELECT * FROM orders WHERE user_id = '" . (int)$_SESSION["user"]["id"] . "' ORDER BY id DESC");

include "../components/header.php";
?>

<div class="container">
    <div class="title-row">
        <div>
            <h1 style="margin:0;font-size:48px;">История заказов</h1>
            <p class="muted" style="margin:10px 0 0;">Все покупки с русскими названиями доставки, оплаты и статусами.</p>
        </div>
    </div>

    <div class="table-box">
        <?php if ($orders->num_rows == 0) { ?>
            <div class="empty">У вас пока нет заказов.</div>
        <?php } else { ?>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Номер</th>
                        <th>Дата</th>
                        <th>Город</th>
                        <th>Доставка</th>
                        <th>Оплата</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th></th>
                    </tr>
                    <?php while ($order = $orders->fetch_assoc()) { ?>
                        <tr>
                            <td>#<?= $order["id"] ?></td>
                            <td><?= date("d.m.Y H:i", strtotime($order["created_at"])) ?></td>
                            <td><?= $order["city"] ?></td>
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
</div>

<?php include "../components/footer.php"; ?>