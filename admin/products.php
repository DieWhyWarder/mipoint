<?php
include "../components/core.php";
need_admin();

if (isset($_POST["delete_product"])) {
    $id = (int)$_POST["id"];
    $link->query("DELETE FROM product_images WHERE product_id = '$id'");
    $link->query("DELETE FROM favorites WHERE product_id = '$id'");
    $link->query("DELETE FROM reviews WHERE product_id = '$id'");
    $link->query("DELETE FROM products WHERE id = '$id'");
    $success = "Товар удалён.";
}

$search = "";
$where = "WHERE 1";

if (isset($_POST["search_product"])) {
    $search = safe_value($_POST["search"]);
    if ($search != "") {
        $where .= " AND (products.name LIKE '%$search%' OR products.article LIKE '%$search%')";
    }
}

$products_total = $link->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()["total"];
$products_active = $link->query("SELECT COUNT(*) as total FROM products WHERE is_active = 1")->fetch_assoc()["total"];
$products_hits = $link->query("SELECT COUNT(*) as total FROM products WHERE is_hit = 1")->fetch_assoc()["total"];
$out_of_stock = $link->query("SELECT COUNT(*) as total FROM products WHERE stock <= 0")->fetch_assoc()["total"];

$products = $link->query("SELECT products.*, categories.name as category_name FROM products 
LEFT JOIN categories ON categories.id = products.category_id
$where
ORDER BY products.id DESC");

$admin_title = "Товары";
$admin_description = "Каталог, цены, остатки, изображения и быстрый переход к редактированию карточек товаров.";
$admin_actions = array(
    array("href" => "product_form.php", "label" => "Добавить товар", "class" => "button button-main")
);

include "../components/header.php";
include "../components/admin_menu.php";
?>

<?php if (isset($success)) { ?>
    <div class="notice notice-ok"><?= $success ?></div>
<?php } ?>

<div class="summary-cards">
    <div class="summary-card"><span>Всего товаров</span><strong><?= $products_total ?></strong></div>
    <div class="summary-card"><span>Активных</span><strong><?= $products_active ?></strong></div>
    <div class="summary-card"><span>Хитов</span><strong><?= $products_hits ?></strong></div>
    <div class="summary-card"><span>Нет в наличии</span><strong><?= $out_of_stock ?></strong></div>
</div>

<div class="table-box">
    <div class="admin-toolbar">
        <div class="admin-note">Используй поиск по названию или артикулу, а затем открывай нужную карточку для детального редактирования.</div>
        <form action="" method="post" class="block-actions" style="margin-top:0;">
            <input class="input" style="width:340px;max-width:100%;" type="text" name="search" placeholder="Поиск по названию или артикулу" value="<?= clear_value($search) ?>">
            <button class="button button-main" type="submit" name="search_product">Найти</button>
            <a href="products.php" class="button button-light">Сбросить</a>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <tr>
                <th>ID</th>
                <th>Товар</th>
                <th>Категория</th>
                <th>Цена</th>
                <th>Остаток</th>
                <th>Флаги</th>
                <th>Действия</th>
            </tr>
            <?php while ($product = $products->fetch_assoc()) { ?>
                <tr>
                    <td>#<?= $product["id"] ?></td>
                    <td>
                        <strong><?= clear_value($product["name"]) ?></strong>
                        <div class="muted small"><?= clear_value($product["article"]) ?></div>
                    </td>
                    <td><?= clear_value($product["category_name"]) ?></td>
                    <td><?= format_price($product["price"]) ?></td>
                    <td><?= $product["stock"] ?></td>
                    <td>
                        <?= $product["is_active"] == 1 ? '<span class="badge badge-ok">Активен</span>' : '<span class="badge badge-bad">Скрыт</span>' ?>
                        <?= $product["is_hit"] == 1 ? '<span class="badge badge-info">Хит</span>' : '' ?>
                        <?= $product["is_new"] == 1 ? '<span class="badge badge-wait">Новинка</span>' : '' ?>
                    </td>
                    <td>
                        <div class="table-actions">
                            <a href="product_form.php?id=<?= $product["id"] ?>" class="button button-light">Редактировать</a>
                            <a href="<?= site_url("catalog/product.php?id=" . $product["id"]) ?>" class="button button-outline">Открыть</a>
                            <form action="" method="post">
                                <input type="hidden" name="id" value="<?= $product["id"] ?>">
                                <button class="button button-danger" type="submit" name="delete_product">Удалить</button>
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
