<?php
include "../components/core.php";
need_admin();

$id = 0;
$product = array(
    "category_id" => "",
    "name" => "",
    "article" => "",
    "short_description" => "",
    "description" => "",
    "price" => "",
    "old_price" => "",
    "stock" => "",
    "warranty" => "12 мес.",
    "main_image" => "",
    "is_hit" => 0,
    "is_new" => 0,
    "is_active" => 1
);

if (isset($_GET["id"])) {
    $id = (int)$_GET["id"];
    $edit_product = $link->query("SELECT * FROM products WHERE id = '$id'");

    if ($edit_product->num_rows != 0) {
        $product = $edit_product->fetch_assoc();
    }
}

if (isset($_POST["save_product"])) {
    $category_id = (int)$_POST["category_id"];
    $name = safe_value($_POST["name"]);
    $article = safe_value($_POST["article"]);
    $short_description = safe_value($_POST["short_description"]);
    $description = safe_value($_POST["description"]);
    $price = (float)$_POST["price"];
    $old_price = (float)$_POST["old_price"];
    $stock = (int)$_POST["stock"];
    $warranty = safe_value($_POST["warranty"]);
    $is_hit = isset($_POST["is_hit"]) ? 1 : 0;
    $is_new = isset($_POST["is_new"]) ? 1 : 0;
    $is_active = isset($_POST["is_active"]) ? 1 : 0;

    if ($name == "" || $article == "" || $category_id == 0) {
        $error = "Заполните обязательные поля товара.";
    } else {
        $main_image = upload_image("main_image");

        if ($id == 0) {
            if ($main_image == "") {
                $main_image = "images/products/product_01.svg";
            }

            $link->query("INSERT INTO products(category_id, name, article, short_description, description, price, old_price, stock, warranty, main_image, is_hit, is_new, is_active) 
            VALUES ('$category_id', '$name', '$article', '$short_description', '$description', '$price', '$old_price', '$stock', '$warranty', '$main_image', '$is_hit', '$is_new', '$is_active')");

            $id = $link->insert_id;
        } else {
            if ($main_image == "") {
                $main_image = safe_value($_POST["current_main_image"]);
            }

            $link->query("UPDATE products SET 
            category_id = '$category_id',
            name = '$name',
            article = '$article',
            short_description = '$short_description',
            description = '$description',
            price = '$price',
            old_price = '$old_price',
            stock = '$stock',
            warranty = '$warranty',
            main_image = '$main_image',
            is_hit = '$is_hit',
            is_new = '$is_new',
            is_active = '$is_active'
            WHERE id = '$id'");
        }

        for ($i = 1; $i <= 3; $i++) {
            $extra_image = upload_image("extra_image_" . $i);

            if ($extra_image != "") {
                $link->query("INSERT INTO product_images(product_id, image) VALUES ('$id', '$extra_image')");
            }
        }

        go_to("admin/product_form.php?id=" . $id . "&saved=1");
    }
}

$categories = $link->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY sort_order ASC, name ASC");
$extra_images = $link->query("SELECT * FROM product_images WHERE product_id = '$id' ORDER BY id DESC");

$admin_title = $id == 0 ? "Добавление товара" : "Редактирование товара";
$admin_description = "Заполни карточку товара, цены, остаток и изображения. После сохранения можно сразу открыть товар на витрине.";
$admin_actions = array(
    array("href" => "products.php", "label" => "К списку товаров", "class" => "button button-light")
);

include "../components/header.php";
include "../components/admin_menu.php";
?>

<?php if (isset($_GET["saved"])) { ?>
    <div class="notice notice-ok">Товар сохранён.</div>
<?php } ?>

<?php if (isset($error)) { ?>
    <div class="notice notice-bad"><?= $error ?></div>
<?php } ?>

<div class="admin-form-layout">
    <div class="form-box">
        <form action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="current_main_image" value="<?= $product["main_image"] ?>">

            <div class="form-grid">
                <div class="field">
                    <label>Название</label>
                    <input class="input" type="text" name="name" required value="<?= clear_value($product["name"]) ?>">
                </div>

                <div class="field">
                    <label>Артикул</label>
                    <input class="input" type="text" name="article" required value="<?= clear_value($product["article"]) ?>">
                </div>

                <div class="field">
                    <label>Категория</label>
                    <select name="category_id" required>
                        <option value="">Выберите категорию</option>
                        <?php while ($category = $categories->fetch_assoc()) { ?>
                            <option value="<?= $category["id"] ?>" <?= $product["category_id"] == $category["id"] ? "selected" : "" ?>><?= clear_value($category["name"]) ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="field">
                    <label>Гарантия</label>
                    <input class="input" type="text" name="warranty" value="<?= clear_value($product["warranty"]) ?>">
                </div>

                <div class="field">
                    <label>Цена</label>
                    <input class="input" type="number" name="price" required value="<?= $product["price"] ?>">
                </div>

                <div class="field">
                    <label>Старая цена</label>
                    <input class="input" type="number" name="old_price" value="<?= $product["old_price"] ?>">
                </div>

                <div class="field">
                    <label>Остаток</label>
                    <input class="input" type="number" name="stock" required value="<?= $product["stock"] ?>">
                </div>

                <div class="field">
                    <label>Главное изображение</label>
                    <input class="input preview-input" type="file" name="main_image" data-preview="#mainPreview">
                    <div class="image-preview" id="mainPreview">
                        <?php if ($product["main_image"] != "") { ?>
                            <img src="<?= asset_url($product["main_image"]) ?>" alt="">
                        <?php } ?>
                    </div>
                </div>
            </div>

            <div class="field" style="margin-top:16px;">
                <label>Краткое описание</label>
                <textarea name="short_description"><?= clear_value($product["short_description"]) ?></textarea>
            </div>

            <div class="field" style="margin-top:16px;">
                <label>Полное описание</label>
                <textarea name="description"><?= clear_value($product["description"]) ?></textarea>
            </div>

            <div class="form-grid" style="margin-top:16px;">
                <div class="field">
                    <label>Доп. изображение 1</label>
                    <input class="input preview-input" type="file" name="extra_image_1" data-preview="#extraPreview1">
                    <div class="image-preview" id="extraPreview1"></div>
                </div>
                <div class="field">
                    <label>Доп. изображение 2</label>
                    <input class="input preview-input" type="file" name="extra_image_2" data-preview="#extraPreview2">
                    <div class="image-preview" id="extraPreview2"></div>
                </div>
                <div class="field">
                    <label>Доп. изображение 3</label>
                    <input class="input preview-input" type="file" name="extra_image_3" data-preview="#extraPreview3">
                    <div class="image-preview" id="extraPreview3"></div>
                </div>
            </div>

            <?php if ($extra_images->num_rows != 0) { ?>
                <div class="gallery-thumbs" style="margin-top:18px;">
                    <?php while ($image = $extra_images->fetch_assoc()) { ?>
                        <div class="image-preview"><img src="<?= asset_url($image["image"]) ?>" alt=""></div>
                    <?php } ?>
                </div>
            <?php } ?>

            <div class="block-actions">
                <label><input type="checkbox" name="is_hit" value="1" <?= $product["is_hit"] == 1 ? "checked" : "" ?>> Хит</label>
                <label><input type="checkbox" name="is_new" value="1" <?= $product["is_new"] == 1 ? "checked" : "" ?>> Новинка</label>
                <label><input type="checkbox" name="is_active" value="1" <?= $product["is_active"] == 1 ? "checked" : "" ?>> Активен</label>
            </div>

            <div class="block-actions">
                <button class="button button-main" type="submit" name="save_product">Сохранить товар</button>
                <?php if ($id != 0) { ?>
                    <a href="<?= site_url("catalog/product.php?id=" . $id) ?>" class="button button-outline">Открыть на витрине</a>
                <?php } ?>
            </div>
        </form>
    </div>

    <aside class="admin-side-help">
        <div class="admin-card">
            <h3>Памятка по товару</h3>
            <ul class="admin-checklist">
                <li>Главное изображение используется в каталоге и карточке товара.</li>
                <li>Старая цена нужна только если планируется показать скидку.</li>
                <li>Если отключить товар, он не будет отображаться в каталоге.</li>
            </ul>
        </div>
        <div class="admin-card">
            <h3>Быстрые ориентиры</h3>
            <div class="mini-stat-grid" style="margin-top:16px;">
                <div class="mini-stat">
                    <span>Цена</span>
                    <strong><?= $product["price"] != "" ? format_price($product["price"]) : "—" ?></strong>
                </div>
                <div class="mini-stat">
                    <span>Остаток</span>
                    <strong><?= $product["stock"] !== "" ? (int)$product["stock"] : 0 ?></strong>
                </div>
            </div>
        </div>
    </aside>
</div>

<?php include "../components/admin_end.php"; ?>
<?php include "../components/footer.php"; ?>
