<?php
include "../components/core.php";
$products = $link->query("SELECT * FROM products WHERE is_active = 1 AND old_price > price ORDER BY (old_price - price) DESC LIMIT 12");
$promos = $link->query("SELECT * FROM promocodes WHERE is_active = 1 ORDER BY discount_percent DESC, id DESC");
include "../components/header.php";
?>

<div class="container">
    <section class="hero-mini">
        <h1>Акции и предложения</h1>
        <p>Текущие скидки на популярные товары и активные промокоды для более выгодного оформления заказа.</p>
    </section>

    <section class="section">
        <div class="products-grid">
            <?php while ($promo = $promos->fetch_assoc()) { ?>
                <div class="info-box">
                    <h2 style="margin-top:0;"><?= $promo["code"] ?></h2>
                    <p class="muted">Скидка <?= $promo["discount_percent"] ?>% при оформлении заказа.</p>
                </div>
            <?php } ?>
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <div>
                <h2>Товары со скидкой</h2>
                <p>Подборка позиций с актуальной старой и новой ценой.</p>
            </div>
        </div>

        <div class="products-grid">
            <?php while ($product = $products->fetch_assoc()) { ?>
                <article class="product-card">
                    <div class="product-image">
                        <a href="<?= site_url("catalog/product.php?id=" . $product["id"]) ?>">
                            <img src="<?= asset_url($product["main_image"]) ?>" alt="<?= $product["name"] ?>">
                        </a>
                    </div>
                    <h3><a href="<?= site_url("catalog/product.php?id=" . $product["id"]) ?>"><?= $product["name"] ?></a></h3>
                    <p><?= $product["short_description"] ?></p>
                    <div class="price-row">
                        <div class="price-main"><?= format_price($product["price"]) ?></div>
                        <div class="price-old"><?= format_price($product["old_price"]) ?></div>
                    </div>
                    <div class="product-actions">
                        <a href="<?= site_url("catalog/product.php?id=" . $product["id"]) ?>" class="button button-main">Открыть</a>
                    </div>
                </article>
            <?php } ?>
        </div>
    </section>
</div>

<?php include "../components/footer.php"; ?>