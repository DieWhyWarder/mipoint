<?php
include "../components/core.php";
need_admin();

if (isset($_POST["save_role"])) {
    $id = (int)$_POST["id"];
    $role_id = (int)$_POST["role_id"];
    $link->query("UPDATE users SET role_id = '$role_id' WHERE id = '$id'");
    if ($id == $_SESSION["user"]["id"]) {
        update_user_session();
    }
    $success = "Роль пользователя обновлена.";
}

if (isset($_POST["delete_user"])) {
    $id = (int)$_POST["id"];

    if ($id != $_SESSION["user"]["id"]) {
        $link->query("DELETE FROM users WHERE id = '$id'");
        $success = "Пользователь удалён.";
    } else {
        $error = "Нельзя удалить текущего администратора.";
    }
}

$search = "";
$where = "WHERE 1";

if (isset($_POST["find_user"])) {
    $search = safe_value($_POST["search"]);
    if ($search != "") {
        $where .= " AND (fullname LIKE '%$search%' OR email LIKE '%$search%' OR login LIKE '%$search%')";
    }
}

$users_total = $link->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()["total"];
$admins_total = $link->query("SELECT COUNT(*) as total FROM users WHERE role_id = 2")->fetch_assoc()["total"];
$clients_total = $link->query("SELECT COUNT(*) as total FROM users WHERE role_id = 1")->fetch_assoc()["total"];
$users = $link->query("SELECT users.*, roles.role as role_name FROM users LEFT JOIN roles ON roles.id = users.role_id $where ORDER BY users.id DESC");

$admin_title = "Пользователи";
$admin_description = "Поиск по аккаунтам, смена роли, редактирование данных и контроль доступа к админ-панели.";
$admin_actions = array(
    array("href" => "user_form.php", "label" => "Добавить пользователя", "class" => "button button-main")
);

include "../components/header.php";
include "../components/admin_menu.php";
?>

<?php if (isset($success)) { ?>
    <div class="notice notice-ok"><?= $success ?></div>
<?php } ?>

<?php if (isset($error)) { ?>
    <div class="notice notice-bad"><?= $error ?></div>
<?php } ?>

<div class="summary-cards">
    <div class="summary-card"><span>Всего пользователей</span><strong><?= $users_total ?></strong></div>
    <div class="summary-card"><span>Администраторов</span><strong><?= $admins_total ?></strong></div>
    <div class="summary-card"><span>Покупателей</span><strong><?= $clients_total ?></strong></div>
</div>

<div class="table-box">
    <div class="admin-toolbar">
        <div class="admin-note">Роль меняется прямо в таблице. Для редактирования всех полей открой карточку нужного пользователя.</div>
        <form action="" method="post" class="block-actions" style="margin-top:0;">
            <input class="input" style="width:320px;max-width:100%;" type="text" name="search" placeholder="Поиск по имени, email или логину" value="<?= clear_value($search) ?>">
            <button class="button button-main" type="submit" name="find_user">Найти</button>
            <a href="users.php" class="button button-light">Сбросить</a>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <tr>
                <th>ID</th>
                <th>Пользователь</th>
                <th>Контакты</th>
                <th>Роль</th>
                <th>Действия</th>
            </tr>
            <?php while ($user = $users->fetch_assoc()) { ?>
                <tr>
                    <td>#<?= $user["id"] ?></td>
                    <td>
                        <strong><?= clear_value($user["fullname"]) ?></strong>
                        <div class="muted small"><?= clear_value($user["login"]) ?></div>
                    </td>
                    <td>
                        <div><?= clear_value($user["email"]) ?></div>
                        <div class="muted small"><?= clear_value($user["phone"]) ?></div>
                    </td>
                    <td>
                        <form action="" method="post">
                            <input type="hidden" name="id" value="<?= $user["id"] ?>">
                            <select name="role_id">
                                <option value="1" <?= $user["role_id"] == 1 ? "selected" : "" ?>>Пользователь</option>
                                <option value="2" <?= $user["role_id"] == 2 ? "selected" : "" ?>>Администратор</option>
                            </select>
                            <div class="block-actions" style="margin-top:10px;">
                                <button class="button button-outline" type="submit" name="save_role">Сохранить роль</button>
                            </div>
                        </form>
                    </td>
                    <td>
                        <div class="table-actions">
                            <a href="user_form.php?id=<?= $user["id"] ?>" class="button button-light">Редактировать</a>
                            <form action="" method="post">
                                <input type="hidden" name="id" value="<?= $user["id"] ?>">
                                <button class="button button-danger" type="submit" name="delete_user">Удалить</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include "../components/admin_end.php"; ?>
<?php include "../components/footer.php"; ?>
