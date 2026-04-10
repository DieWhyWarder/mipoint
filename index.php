<?php
include "components/core.php";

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
    go_to("index.php");
}

$banners = $link->query("SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order ASC, id DESC LIMIT 3");
$hits = $link->query("SELECT products.*, categories.name as category_name FROM products 
LEFT JOIN categories ON categories.id = products.category_id 
WHERE products.is_active = 1 AND products.is_hit = 1 
ORDER BY products.id DESC LIMIT 8");
$categories = $link->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY sort_order ASC, id ASC LIMIT 10");

include "components/header.php";
?>

<div class="container">
    <section class="hero-slider" data-slider data-delay="4600">
        <?php
        $slide_number = 0;
        while ($banner = $banners->fetch_assoc()) {
            $slide_number++;
        ?>
            <div class="slide<?= $slide_number == 1 ? " active" : "" ?>">
                <div class="slide-copy">
                    <small><?= $banner["subtitle"] ?></small>
                    <h1><?= $banner["title"] ?></h1>
                    <p><?= $banner["description"] ?></p>

                    <div class="product-actions">
                        <a href="<?= page_url($banner["button_link"]) ?>" class="button button-main"><?= $banner["button_text"] ?></a>
                        <a href="<?= site_url("catalog/index.php") ?>" class="button button-light">Открыть каталог</a>
                    </div>

                    <div class="hero-badges">
                        <span>Официальные линейки Xiaomi</span>
                        <span>Гарантия и сервис</span>
                        <span>Быстрая доставка по России</span>
                    </div>
                </div>

                <div class="slide-image">
                    <img src="<?= asset_url($banner["image"]) ?>" alt="<?= $banner["title"] ?>">
                </div>
            </div>
        <?php } ?>

        <div class="slider-dots">
            <button class="active" type="button"></button>
            <button type="button"></button>
            <button type="button"></button>
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <div>
                <h2>Популярные категории</h2>
                <p>Основные направления каталога с быстрым переходом к товарам нужного раздела.</p>
            </div>
            <a href="<?= site_url("catalog/index.php") ?>" class="button button-outline">Весь каталог</a>
        </div>

        <div class="categories-grid">
            <?php while ($category = $categories->fetch_assoc()) { ?>
                <a href="<?= site_url("catalog/index.php?category=" . $category["slug"]) ?>" class="category-card">
                    <div class="category-mark"><?= render_category_icon($category["icon"], $category["name"], $category["slug"]) ?></div>
                    <h3><?= $category["name"] ?></h3>
                    <p><?= $category["description"] ?></p>
                    <span class="button button-light">Перейти</span>
                </a>
            <?php } ?>
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <div>
                <h2>Хиты витрины</h2>
                <p>Популярные устройства и аксессуары с быстрой покупкой и переходом в карточку товара.</p>
            </div>
            <a href="<?= site_url("catalog/promotions.php") ?>" class="button button-outline">Посмотреть акции</a>
        </div>

        <div class="products-grid four">
            <?php while ($product = $hits->fetch_assoc()) { ?>
                <article class="product-card">
                    <span class="tag"><?= $product["is_new"] == 1 ? "Новинка" : "Хит продаж" ?></span>
                    <div class="product-image">
                        <a href="<?= site_url("catalog/product.php?id=" . $product["id"]) ?>">
                            <img src="<?= asset_url($product["main_image"]) ?>" alt="<?= $product["name"] ?>">
                        </a>
                    </div>

                    <div class="category-name"><?= $product["category_name"] ?></div>
                    <h3><a href="<?= site_url("catalog/product.php?id=" . $product["id"]) ?>">
                        <?= $product["name"] ?>
                    </a></h3>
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
                    </div>
                </article>
            <?php } ?>
        </div>
    </section>

    <section class="section">
        <div class="hero-mini">
            <h1>Подбор техники без лишней сложности</h1>
            <p>В каталоге собраны смартфоны, планшеты, устройства для дома, аксессуары и техника экосистемы Xiaomi. В карточке товара доступны основные характеристики, несколько фотографий, подбор похожих моделей и быстрый переход к оформлению заказа.</p>
        </div>
    </section>
</div>

<?php include "components/footer.php"; ?>
