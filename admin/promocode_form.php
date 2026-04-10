<?php
include "../components/core.php";
need_admin();

$id = 0;
$promo = array(
    "code" => "",
    "discount_percent" => 0,
    "is_active" => 1
);

if (isset($_GET["id"])) {
    $id = (int)$_GET["id"];
    $item = $link->query("SELECT * FROM promocodes WHERE id = '$id'");
    if ($item->num_rows != 0) {
        $promo = $item->fetch_assoc();
    }
}

if (isset($_POST["save_promocode"])) {
    $code = strtoupper(safe_value($_POST["code"]));
    $discount_percent = (int)$_POST["discount_percent"];
    $is_active = isset($_POST["is_active"]) ? 1 : 0;

    if ($code == "" || $discount_percent <= 0) {
        $error = "Укажите код и размер скидки.";
    } else {
        if ($id == 0) {
            $link->query("INSERT INTO promocodes(code, discount_percent, is_active) VALUES ('$code', '$discount_percent', '$is_active')");
        } else {
            $link->query("UPDATE promocodes SET code = '$code', discount_percent = '$discount_percent', is_active = '$is_active' WHERE id = '$id'");
        }

        go_to("admin/promocodes.php");
    }
}

$admin_title = $id == 0 ? "Добавление промокода" : "Редактирование промокода";
$admin_description = "Создай промокод, укажи размер скидки и при необходимости временно отключи его без удаления из базы.";
$admin_actions = array(
    array("href" => "promocodes.php", "label" => "К списку промокодов", "class" => "button button-light")
);
$admin_main_class = "narrow";

include "../components/header.php";
include "../components/admin_menu.php";
?>

<?php if (isset($error)) { ?>
    <div class="notice notice-bad"><?= $error ?></div>
<?php } ?>

<div class="admin-form-layout">
    <div class="form-box">
        <form action="" method="post">
            <div class="form-grid">
                <div class="field">
                    <label>Код</label>
                    <input class="input" type="text" name="code" required value="<?= clear_value($promo["code"]) ?>">
                </div>
                <div class="field">
                    <label>Скидка, %</label>
                    <input class="input" type="number" name="discount_percent" required min="1" max="99" value="<?= $promo["discount_percent"] ?>">
                </div>
            </div>

            <div class="block-actions">
                <label><input type="checkbox" name="is_active" value="1" <?= $promo["is_active"] == 1 ? "checked" : "" ?>> Активен</label>
            </div>

            <div class="block-actions">
                <button class="button button-main" type="submit" name="save_promocode">Сохранить промокод</button>
            </div>
        </form>
    </div>

    <aside class="admin-side-help">
        <div class="admin-card">
            <h3>Советы</h3>
            <ul class="admin-checklist">
                <li>Код лучше писать коротко и латиницей.</li>
                <li>Скидка задаётся в процентах и применяется к сумме заказа.</li>
                <li>Промокод можно отключить без удаления из системы.</li>
            </ul>
        </div>
    </aside>
</div>

<?php include "../components/admin_end.php"; ?>
<?php include "../components/footer.php"; ?>
