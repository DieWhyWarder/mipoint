<?php
include "../components/core.php";
need_admin();

$id = 0;
$category = array(
    "name" => "",
    "slug" => "",
    "description" => "",
    "icon" => "MI",
    "sort_order" => 0,
    "is_active" => 1
);

if (isset($_GET["id"])) {
    $id = (int)$_GET["id"];
    $item = $link->query("SELECT * FROM categories WHERE id = '$id'");
    if ($item->num_rows != 0) {
        $category = $item->fetch_assoc();
    }
}

if (isset($_POST["save_category"])) {
    $name = safe_value($_POST["name"]);
    $slug = safe_value($_POST["slug"]);
    $description = safe_value($_POST["description"]);
    $icon = safe_value($_POST["icon"]);
    $sort_order = (int)$_POST["sort_order"];
    $is_active = isset($_POST["is_active"]) ? 1 : 0;
    $icon_image = upload_image("icon_image");

    if ($icon_image != "") {
        $icon = $icon_image;
    }

    if ($name == "" || $slug == "") {
        $error = "Название и slug обязательны.";
    } else {
        if ($id == 0) {
            $link->query("INSERT INTO categories(name, slug, description, icon, sort_order, is_active) 
            VALUES ('$name', '$slug', '$description', '$icon', '$sort_order', '$is_active')");
        } else {
            $link->query("UPDATE categories SET 
            name = '$name',
            slug = '$slug',
            description = '$description',
            icon = '$icon',
            sort_order = '$sort_order',
            is_active = '$is_active'
            WHERE id = '$id'");
        }

        go_to("admin/categories.php");
    }
}

$admin_title = $id == 0 ? "Добавление категории" : "Редактирование категории";
$admin_description = "Заполни название, slug, описание и задай иконку. Можно использовать текстовую метку или загрузить файл.";
$admin_actions = array(
    array("href" => "categories.php", "label" => "К списку категорий", "class" => "button button-light")
);
$admin_main_class = "narrow";

include "../components/header.php";
include "../components/admin_menu.php";
?>

<?php if (isset($error)) { ?>
    <div class="notice notice-bad"><?= $error ?></div>
<?php } ?>

<div class="admin-form-layout">
    <div class="form-box">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="field">
                    <label>Название</label>
                    <input class="input" type="text" name="name" value="<?= clear_value($category["name"]) ?>">
                </div>
                <div class="field">
                    <label>Slug</label>
                    <input class="input" type="text" name="slug" value="<?= clear_value($category["slug"]) ?>">
                </div>
                <div class="field">
                    <label>Иконка или текст</label>
                    <input class="input" type="text" name="icon" value="<?= clear_value($category["icon"]) ?>" placeholder="Текстовая метка или путь к иконке">
                </div>
                <div class="field">
                    <label>Файл иконки</label>
                    <input class="input preview-input" type="file" name="icon_image" data-preview="#iconPreview">
                    <div class="image-preview" id="iconPreview">
                        <?php if ($category["icon"] != "" && preg_match('/\.(svg|png|jpg|jpeg|webp)$/i', $category["icon"])) { ?>
                            <img src="<?= asset_url($category["icon"]) ?>" alt="">
                        <?php } ?>
                    </div>
                </div>
                <div class="field">
                    <label>Порядок сортировки</label>
                    <input class="input" type="number" name="sort_order" value="<?= $category["sort_order"] ?>">
                </div>
            </div>

            <div class="field" style="margin-top:16px;">
                <label>Описание</label>
                <textarea name="description"><?= clear_value($category["description"]) ?></textarea>
            </div>

            <div class="block-actions">
                <label><input type="checkbox" name="is_active" value="1" <?= $category["is_active"] == 1 ? "checked" : "" ?>> Активна</label>
            </div>

            <div class="block-actions">
                <button class="button button-main" type="submit" name="save_category">Сохранить категорию</button>
            </div>
        </form>
    </div>

    <aside class="admin-side-help">
        <div class="admin-card">
            <h3>Памятка по категории</h3>
            <ul class="admin-checklist">
                <li>Slug лучше писать латиницей без пробелов.</li>
                <li>Иконка может быть текстовой меткой или изображением.</li>
                <li>Порядок сортировки влияет на расположение на главной и в каталоге.</li>
            </ul>
        </div>
    </aside>
</div>

<?php include "../components/admin_end.php"; ?>
<?php include "../components/footer.php"; ?>
