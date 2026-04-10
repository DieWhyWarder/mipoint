<?php
include "../components/core.php";
need_auth();

$user_id = (int)$_SESSION["user"]["id"];

if (isset($_POST["remove_favorite"])) {
    $product_id = (int)$_POST["product_id"];
    $link->query("DELETE FROM favorites WHERE user_id = '$user_id' AND product_id = '$product_id'");
    set_flash("ok", "Товар убран из избранного.");
    go_to("account/favorites.php");
}

if (isset($_POST["add_cart"])) {
    $product_id = (int)$_POST["product_id"];
    add_to_cart($product_id);
    $link->query("DELETE FROM favorites WHERE user_id = '$user_id' AND product_id = '$product_id'");
    set_flash("ok", "Товар добавлен в корзину и убран из избранного.");
    go_to("account/favorites.php");
}

$favorites = $link->query("SELECT products.*, favorites.id as favorite_id FROM favorites 
LEFT JOIN products ON products.id = favorites.product_id
WHERE favorites.user_id = '$user_id'
ORDER BY favorites.id DESC");

include "../components/header.php";
?>

<div class="container">
    <div class="title-row">
        <div>
            <h1 style="margin:0;font-size:48px;">Избранное</h1>
            <p class="muted" style="margin:10px 0 0;">Сохраняйте понравившиеся товары и возвращайтесь к ним позже.</p>
        </div>
    </div>

        <?php if ($favorites->num_rows == 0) { ?>
        <div class="empty">Список избранного пока пуст.</div>
    <?php } else { ?>
        <div class="products-grid">
            <?php while ($product = $favorites->fetch_assoc()) { ?>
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
                        <?php if ($product["old_price"] > $product["price"]) { ?>
                            <div class="price-old"><?= format_price($product["old_price"]) ?></div>
                        <?php } ?>
                    </div>
                    <div class="product-actions">
                        <form action="" method="post">
                            <input type="hidden" name="product_id" value="<?= $product["id"] ?>">
                            <button class="button button-main" type="submit" name="add_cart">В корзину</button>
                        </form>
                        <form action="" method="post">
                            <input type="hidden" name="product_id" value="<?= $product["id"] ?>">
                            <button class="button button-outline" type="submit" name="remove_favorite">Убрать</button>
                        </form>
                    </div>
                </article>
            <?php } ?>
        </div>
    <?php } ?>
</div>

<?php include "../components/footer.php"; ?>