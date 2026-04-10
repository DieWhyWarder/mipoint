<?php
include "../components/core.php";

if (user_auth()) {
    go_to("account/profile.php");
}

if ($_POST) {
    $login = safe_value($_POST["login"]);
    $password = $_POST["password"];
    $email = safe_value($_POST["email"]);
    $phone = safe_value($_POST["phone"]);
    $fullname = safe_value($_POST["fullname"]);

    $users = $link->query("SELECT * FROM users WHERE `login` = '$login'");

    if ($users->num_rows != 0) {
        $error = "Такой пользователь уже существует.";
    } elseif (mb_strlen($password) < 6) {
        $error = "Пароль должен содержать минимум 6 символов.";
    } elseif (!preg_match("/^[А-Яа-яЁё\\s-]+$/u", $_POST["fullname"])) {
        $error = "Введите имя и фамилию на русском языке.";
    } else {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $role_id = 1;

        $link->query("INSERT INTO users(fullname, email, login, password, phone, role_id) 
        VALUES ('$fullname', '$email', '$login', '$password', '$phone', '$role_id')");

        go_to("account/login.php");
    }
}

include "../components/header.php";
?>

<div class="container" style="max-width:780px;">
    <div class="hero-mini">
        <h1>Регистрация</h1>
        <p>Создайте аккаунт, чтобы сохранять избранное, видеть заказы и быстрее оформлять покупки.</p>
    </div>

    <div class="form-box" style="margin-top:22px;">
        <?php if (isset($error)) { ?>
            <div class="notice notice-bad"><?= $error ?></div>
        <?php } ?>

        <form action="" method="post">
            <div class="form-grid">
                <div class="field">
                    <label>Логин</label>
                    <input class="input" type="text" name="login" id="login" required value="<?= isset($_POST["login"]) ? clear_value($_POST["login"]) : "" ?>">
                </div>

                <div class="field">
                    <label>Пароль</label>
                    <input class="input" type="password" name="password" id="password" minlength="6" required>
                </div>

                <div class="field">
                    <label>Email</label>
                    <input class="input" type="email" name="email" id="email" required value="<?= isset($_POST["email"]) ? clear_value($_POST["email"]) : "" ?>">
                </div>

                <div class="field">
                    <label>Телефон</label>
                    <input class="input" type="text" name="phone" id="phone" data-phone required value="<?= isset($_POST["phone"]) ? clear_value($_POST["phone"]) : "" ?>">
                </div>
            </div>

            <div class="field" style="margin-top:16px;">
                <label>ФИО</label>
                <input class="input" type="text" name="fullname" id="fullname" pattern="[А-Яа-яЁё\s-]+" required value="<?= isset($_POST["fullname"]) ? clear_value($_POST["fullname"]) : "" ?>">
            </div>

            <div class="block-actions">
                <button class="button button-main" type="submit">Зарегистрироваться</button>
                <a href="<?= site_url("account/login.php") ?>" class="button button-light">Уже есть аккаунт</a>
            </div>
        </form>
    </div>
</div>

<?php include "../components/footer.php"; ?>