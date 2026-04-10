<?php
session_start();

$link = new mysqli("localhost", "root", "", "mipoint_store");
$link->set_charset("utf8mb4");

if ($link->connect_error) {
    die("Ошибка подключения к базе данных");
}

if (!isset($_SESSION["cart"]) || !is_array($_SESSION["cart"])) {
    $_SESSION["cart"] = array();
}

if (isset($_SESSION["user"]) && !is_array($_SESSION["user"])) {
    unset($_SESSION["user"]);
}

function clear_value($value)
{
    return htmlspecialchars(trim($value), ENT_QUOTES, "UTF-8");
}

function safe_value($value)
{
    global $link;
    return mysqli_real_escape_string($link, trim($value));
}

function app_root()
{
    $script = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"]);
    $folders = array("/admin/", "/account/", "/catalog/");

    foreach ($folders as $folder) {
        if (strpos($script, $folder) !== false) {
            return strstr($script, $folder, true) . "/";
        }
    }

    $folder = str_replace("\\", "/", dirname($script));

    if ($folder == "/") {
        return "/";
    }

    return rtrim($folder, "/") . "/";
}

function site_url($page = "")
{
    return app_root() . ltrim($page, "/");
}

function go_to($page)
{
    header("Location: " . site_url($page));
    exit();
}

function user_auth()
{
    return isset($_SESSION["user"]) && is_array($_SESSION["user"]) && isset($_SESSION["user"]["id"]);
}

function user_admin()
{
    return isset($_SESSION["user"]) && isset($_SESSION["user"]["role"]) && $_SESSION["user"]["role"] == 2;
}

function need_auth()
{
    if (!user_auth()) {
        go_to("account/login.php");
    }
}

function need_admin()
{
    if (!user_auth()) {
        go_to("account/login.php");
    }

    if (!user_admin()) {
        go_to("account/profile.php");
    }
}

function site_setting($key, $default = "")
{
    global $link;

    $key = safe_value($key);
    $setting = $link->query("SELECT * FROM settings WHERE `key` = '$key'");

    if ($setting && $setting->num_rows != 0) {
        $setting = $setting->fetch_assoc();
        return $setting["value"];
    }

    return $default;
}

function format_price($price)
{
    return number_format((float)$price, 0, ".", " ") . " ₽";
}

function cart_count()
{
    $count = 0;

    foreach ($_SESSION["cart"] as $id => $qty) {
        $count += (int)$qty;
    }

    return $count;
}

function cart_sum()
{
    global $link;

    if (empty($_SESSION["cart"])) {
        return 0;
    }

    $sum = 0;

    foreach ($_SESSION["cart"] as $id => $qty) {
        $id = (int)$id;
        $qty = (int)$qty;

        $product = $link->query("SELECT * FROM products WHERE id = '$id' AND is_active = 1");

        if ($product && $product->num_rows != 0) {
            $product = $product->fetch_assoc();
            $sum += $product["price"] * $qty;
        }
    }

    return $sum;
}

function product_rating($product_id)
{
    global $link;

    $product_id = (int)$product_id;
    $rating = $link->query("SELECT AVG(rating) as avg_rating, COUNT(*) as review_count FROM reviews WHERE product_id = '$product_id' AND status = 'Опубликован'");
    $rating = $rating->fetch_assoc();

    return array(
        "avg" => $rating["avg_rating"] ? round($rating["avg_rating"], 1) : 0,
        "count" => (int)$rating["review_count"]
    );
}

function delivery_name($code)
{
    $list = array(
        "pickup" => "Самовывоз",
        "courier" => "Курьером",
        "cdek" => "СДЭК",
        "post" => "Почта России"
    );

    if (isset($list[$code])) {
        return $list[$code];
    }

    return $code;
}

function payment_name($code)
{
    $list = array(
        "card" => "Банковская карта",
        "cash" => "Наличными",
        "installment" => "Рассрочка",
        "sbp" => "СБП"
    );

    if (isset($list[$code])) {
        return $list[$code];
    }

    return $code;
}

function order_status_badge($status)
{
    $class = "badge badge-wait";

    if ($status == "Подтвержден") {
        $class = "badge badge-ok";
    }

    if ($status == "В доставке") {
        $class = "badge badge-info";
    }

    if ($status == "Завершен") {
        $class = "badge badge-ok";
    }

    if ($status == "Отменен") {
        $class = "badge badge-bad";
    }

    return "<span class='" . $class . "'>" . $status . "</span>";
}

function city_list()
{
    return array(
        "Москва",
        "Санкт-Петербург",
        "Казань",
        "Екатеринбург",
        "Новосибирск",
        "Омск",
        "Краснодар",
        "Самара",
        "Нижний Новгород",
        "Ростов-на-Дону"
    );
}

function valid_fullname($value)
{
    return preg_match("/^[А-Яа-яЁёA-Za-z\s-]{2,100}$/u", trim((string)$value));
}

function valid_address($value)
{
    $value = trim((string)$value);
    return mb_strlen($value) >= 8 && preg_match("/\d/u", $value);
}

function valid_comment($value)
{
    $value = trim((string)$value);

    if ($value == "") {
        return true;
    }

    return mb_strlen($value) >= 3 && preg_match("/^[А-Яа-яЁёA-Za-z0-9\s\.,!?:;()\-\/\#№]+$/u", $value);
}

function render_category_icon($icon, $name = "", $slug = "")
{
    $icon = trim((string)$icon);
    $name = trim((string)$name);
    $slug = trim((string)$slug);
    $name_safe = htmlspecialchars($name, ENT_QUOTES, "UTF-8");

    $map = array(
        "SP" => "images/category-icons/smartphones.svg",
        "PL" => "images/category-icons/tablets.svg",
        "NB" => "images/category-icons/laptops.svg",
        "WR" => "images/category-icons/wearables.svg",
        "AU" => "images/category-icons/audio.svg",
        "HD" => "images/category-icons/home.svg",
        "TV" => "images/category-icons/tv.svg",
        "BH" => "images/category-icons/beauty.svg",
        "GM" => "images/category-icons/gaming.svg",
        "AC" => "images/category-icons/accessories.svg",
        "smartphones" => "images/category-icons/smartphones.svg",
        "tablets" => "images/category-icons/tablets.svg",
        "laptops" => "images/category-icons/laptops.svg",
        "wearables" => "images/category-icons/wearables.svg",
        "audio" => "images/category-icons/audio.svg",
        "home" => "images/category-icons/home.svg",
        "tv" => "images/category-icons/tv.svg",
        "beauty" => "images/category-icons/beauty.svg",
        "gaming" => "images/category-icons/gaming.svg",
        "accessories" => "images/category-icons/accessories.svg"
    );

    if ($slug != "" && isset($map[$slug])) {
        $icon = $map[$slug];
    }

    if (isset($map[$icon])) {
        $icon = $map[$icon];
    }

    $icon_key = mb_strtolower($icon != "" ? $icon : $name, "UTF-8");
    $name_key = mb_strtolower($name, "UTF-8");
    $slug_key = mb_strtolower($slug, "UTF-8");

    if ($icon == "" || strpos($icon_key, "images/category-icons/") !== false || strpos($icon_key, "category-icons") !== false) {
        if (strpos($icon_key, "smartpho") !== false || strpos($name_key, "смартфон") !== false || strpos($slug_key, "smart") !== false) {
            $icon = "images/category-icons/smartphones.svg";
        } elseif (strpos($icon_key, "tablet") !== false || strpos($name_key, "планшет") !== false || strpos($slug_key, "tablet") !== false) {
            $icon = "images/category-icons/tablets.svg";
        } elseif (strpos($icon_key, "laptop") !== false || strpos($name_key, "ноутбук") !== false || strpos($slug_key, "laptop") !== false) {
            $icon = "images/category-icons/laptops.svg";
        } elseif (strpos($icon_key, "wearable") !== false || strpos($name_key, "носим") !== false || strpos($slug_key, "wear") !== false) {
            $icon = "images/category-icons/wearables.svg";
        } elseif (strpos($icon_key, "audio") !== false || strpos($name_key, "аудио") !== false || strpos($slug_key, "audio") !== false) {
            $icon = "images/category-icons/audio.svg";
        } elseif (strpos($icon_key, "home") !== false || strpos($name_key, "умный дом") !== false || strpos($slug_key, "home") !== false) {
            $icon = "images/category-icons/home.svg";
        } elseif (strpos($icon_key, "tv") !== false || strpos($name_key, "тв") !== false || strpos($name_key, "медиа") !== false || strpos($slug_key, "tv") !== false) {
            $icon = "images/category-icons/tv.svg";
        } elseif (strpos($icon_key, "beauty") !== false || strpos($name_key, "красота") !== false || strpos($name_key, "здоров") !== false || strpos($slug_key, "beauty") !== false) {
            $icon = "images/category-icons/beauty.svg";
        } elseif (strpos($icon_key, "gaming") !== false || strpos($name_key, "гейм") !== false || strpos($slug_key, "gaming") !== false) {
            $icon = "images/category-icons/gaming.svg";
        } elseif (strpos($icon_key, "accessor") !== false || strpos($name_key, "аксесс") !== false || strpos($slug_key, "access") !== false) {
            $icon = "images/category-icons/accessories.svg";
        }
    }

    if ($icon != "" && !preg_match('/\.(svg|png|jpg|jpeg|webp)$/i', $icon) && strpos($icon, 'images/category-icons/') === 0) {
        if (file_exists($_SERVER['DOCUMENT_ROOT'] . site_url($icon . '.svg'))) {
            $icon .= '.svg';
        }
    }

    if ($icon != "" && preg_match('/\.(svg|png|jpg|jpeg|webp)$/i', $icon)) {
        return '<img src="' . asset_url($icon) . '" alt="' . $name_safe . '">';
    }

    return '<span>' . htmlspecialchars(mb_substr($name != "" ? $name : "MI", 0, 2, "UTF-8"), ENT_QUOTES, "UTF-8") . '</span>';
}

function upload_image($field_name)
{
    if (!isset($_FILES[$field_name])) {
        return "";
    }

    if ($_FILES[$field_name]["error"] != 0) {
        return "";
    }

    $file_name = $_FILES[$field_name]["name"];
    $file_tmp = $_FILES[$field_name]["tmp_name"];
    $extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed = array("jpg", "jpeg", "png", "webp", "svg");

    if (!in_array($extension, $allowed)) {
        return "";
    }

    $new_name = "upload_" . time() . "_" . rand(1000, 9999) . "." . $extension;
    $web_path = "images/uploads/" . $new_name;
    $folder = rtrim($_SERVER["DOCUMENT_ROOT"], "/\\") . str_replace("/", DIRECTORY_SEPARATOR, app_root() . "images/uploads/");

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    move_uploaded_file($file_tmp, $folder . $new_name);

    return $web_path;
}

function user_name()
{
    if (!isset($_SESSION["user"]) || !is_array($_SESSION["user"])) {
        return "Профиль";
    }

    $fullname = isset($_SESSION["user"]["fullname"]) ? trim($_SESSION["user"]["fullname"]) : "";

    if ($fullname == "") {
        return "Профиль";
    }

    $parts = explode(" ", $fullname);

    if (!empty($parts[0])) {
        return $parts[0];
    }

    return "Профиль";
}

function user_data()
{
    global $link;

    if (!isset($_SESSION["user"]) || !is_array($_SESSION["user"]) || !isset($_SESSION["user"]["id"])) {
        return false;
    }

    $id = (int)$_SESSION["user"]["id"];
    $user = $link->query("SELECT * FROM users WHERE id = '$id'");

    if ($user && $user->num_rows != 0) {
        return $user->fetch_assoc();
    }

    return false;
}

function favorite_exists($product_id)
{
    global $link;

    if (!user_auth()) {
        return false;
    }

    $user_id = (int)$_SESSION["user"]["id"];
    $product_id = (int)$product_id;

    $favorite = $link->query("SELECT * FROM favorites WHERE user_id = '$user_id' AND product_id = '$product_id'");

    return $favorite && $favorite->num_rows != 0;
}

function update_user_session()
{
    $user = user_data();

    if ($user) {
        $_SESSION["user"] = array(
            "id" => $user["id"],
            "role" => $user["role_id"],
            "fullname" => $user["fullname"]
        );
    }
}

function set_flash($type, $message)
{
    $_SESSION["flash"] = array(
        "type" => $type,
        "message" => $message
    );
}

function pull_flash()
{
    if (!isset($_SESSION["flash"]) || !is_array($_SESSION["flash"])) {
        return false;
    }

    $flash = $_SESSION["flash"];
    unset($_SESSION["flash"]);

    return $flash;
}

function asset_url($path)
{
    $path = trim((string)$path);

    if ($path == "") {
        return site_url("images/products/product_01.svg");
    }

    if (preg_match('~^(https?:)?//~', $path) || strpos($path, 'data:') === 0) {
        return $path;
    }

    if (strpos($path, app_root()) === 0) {
        return $path;
    }

    if (substr($path, 0, 1) == "/") {
        return $path;
    }

    return site_url($path);
}

function page_url($path)
{
    $path = trim((string)$path);

    if ($path == "") {
        return site_url("index.php");
    }

    if (preg_match('~^(https?:)?//~', $path) || strpos($path, 'mailto:') === 0 || strpos($path, 'tel:') === 0) {
        return $path;
    }

    if (strpos($path, app_root()) === 0) {
        return $path;
    }

    if (substr($path, 0, 1) == "/") {
        return $path;
    }

    return site_url($path);
}

function add_to_cart($product_id)
{
    $product_id = (int)$product_id;

    if ($product_id <= 0) {
        return;
    }

    if (!isset($_SESSION["cart"][$product_id])) {
        $_SESSION["cart"][$product_id] = 1;
    } else {
        $_SESSION["cart"][$product_id] = $_SESSION["cart"][$product_id] + 1;
    }
}
?>