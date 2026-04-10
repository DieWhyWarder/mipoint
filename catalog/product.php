<?php
include "../components/core.php";

if (!isset($_GET["id"])) {
    go_to("catalog/index.php");
}

$id = (int)$_GET["id"];

if (isset($_POST["add_cart"])) {
    $product_id = (int)$_POST["product_id"];
    add_to_cart($product_id);
    set_flash("ok", "Товар добавлен в корзину.");
    go_to("account/cart.php");
}

if (isset($_POST["toggle_favorite"])) {
    need_auth();
    $product_id = (int)$_POST["product_id"];
    $user_id = (int)$_SESSION["user"]["id"];

    if (favorite_exists($product_id)) {
        $link->query("DELETE FROM favorites WHERE user_id = '$user_id' AND product_id = '$product_id'");
        set_flash("ok", "Товар убран из избранного.");
    } else {
        $link->query("INSERT INTO favorites(user_id, product_id) VALUES ('$user_id', '$product_id')");
        set_flash("ok", "Товар добавлен в избранное.");
    }

    go_to("catalog/product.php?id=" . $id);
}

$product = $link->query("SELECT products.*, categories.name as category_name FROM products 
LEFT JOIN categories ON categories.id = products.category_id
WHERE products.id = '$id' AND products.is_active = 1");

if ($product->num_rows == 0) {
    go_to("catalog/index.php");
}

$product = $product->fetch_assoc();
$images = $link->query("SELECT * FROM product_images WHERE product_id = '$id' ORDER BY id ASC");
$related = $link->query("SELECT * FROM products WHERE category_id = '" . $product["category_id"] . "' AND id != '$id' AND is_active = 1 ORDER BY is_hit DESC, id DESC LIMIT 3");

include "../components/header.php";
?>

<div class="container">
    <div class="product-page">
        <div>
            <div class="gallery-main">
                <img src="<?= asset_url($product["main_image"]) ?>" alt="<?= $product["name"] ?>">
            </div>

            <?php if ($images->num_rows != 0) { ?>
                <div class="gallery-thumbs">
                    <?php while ($image = $images->fetch_assoc()) { ?>
                        <a href="<?= asset_url($image["image"]) ?>" target="_blank">
                            <img src="<?= asset_url($image["image"]) ?>" alt="<?= $product["name"] ?>">
                        </a>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>

        <div class="product-info">
            <div class="category-name"><?= $product["category_name"] ?></div>
            <h1><?= $product["name"] ?></h1>
            <div class="product-back-link"><a href="<?= site_url("catalog/index.php") ?>" class="button button-outline">Назад в каталог</a></div>

            <div class="price-row">
                <div class="price-main"><?= format_price($product["price"]) ?></div>
                <?php if ($product["old_price"] > $product["price"]) { ?>
                    <div class="price-old"><?= format_price($product["old_price"]) ?></div>
                <?php } ?>
            </div>

            <p class="muted product-description-large"><?= $product["description"] ?></p>

            <div class="product-meta">
                <div class="meta-pill">Артикул: <?= $product["article"] ?></div>
                <div class="meta-pill"><?= $product["stock"] > 0 ? "В наличии" : "Нет в наличии" ?></div>
                <div class="meta-pill">Гарантия: <?= $product["warranty"] ?></div>
            </div>

            <div class="product-actions">
                <form action="" method="post">
                    <input type="hidden" name="product_id" value="<?= $product["id"] ?>">
                    <button class="button button-main" type="submit" name="add_cart">В корзину</button>
                </form>

                <?php if (user_auth()) { ?>
                    <form action="" method="post">
                        <input type="hidden" name="product_id" value="<?= $product["id"] ?>">
                        <button class="button button-light" type="submit" name="toggle_favorite"><?= favorite_exists($product["id"]) ? "Убрать из избранного" : "В избранное" ?></button>
                    </form>
                <?php } else { ?>
                    <a href="<?= site_url("account/login.php") ?>" class="button button-light">Войти для избранного</a>
                <?php } ?>
            </div>

            <div class="info-list">
                <div><span>Доставка</span><strong>Москва и регионы России</strong></div>
                <div><span>Оплата</span><strong>Карта, СБП, наличные, рассрочка</strong></div>
                <div><span>Получение</span><strong>Самовывоз, курьер, СДЭК</strong></div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="section-head">
            <div>
                <h2>Похожие товары</h2>
                <p>Ещё несколько моделей из этой же категории.</p>
            </div>
        </div>

        <div class="products-grid">
            <?php while ($item = $related->fetch_assoc()) { ?>
                <article class="product-card">
                    <div class="product-image">
                        <a href="<?= site_url("catalog/product.php?id=" . $item["id"]) ?>">
                            <img src="<?= asset_url($item["main_image"]) ?>" alt="<?= $item["name"] ?>">
                        </a>
                    </div>
                    <h3><a href="<?= site_url("catalog/product.php?id=" . $item["id"]) ?>"><?= $item["name"] ?></a></h3>
                    <p><?= $item["short_description"] ?></p>
                    <div class="price-row">
                        <div class="price-main"><?= format_price($item["price"]) ?></div>
                        <?php if ($item["old_price"] > $item["price"]) { ?>
                            <div class="price-old"><?= format_price($item["old_price"]) ?></div>
                        <?php } ?>
                    </div>
                    <div class="product-actions product-actions-bottom">
                        <a href="<?= site_url("catalog/product.php?id=" . $item["id"]) ?>" class="button button-light button-half">Посмотреть</a>
                        <form action="" method="post" class="button-half">
                            <input type="hidden" name="product_id" value="<?= $item["id"] ?>">
                            <button class="button button-main" type="submit" name="add_cart">В корзину</button>
                        </form>
                    </div>
                </article>
            <?php } ?>
        </div>
    </section>
</div>

<?php include "../components/footer.php"; ?>
