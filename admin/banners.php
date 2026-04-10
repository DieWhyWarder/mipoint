<?php
include "../components/core.php";
need_admin();

if (isset($_POST["delete_banner"])) {
    $id = (int)$_POST["id"];
    $link->query("DELETE FROM banners WHERE id = '$id'");
    $success = "Баннер удалён.";
}

$banners_total = $link->query("SELECT COUNT(*) as total FROM banners")->fetch_assoc()["total"];
$banners_active = $link->query("SELECT COUNT(*) as total FROM banners WHERE is_active = 1")->fetch_assoc()["total"];
$banners = $link->query("SELECT * FROM banners ORDER BY sort_order ASC, id ASC");

$admin_title = "Баннеры";
$admin_description = "Управление автослайдером на главной странице: тексты, кнопки, изображения и порядок показа.";
$admin_actions = array(
    array("href" => "banner_form.php", "label" => "Добавить баннер", "class" => "button button-main")
);

include "../components/header.php";
include "../components/admin_menu.php";
?>

<?php if (isset($success)) { ?>
    <div class="notice notice-ok"><?= $success ?></div>
<?php } ?>

<div class="summary-cards">
    <div class="summary-card"><span>Всего баннеров</span><strong><?= $banners_total ?></strong></div>
    <div class="summary-card"><span>Активных</span><strong><?= $banners_active ?></strong></div>
</div>

<div class="table-box">
    <div class="admin-toolbar">
        <div class="admin-note">Баннеры выводятся в соответствии с полем сортировки. Отключённые элементы не показываются на главной странице.</div>
    </div>

    <div class="table-wrap">
        <table>
            <tr>
                <th>ID</th>
                <th>Заголовок</th>
                <th>Кнопка</th>
                <th>Порядок</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
            <?php while ($banner = $banners->fetch_assoc()) { ?>
                <tr>
                    <td>#<?= $banner["id"] ?></td>
                    <td>
                        <strong><?= clear_value($banner["title"]) ?></strong>
                        <div class="muted small"><?= clear_value($banner["subtitle"]) ?></div>
                    </td>
                    <td><?= clear_value($banner["button_text"]) ?></td>
                    <td><?= $banner["sort_order"] ?></td>
                    <td><?= $banner["is_active"] == 1 ? '<span class="badge badge-ok">Активен</span>' : '<span class="badge badge-bad">Скрыт</span>' ?></td>
                    <td>
                        <div class="table-actions">
                            <a href="banner_form.php?id=<?= $banner["id"] ?>" class="button button-light">Редактировать</a>
                            <form action="" method="post">
                                <input type="hidden" name="id" value="<?= $banner["id"] ?>">
                                <button class="button button-danger" type="submit" name="delete_banner">Удалить</button>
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
