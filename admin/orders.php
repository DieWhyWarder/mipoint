<?php
include "../components/core.php";
need_admin();

if (isset($_POST["update_status"])) {
    $id = (int)$_POST["id"];
    $status = safe_value($_POST["status"]);
    $link->query("UPDATE orders SET status = '$status' WHERE id = '$id'");
    $success = "Статус заказа обновлён.";
}

$search = "";
$status_filter = "";
$where = "WHERE 1";

if (isset($_POST["find_order"])) {
    $search = safe_value($_POST["search"]);
    $status_filter = safe_value($_POST["status_filter"]);

    if ($search != "") {
        $where .= " AND (orders.customer_name LIKE '%$search%' OR orders.email LIKE '%$search%' OR orders.phone LIKE '%$search%' OR orders.id LIKE '%$search%')";
    }

    if ($status_filter != "") {
        $where .= " AND orders.status = '$status_filter'";
    }
}

$orders_total = $link->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()["total"];
$orders_new = $link->query("SELECT COUNT(*) as total FROM orders WHERE status = 'Новый'")->fetch_assoc()["total"];
$orders_delivery = $link->query("SELECT COUNT(*) as total FROM orders WHERE status = 'В доставке'")->fetch_assoc()["total"];
$orders_done = $link->query("SELECT COUNT(*) as total FROM orders WHERE status = 'Завершен'")->fetch_assoc()["total"];
$orders = $link->query("SELECT * FROM orders $where ORDER BY id DESC");

$admin_title = "Заказы";
$admin_description = "Контроль статусов, фильтрация по клиенту и быстрый переход к подробному составу каждого заказа.";

include "../components/header.php";
include "../components/admin_menu.php";
?>

<?php if (isset($success)) { ?>
    <div class="notice notice-ok"><?= $success ?></div>
<?php } ?>

<div class="summary-cards">
    <div class="summary-card"><span>Всего заказов</span><strong><?= $orders_total ?></strong></div>
    <div class="summary-card"><span>Новых</span><strong><?= $orders_new ?></strong></div>
    <div class="summary-card"><span>В доставке</span><strong><?= $orders_delivery ?></strong></div>
    <div class="summary-card"><span>Завершённых</span><strong><?= $orders_done ?></strong></div>
</div>

<div class="table-box">
    <div class="admin-toolbar">
        <div class="admin-note">Для ускорения работы можно сразу менять статус заказа в таблице и открывать подробности в соседней вкладке.</div>
        <form action="" method="post" class="block-actions" style="margin-top:0;">
            <input class="input" style="width:320px;max-width:100%;" type="text" name="search" placeholder="Поиск по клиенту, телефону, email или номеру" value="<?= clear_value($search) ?>">
            <select name="status_filter" style="width:220px;max-width:100%;">
                <option value="">Все статусы</option>
                <option value="Новый" <?= $status_filter == "Новый" ? "selected" : "" ?>>Новый</option>
                <option value="Подтвержден" <?= $status_filter == "Подтвержден" ? "selected" : "" ?>>Подтвержден</option>
                <option value="В доставке" <?= $status_filter == "В доставке" ? "selected" : "" ?>>В доставке</option>
                <option value="Завершен" <?= $status_filter == "Завершен" ? "selected" : "" ?>>Завершен</option>
                <option value="Отменен" <?= $status_filter == "Отменен" ? "selected" : "" ?>>Отменен</option>
            </select>
            <button class="button button-main" type="submit" name="find_order">Показать</button>
            <a href="orders.php" class="button button-light">Сбросить</a>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <tr>
                <th>Номер</th>
                <th>Клиент</th>
                <th>Город</th>
                <th>Доставка</th>
                <th>Оплата</th>
                <th>Сумма</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
            <?php while ($order = $orders->fetch_assoc()) { ?>
                <tr>
                    <td>#<?= $order["id"] ?></td>
                    <td>
                        <strong><?= clear_value($order["customer_name"]) ?></strong>
                        <div class="muted small"><?= clear_value($order["phone"]) ?></div>
                    </td>
                    <td><?= clear_value($order["city"]) ?></td>
                    <td><?= delivery_name($order["delivery_type"]) ?></td>
                    <td><?= payment_name($order["payment_type"]) ?></td>
                    <td><?= format_price($order["total"]) ?></td>
                    <td>
                        <form action="" method="post">
                            <input type="hidden" name="id" value="<?= $order["id"] ?>">
                            <select name="status">
                                <option value="Новый" <?= $order["status"] == "Новый" ? "selected" : "" ?>>Новый</option>
                                <option value="Подтвержден" <?= $order["status"] == "Подтвержден" ? "selected" : "" ?>>Подтвержден</option>
                                <option value="В доставке" <?= $order["status"] == "В доставке" ? "selected" : "" ?>>В доставке</option>
                                <option value="Завершен" <?= $order["status"] == "Завершен" ? "selected" : "" ?>>Завершен</option>
                                <option value="Отменен" <?= $order["status"] == "Отменен" ? "selected" : "" ?>>Отменен</option>
                            </select>
                            <div class="block-actions" style="margin-top:10px;">
                                <button class="button button-outline" type="submit" name="update_status">Сохранить</button>
                            </div>
                        </form>
                    </td>
                    <td>
                        <div class="table-actions">
                            <a href="<?= site_url("account/order.php?id=" . $order["id"]) ?>" class="button button-light">Подробнее</a>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include "../components/admin_end.php"; ?>
<?php include "../components/footer.php"; ?>
