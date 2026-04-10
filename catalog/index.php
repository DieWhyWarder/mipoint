<?php
include "../components/core.php";

if (isset($_GET["category"])) {
    $category_slug = safe_value($_GET["category"]);
    $get_category = $link->query("SELECT * FROM categories WHERE slug = '$category_slug' AND is_active = 1");

    if ($get_category && $get_category->num_rows != 0) {
        $get_category = $get_category->fetch_assoc();
        $_SESSION["catalog_filter"] = array(
            "search" => "",
            "category_id" => (int)$get_category["id"],
            "min_price" => 0,
            "max_price" => 0,
            "only_stock" => 0,
            "sale_only" => 0,
            "hit_only" => 0,
            "new_only" => 0,
            "sort" => "new"
        );
    }

    go_to("catalog/index.php");
}

if (isset($_POST["add_cart"])) {
    $product_id = (int)$_POST["product_id"];
    add_to_cart($product_id);
    set_flash("ok", "Товар добавлен в корзину.");
    go_to("account/cart.php");
}

if (isset($_POST["add_favorite"])) {
    need_auth();
    $product_id = (int)$_POST["product_id"];
    $user_id = (int)$_SESSION["user"]["id"];

    if (!favorite_exists($product_id)) {
        $link->query("INSERT INTO favorites(user_id, product_id) VALUES ('$user_id', '$product_id')");
    }

    set_flash("ok", "Товар добавлен в избранное.");
    go_to("catalog/index.php");
}

if (isset($_POST["filter_catalog"])) {
    $_SESSION["catalog_filter"] = array(
        "search" => safe_value($_POST["search"]),
        "category_id" => (int)$_POST["category_id"],
        "min_price" => (int)$_POST["min_price"],
        "max_price" => (int)$_POST["max_price"],
        "only_stock" => isset($_POST["only_stock"]) ? 1 : 0,
        "sale_only" => isset($_POST["sale_only"]) ? 1 : 0,
        "hit_only" => isset($_POST["hit_only"]) ? 1 : 0,
        "new_only" => isset($_POST["new_only"]) ? 1 : 0,
        "sort" => safe_value($_POST["sort"])
    );

    go_to("catalog/index.php");
}

if (isset($_POST["reset_catalog"])) {
    unset($_SESSION["catalog_filter"]);
    go_to("catalog/index.php");
}

$filter = isset($_SESSION["catalog_filter"]) && is_array($_SESSION["catalog_filter"]) ? $_SESSION["catalog_filter"] : array();

$search = isset($filter["search"]) ? $filter["search"] : "";
$category_id = isset($filter["category_id"]) ? (int)$filter["category_id"] : 0;
$min_price = isset($filter["min_price"]) ? (int)$filter["min_price"] : 0;
$max_price = isset($filter["max_price"]) ? (int)$filter["max_price"] : 0;
$only_stock = isset($filter["only_stock"]) ? (int)$filter["only_stock"] : 0;
$sale_only = isset($filter["sale_only"]) ? (int)$filter["sale_only"] : 0;
$hit_only = isset($filter["hit_only"]) ? (int)$filter["hit_only"] : 0;
$new_only = isset($filter["new_only"]) ? (int)$filter["new_only"] : 0;
$sort = isset($filter["sort"]) && $filter["sort"] != "" ? $filter["sort"] : "new";

$order_by = "products.id DESC";

if ($sort == "price_asc") {
    $order_by = "products.price ASC";
}

if ($sort == "price_desc") {
    $order_by = "products.price DESC";
}

if ($sort == "name_asc") {
    $order_by = "products.name ASC";
}

if ($sort == "name_desc") {
    $order_by = "products.name DESC";
}

if ($sort == "popular") {
    $order_by = "products.is_hit DESC, products.id DESC";
}

$where = "WHERE products.is_active = 1";

if ($search != "") {
    $where .= " AND (products.name LIKE '%$search%' OR products.article LIKE '%$search%' OR products.short_description LIKE '%$search%')";
}

if ($category_id > 0) {
    $where .= " AND products.category_id = '$category_id'";
}

if ($min_price > 0) {
    $where .= " AND products.price >= '$min_price'";
}

if ($max_price > 0) {
    $where .= " AND products.price <= '$max_price'";
}

if ($only_stock == 1) {
    $where .= " AND products.stock > 0";
}

if ($sale_only == 1) {
    $where .= " AND products.old_price > products.price";
}

if ($hit_only == 1) {
    $where .= " AND products.is_hit = 1";
}

if ($new_only == 1) {
    $where .= " AND products.is_new = 1";
}

$products = $link->query("SELECT products.*, categories.name as category_name FROM products 
LEFT JOIN categories ON categories.id = products.category_id 
$where
ORDER BY $order_by");

$categories = $link->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY sort_order ASC, name ASC");
$current_category = false;

if ($category_id > 0) {
    $current_category = $link->query("SELECT * FROM categories WHERE id = '$category_id'");
    if ($current_category && $current_category->num_rows != 0) {
        $current_category = $current_category->fetch_assoc();
    } else {
        $current_category = false;
    }
}

include "../components/header.php";
?>

<div class="container">
    <div class="title-row">
        <div>
            <h1 style="margin:0;"><?= $current_category ? $current_category["name"] : "Каталог Xiaomi" ?></h1>
            <p class="muted" style="margin:10px 0 0;">Поиск, фильтры и сортировка по разделам каталога.</p>
        </div>
    </div>

    <div class="catalog-layout">
        <aside class="filter-box">
            <form action="" method="post">
                <div class="field">
                    <label>Поиск</label>
                    <input class="input" type="text" name="search" placeholder="Например, Redmi, робот-пылесос" value="<?= clear_value($search) ?>">
                </div>

                <div class="field" style="margin-top:16px;">
                    <label>Категория</label>
                    <select name="category_id">
                        <option value="0">Все категории</option>
                        <?php while ($category = $categories->fetch_assoc()) { ?>
                            <option value="<?= $category["id"] ?>" <?= $category_id == $category["id"] ? "selected" : "" ?>><?= $category["name"] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-grid" style="margin-top:16px;">
                    <div class="field">
                        <label>Цена от</label>
                        <input class="input" type="number" name="min_price" value="<?= $min_price > 0 ? $min_price : "" ?>">
                    </div>
                    <div class="field">
                        <label>Цена до</label>
                        <input class="input" type="number" name="max_price" value="<?= $max_price > 0 ? $max_price : "" ?>">
                    </div>
                </div>

                <div class="field" style="margin-top:16px;">
                    <label>Сортировка</label>
                    <select name="sort">
                        <option value="new" <?= $sort == "new" ? "selected" : "" ?>>Сначала новые</option>
                        <option value="popular" <?= $sort == "popular" ? "selected" : "" ?>>Сначала популярные</option>
                        <option value="price_asc" <?= $sort == "price_asc" ? "selected" : "" ?>>Сначала дешевле</option>
                        <option value="price_desc" <?= $sort == "price_desc" ? "selected" : "" ?>>Сначала дороже</option>
                        <option value="name_asc" <?= $sort == "name_asc" ? "selected" : "" ?>>По названию А-Я</option>
                        <option value="name_desc" <?= $sort == "name_desc" ? "selected" : "" ?>>По названию Я-А</option>
                    </select>
                </div>

                <div class="filter-checks">
                    <label><input type="checkbox" name="only_stock" value="1" <?= $only_stock == 1 ? "checked" : "" ?>> Только в наличии</label>
                    <label><input type="checkbox" name="sale_only" value="1" <?= $sale_only == 1 ? "checked" : "" ?>> Только со скидкой</label>
                    <label><input type="checkbox" name="hit_only" value="1" <?= $hit_only == 1 ? "checked" : "" ?>> Только хиты</label>
                    <label><input type="checkbox" name="new_only" value="1" <?= $new_only == 1 ? "checked" : "" ?>> Только новинки</label>
                </div>

                <div class="block-actions">
                    <button class="button button-main" type="submit" name="filter_catalog">Применить</button>
                    <button class="button button-light" type="submit" name="reset_catalog">Сбросить</button>
                </div>
            </form>
        </aside>

        <section>
            <div class="catalog-top">
                <div class="muted">Всего найдено: <strong><?= $products->num_rows ?></strong></div>
            </div>

            <?php if ($products->num_rows == 0) { ?>
                <div class="empty">По выбранным параметрам ничего не найдено.</div>
            <?php } else { ?>
                <div class="products-grid catalog-products-grid">
                    <?php while ($product = $products->fetch_assoc()) { ?>
                        <article class="product-card">
                            <span class="tag"><?= $product["stock"] > 0 ? "В наличии" : "Нет в наличии" ?></span>
                            <div class="product-image">
                                <a href="<?= site_url("catalog/product.php?id=" . $product["id"]) ?>">
                                    <img src="<?= asset_url($product["main_image"]) ?>" alt="<?= $product["name"] ?>">
                                </a>
                            </div>

                            <div class="category-name"><?= $product["category_name"] ?></div>
                            <h3><a href="<?= site_url("catalog/product.php?id=" . $product["id"]) ?>"><?= $product["name"] ?></a></h3>
                            <p><?= $product["short_description"] ?></p>

                            <div class="price-row">
                                <div class="price-main"><?= format_price($product["price"]) ?></div>
                                <?php if ($product["old_price"] > $product["price"]) { ?>
                                    <div class="price-old"><?= format_price($product["old_price"]) ?></div>
                                <?php } ?>
                            </div>

                            <div class="product-actions product-actions-bottom">
                                <form action="" method="post" class="button-half">
                                    <input type="hidden" name="product_id" value="<?= $product["id"] ?>">
                                    <button class="button button-main" type="submit" name="add_cart">В корзину</button>
                                </form>
                                <a href="<?= site_url("catalog/product.php?id=" . $product["id"]) ?>" class="button button-light button-half">Посмотреть</a>
                                <?php if (user_auth()) { ?>
                                    <form action="" method="post" class="button-full">
                                        <input type="hidden" name="product_id" value="<?= $product["id"] ?>">
                                        <button class="button button-outline" type="submit" name="add_favorite">В избранное</button>
                                    </form>
                                <?php } ?>
                            </div>
                        </article>
                    <?php } ?>
                </div>
            <?php } ?>
        </section>
    </div>
</div>

<?php include "../components/footer.php"; ?>
