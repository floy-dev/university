<?php
ini_set('display_errors', '1');
error_reporting(E_ERROR);

if (!empty($_SESSION['email'])) {
    header("Location: /admin/cards.php");
}

/** @var PDO $connection */
require_once(__DIR__ . "/src/service/database.php");

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = htmlspecialchars(trim($_POST['name']), ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars(trim($_POST['email']), ENT_QUOTES, 'UTF-8');
    $password = htmlspecialchars(trim($_POST['password']), ENT_QUOTES, 'UTF-8');

    $isValid = true;

    if (mb_strlen($name) < 2 || mb_strlen($name) > 10) {
        $errors['name'] = 'Неверное имя пользователя';
        $isValid = false;
    }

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

        if ($user === false) {
            $statement = $connection->prepare('INSERT INTO users (name, email, password) VALUES (:name, :email, :password)');

            $statement->execute([
                'name' => $name,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ]);

            header("Location: /login.php");
        }
        else {
            $errors['message'] = 'Пользователь с таким Email уже существует';
        }
    }
}
?>

<!doctype html>
<html lang="ru">

<?php $pageKey = "register"; require_once(__DIR__ . '/templates/head.php'); ?>

<body>
<?php require_once 'templates/header.php' ?>
    <main>
        <div class="login column">
            <div class="column">
                <div class="login__title">Регистрация</div>
                <div class="login__description">Введите данные</div>
            </div>
            <form class="basic-form column" method="post" action="/register.php">
                <div class="column">
                    <label class="basic-form__label" for="name">Представьтесь</label>
                    <input class="basic-form__input" name="name" id="name" placeholder="Ваше имя"
                            <?php
                            if (!empty($name)) {
                                echo 'value="' . $name . '"';
                            }
                            ?>
                    >
                    <?php
                    echo !empty($errors['name'])
                            ? '<p class="basic-form__error">' . $errors['name'] . '</p>'
                            : '';
                    ?>
                </div>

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

                <button class="button-green" type="submit">Зарегистрироваться</button>
            </form>
        </div>
    </main>
    <?php require_once 'templates/footer.php' ?>

    <script type="module" src="/src/js/script.js"></script>
    </body>
</html>

