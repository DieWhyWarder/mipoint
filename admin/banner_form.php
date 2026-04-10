<?php
include "../components/core.php";
need_admin();

$id = 0;
$banner = array(
    "title" => "",
    "subtitle" => "",
    "description" => "",
    "button_text" => "Открыть",
    "button_link" => "catalog/index.php",
    "image" => "",
    "sort_order" => 0,
    "is_active" => 1
);

if (isset($_GET["id"])) {
    $id = (int)$_GET["id"];
    $item = $link->query("SELECT * FROM banners WHERE id = '$id'");
    if ($item->num_rows != 0) {
        $banner = $item->fetch_assoc();
    }
}

if (isset($_POST["save_banner"])) {
    $title = safe_value($_POST["title"]);
    $subtitle = safe_value($_POST["subtitle"]);
    $description = safe_value($_POST["description"]);
    $button_text = safe_value($_POST["button_text"]);
    $button_link = safe_value($_POST["button_link"]);
    $sort_order = (int)$_POST["sort_order"];
    $is_active = isset($_POST["is_active"]) ? 1 : 0;
    $image = upload_image("image");

    if ($image == "") {
        $image = safe_value($_POST["current_image"]);
    }

    if ($id == 0) {
        $link->query("INSERT INTO banners(title, subtitle, description, button_text, button_link, image, sort_order, is_active) 
        VALUES ('$title', '$subtitle', '$description', '$button_text', '$button_link', '$image', '$sort_order', '$is_active')");
    } else {
        $link->query("UPDATE banners SET 
        title = '$title',
        subtitle = '$subtitle',
        description = '$description',
        button_text = '$button_text',
        button_link = '$button_link',
        image = '$image',
        sort_order = '$sort_order',
        is_active = '$is_active'
        WHERE id = '$id'");
    }

    go_to("admin/banners.php");
}

$admin_title = $id == 0 ? "Добавление баннера" : "Редактирование баннера";
$admin_description = "Настрой заголовок, текст, ссылку и изображение баннера. Порядок отвечает за место в слайдере.";
$admin_actions = array(
    array("href" => "banners.php", "label" => "К списку баннеров", "class" => "button button-light")
);
$admin_main_class = "narrow";

include "../components/header.php";
include "../components/admin_menu.php";
?>

<div class="admin-form-layout">
    <div class="form-box">
        <form action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="current_image" value="<?= $banner["image"] ?>">

            <div class="form-grid">
                <div class="field">
                    <label>Заголовок</label>
                    <input class="input" type="text" name="title" required value="<?= clear_value($banner["title"]) ?>">
                </div>
                <div class="field">
                    <label>Подпись</label>
                    <input class="input" type="text" name="subtitle" required value="<?= clear_value($banner["subtitle"]) ?>">
                </div>
                <div class="field">
                    <label>Текст кнопки</label>
                    <input class="input" type="text" name="button_text" required value="<?= clear_value($banner["button_text"]) ?>">
                </div>
                <div class="field">
                    <label>Ссылка кнопки</label>
                    <input class="input" type="text" name="button_link" required value="<?= clear_value($banner["button_link"]) ?>">
                </div>
                <div class="field">
                    <label>Порядок</label>
                    <input class="input" type="number" name="sort_order" value="<?= $banner["sort_order"] ?>">
                </div>
                <div class="field">
                    <label>Изображение</label>
                    <input class="input preview-input" type="file" name="image" data-preview="#bannerPreview">
                    <div class="image-preview" id="bannerPreview">
                        <?php if ($banner["image"] != "") { ?>
                            <img src="<?= asset_url($banner["image"]) ?>" alt="">
                        <?php } ?>
                    </div>
                </div>
            </div>

            <div class="field" style="margin-top:16px;">
                <label>Описание</label>
                <textarea name="description"><?= clear_value($banner["description"]) ?></textarea>
            </div>

            <div class="block-actions">
                <label><input type="checkbox" name="is_active" value="1" <?= $banner["is_active"] == 1 ? "checked" : "" ?>> Активен</label>
            </div>

            <div class="block-actions">
                <button class="button button-main" type="submit" name="save_banner">Сохранить баннер</button>
            </div>
        </form>
    </div>

    <aside class="admin-side-help">
        <div class="admin-card">
            <h3>Памятка по баннеру</h3>
            <ul class="admin-checklist">
                <li>Изображение лучше загружать с горизонтальной композицией.</li>
                <li>Не перегружай описание: короткий текст выглядит чище.</li>
                <li>Если баннер скрыт, он не участвует в автослайдере.</li>
            </ul>
        </div>
    </aside>
</div>

<?php include "../components/admin_end.php"; ?>
<?php include "../components/footer.php"; ?>
