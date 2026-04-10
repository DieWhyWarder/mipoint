<?php
include "../components/core.php";
need_admin();

if (isset($_POST["delete_promocode"])) {
    $id = (int)$_POST["id"];
    $link->query("DELETE FROM promocodes WHERE id = '$id'");
    $success = "Промокод удалён.";
}

$promocodes_total = $link->query("SELECT COUNT(*) as total FROM promocodes")->fetch_assoc()["total"];
$promocodes_active = $link->query("SELECT COUNT(*) as total FROM promocodes WHERE is_active = 1")->fetch_assoc()["total"];
$promocodes = $link->query("SELECT * FROM promocodes ORDER BY id DESC");

$admin_title = "Промокоды";
$admin_description = "Управление скидками в процентах, активацией кодов и их отображением в оформлении заказа.";
$admin_actions = array(
    array("href" => "promocode_form.php", "label" => "Добавить промокод", "class" => "button button-main")
);

include "../components/header.php";
include "../components/admin_menu.php";
?>

<?php if (isset($success)) { ?>
    <div class="notice notice-ok"><?= $success ?></div>
<?php } ?>

<div class="summary-cards">
    <div class="summary-card"><span>Всего промокодов</span><strong><?= $promocodes_total ?></strong></div>
    <div class="summary-card"><span>Активных</span><strong><?= $promocodes_active ?></strong></div>
</div>

<div class="table-box">
    <div class="admin-toolbar">
        <div class="admin-note">Промокоды можно временно скрывать, не удаляя из базы. Активные коды доступны на странице оформления заказа.</div>
    </div>

    <div class="table-wrap">
        <table>
            <tr>
                <th>ID</th>
                <th>Код</th>
                <th>Скидка</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
            <?php while ($promo = $promocodes->fetch_assoc()) { ?>
                <tr>
                    <td>#<?= $promo["id"] ?></td>
                    <td><strong><?= clear_value($promo["code"]) ?></strong></td>
                    <td><?= $promo["discount_percent"] ?>%</td>
                    <td><?= $promo["is_active"] == 1 ? '<span class="badge badge-ok">Активен</span>' : '<span class="badge badge-bad">Скрыт</span>' ?></td>
                    <td>
                        <div class="table-actions">
                            <a href="promocode_form.php?id=<?= $promo["id"] ?>" class="button button-light">Редактировать</a>
                            <form action="" method="post">
                                <input type="hidden" name="id" value="<?= $promo["id"] ?>">
                                <button class="button button-danger" type="submit" name="delete_promocode">Удалить</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include "../components/admin_end.php"; ?>
<?php include "../components/footer.php"; ?>
