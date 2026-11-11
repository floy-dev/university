<?php
session_start();

ini_set('display_errors', '1');
error_reporting(E_ERROR);

if (!empty($_SESSION['email'])) {
    header("Location: /admin/cards.php");
}

/** @var PDO $connection */
require_once(__DIR__ . "/src/service/database.php");

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = htmlspecialchars(trim($_POST['email']), ENT_QUOTES, 'UTF-8');
    $password = htmlspecialchars(trim($_POST['password']), ENT_QUOTES, 'UTF-8');

    $isValid = true;

    if (preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $email) === 0) {
        $errors['email'] = 'Неверный Email';
        $isValid = false;
    }

    if (mb_strlen($password) < 1) {
        $errors['password'] = 'Пароль обязателен';
        $isValid = false;
    }

    if ($isValid) {
        $statement = $connection->prepare('SELECT * FROM users WHERE email = :email');

        $statement->execute([
            'email' => $email,
        ]);

        $user = $statement->fetch(PDO::FETCH_ASSOC);


        if ($user !== null && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            header("Location: /admin/cards.php");
        }
        else {
            $errors['message'] = 'Пользователь не найден или данные для авторизации неверны';
        }
    }
}

?>

<!doctype html>
<html lang="ru">

<?php $pageKey = "login"; require_once(__DIR__ . '/templates/head.php'); ?>

<body>
<?php require_once 'templates/header.php' ?>
    <main>
        <div class="login column">
            <div class="column">
                <div class="login__title">Авторизация</div>
                <div class="login__description">Введите почту и пароль</div>
            </div>
            <form class="basic-form column" method="post" action="/login.php">
                <div class="column">
                    <label class="basic-form__label" for="email">Ваш E-mail</label>
                    <input class="basic-form__input" name="email" id="email" placeholder="name@example.com"
                        <?php
                        if (!empty($email)) {
                            echo 'value="' . $email . '"';
                        }
                        ?>
                    >
                    <?php
                    echo !empty($errors['email'])
                        ? '<p class="basic-form__error">' . $errors['email'] . '</p>'
                        : '';
                    ?>
                </div>

                <div class="column">
                    <label class="basic-form__label" for="password">Пароль</label>
                    <input class="basic-form__input" name="password" id="password" placeholder="Ваш пароль" type="password"
                        <?php
                        if (!empty($password)) {
                            echo 'value="' . $password . '"';
                        }
                        ?>
                    >
                    <?php
                    echo !empty($errors['password'])
                        ? '<p class="basic-form__error">' . $errors['password'] . '</p>'
                        : '';
                    ?>
                </div>

                <?php
                echo !empty($errors['message'])
                        ? '<p class="basic-form__error">' . $errors['message'] . '</p>'
                        : '';
                ?>

                <div style="font-size: 14px;" class="login__description">Нет аккаунта? <a class="color-muted link" href="register.php">Зарегистрироваться</a></div>

                <button class="button-green" type="submit">Войти</button>

            </form>
        </div>
    </main>
<?php require_once 'templates/footer.php' ?>

    <script type="module" src="/src/js/script.js"></script>
    </body>
</html>

