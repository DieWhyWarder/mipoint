<?php
include "../components/core.php";

if (user_auth()) {
    go_to("account/profile.php");
}

if ($_POST) {
    $login = safe_value($_POST["login"]);
    $password = $_POST["password"];

    $users = $link->query("SELECT * FROM users WHERE `login` = '$login'");

    if ($users->num_rows != 0) {
        $user = $users->fetch_assoc();

        if (password_verify($password, $user["password"])) {
            $_SESSION["user"] = array(
                "id" => $user["id"],
                "role" => $user["role_id"],
                "fullname" => $user["fullname"]
            );

            go_to("account/profile.php");
        } else {
            $error = "Неверный логин или пароль.";
        }
    } else {
        $error = "Неверный логин или пароль.";
    }
}

include "../components/header.php";
?>

<div class="container" style="max-width:720px;">
    <div class="hero-mini">
        <h1>Вход в аккаунт</h1>
        <p>Войдите в личный кабинет, чтобы смотреть историю заказов, сохранять избранное и оформлять покупки быстрее.</p>
    </div>

    <div class="form-box" style="margin-top:22px;">
        <?php if (isset($error)) { ?>
            <div class="notice notice-bad"><?= $error ?></div>
        <?php } ?>

        <form action="" method="post">
            <div class="field">
                <label>Логин</label>
                <input class="input" type="text" name="login" required value="<?= isset($_POST["login"]) ? clear_value($_POST["login"]) : "" ?>">
            </div>

            <div class="field" style="margin-top:16px;">
                <label>Пароль</label>
                <input class="input" type="password" name="password" required>
            </div>

            <div class="block-actions">
                <button class="button button-main" type="submit">Войти</button>
                <a href="<?= site_url("account/reg.php") ?>" class="button button-light">Регистрация</a>
            </div>
        </form>
    </div>
</div>

<?php include "../components/footer.php"; ?>