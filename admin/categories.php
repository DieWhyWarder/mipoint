<?php
include "../components/core.php";
need_admin();

if (isset($_POST["delete_category"])) {
    $id = (int)$_POST["id"];
    $link->query("DELETE FROM categories WHERE id = '$id'");
    $success = "Категория удалена.";
}

$categories_total = $link->query("SELECT COUNT(*) as total FROM categories")->fetch_assoc()["total"];
$categories_active = $link->query("SELECT COUNT(*) as total FROM categories WHERE is_active = 1")->fetch_assoc()["total"];
$categories_hidden = $link->query("SELECT COUNT(*) as total FROM categories WHERE is_active = 0")->fetch_assoc()["total"];
$categories = $link->query("SELECT * FROM categories ORDER BY sort_order ASC, id ASC");

$admin_title = "Категории";
$admin_description = "Разделы каталога, иконки, порядок вывода и доступность категорий на витрине магазина.";
$admin_actions = array(
    array("href" => "category_form.php", "label" => "Добавить категорию", "class" => "button button-main")
);

include "../components/header.php";
include "../components/admin_menu.php";
?>

<?php if (isset($success)) { ?>
    <div class="notice notice-ok"><?= $success ?></div>
<?php } ?>

<div class="summary-cards">
    <div class="summary-card"><span>Всего категорий</span><strong><?= $categories_total ?></strong></div>
    <div class="summary-card"><span>Активных</span><strong><?= $categories_active ?></strong></div>
    <div class="summary-card"><span>Скрытых</span><strong><?= $categories_hidden ?></strong></div>
</div>

<div class="table-box">
    <div class="admin-toolbar">
        <div class="admin-note">Здесь удобно управлять структурой каталога. Для каждой категории можно задать текстовую или графическую иконку.</div>
    </div>

    <div class="table-wrap">
        <table>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Иконка</th>
                <th>Сортировка</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
            <?php while ($category = $categories->fetch_assoc()) { ?>
                <tr>
                    <td>#<?= $category["id"] ?></td>
                    <td>
                        <strong><?= clear_value($category["name"]) ?></strong>
                        <div class="muted small"><?= clear_value($category["slug"]) ?></div>
                    </td>
                    <td>
                        <div class="table-icon">
                            <?= render_category_icon($category["icon"], $category["name"]) ?>
                        </div>
                    </td>
                    <td><?= $category["sort_order"] ?></td>
                    <td><?= $category["is_active"] == 1 ? '<span class="badge badge-ok">Активна</span>' : '<span class="badge badge-bad">Скрыта</span>' ?></td>
                    <td>
                        <div class="table-actions">
                            <a href="category_form.php?id=<?= $category["id"] ?>" class="button button-light">Редактировать</a>
                            <a href="<?= site_url("catalog/index.php?category=" . $category["slug"]) ?>" class="button button-outline">Открыть</a>
                            <form action="" method="post">
                                <input type="hidden" name="id" value="<?= $category["id"] ?>">
                                <button class="button button-danger" type="submit" name="delete_category">Удалить</button>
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
