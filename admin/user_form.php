<?php
include "../components/core.php";
need_admin();

$id = 0;
$user_item = array(
    "fullname" => "",
    "email" => "",
    "login" => "",
    "phone" => "",
    "role_id" => 1
);

if (isset($_GET["id"])) {
    $id = (int)$_GET["id"];
    $result = $link->query("SELECT * FROM users WHERE id = '$id'");
    if ($result->num_rows != 0) {
        $user_item = $result->fetch_assoc();
    }
}

if (isset($_POST["save_user"])) {
    $fullname = safe_value($_POST["fullname"]);
    $email = safe_value($_POST["email"]);
    $login = safe_value($_POST["login"]);
    $phone = safe_value($_POST["phone"]);
    $role_id = (int)$_POST["role_id"];
    $password = $_POST["password"];

    $check = $link->query("SELECT * FROM users WHERE (email = '$email' OR login = '$login') AND id != '$id'");

    if ($check->num_rows != 0) {
        $error = "Пользователь с таким логином или email уже существует.";
    } else {
        if ($id == 0) {
            if (mb_strlen($password) < 6) {
                $error = "Для нового пользователя укажите пароль минимум из 6 символов.";
            } else {
                $password = password_hash($password, PASSWORD_DEFAULT);
                $link->query("INSERT INTO users(fullname, email, login, password, phone, role_id) 
                VALUES ('$fullname', '$email', '$login', '$password', '$phone', '$role_id')");
                go_to("admin/users.php");
            }
        } else {
            $link->query("UPDATE users SET fullname = '$fullname', email = '$email', login = '$login', phone = '$phone', role_id = '$role_id' WHERE id = '$id'");

            if ($password != "") {
                $password = password_hash($password, PASSWORD_DEFAULT);
                $link->query("UPDATE users SET password = '$password' WHERE id = '$id'");
            }

            if ($id == $_SESSION["user"]["id"]) {
                update_user_session();
            }

            go_to("admin/users.php");
        }
    }
}

$admin_title = $id == 0 ? "Добавление пользователя" : "Редактирование пользователя";
$admin_description = "Управление учётной записью, контактами, логином, ролью и при необходимости сменой пароля.";
$admin_actions = array(
    array("href" => "users.php", "label" => "К списку пользователей", "class" => "button button-light")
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
        <form action="" method="post">
            <div class="form-grid">
                <div class="field">
                    <label>ФИО</label>
                    <input class="input" type="text" name="fullname" required value="<?= clear_value($user_item["fullname"]) ?>">
                </div>
                <div class="field">
                    <label>Email</label>
                    <input class="input" type="email" name="email" required value="<?= clear_value($user_item["email"]) ?>">
                </div>
                <div class="field">
                    <label>Логин</label>
                    <input class="input" type="text" name="login" required value="<?= clear_value($user_item["login"]) ?>">
                </div>
                <div class="field">
                    <label>Телефон</label>
                    <input class="input" type="text" name="phone" data-phone required value="<?= clear_value($user_item["phone"]) ?>">
                </div>
                <div class="field">
                    <label>Роль</label>
                    <select name="role_id">
                        <option value="1" <?= $user_item["role_id"] == 1 ? "selected" : "" ?>>Пользователь</option>
                        <option value="2" <?= $user_item["role_id"] == 2 ? "selected" : "" ?>>Администратор</option>
                    </select>
                </div>
                <div class="field">
                    <label>Пароль <?= $id == 0 ? "" : "(необязательно)" ?></label>
                    <input class="input" type="password" name="password" <?= $id == 0 ? "required" : "" ?>>
                </div>
            </div>

            <div class="block-actions">
                <button class="button button-main" type="submit" name="save_user">Сохранить пользователя</button>
            </div>
        </form>
    </div>

    <aside class="admin-side-help">
        <div class="admin-card">
            <h3>Памятка</h3>
            <ul class="admin-checklist">
                <li>Логин и email должны быть уникальными.</li>
                <li>Пароль обязателен только при создании нового пользователя.</li>
                <li>Если ты меняешь роль или имя себе, сессия обновится автоматически.</li>
            </ul>
        </div>
    </aside>
</div>

<?php include "../components/admin_end.php"; ?>
<?php include "../components/footer.php"; ?>
