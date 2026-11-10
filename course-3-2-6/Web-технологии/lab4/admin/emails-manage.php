<?php

ini_set('display_errors', '1');
error_reporting(E_ERROR);

session_start();

$roles = json_decode($_SESSION['role'] ?? '[]', true);
if (!is_array($roles) || !in_array('ROLE_ADMIN', $roles, true)) {
    header("Location: /index.php");
    exit;
}

require_once (__DIR__ . "/../src/service/utils.php");

$emailId = intval($_GET['id'] ?? 0);
$email = null;

/** @var PDO $connection */
require_once(__DIR__ . "/../src/service/database.php");

if ($emailId !== 0) {
    $statement = $connection->prepare('SELECT emails.id, u.name, u.email, emails.message as message FROM emails LEFT JOIN games.users u on u.id = emails.user_id WHERE emails.id = :id');

    $statement->execute([
        ":id" => $_GET["id"]
    ]);

    $email = $statement->fetch(PDO::FETCH_ASSOC);

    if (is_array($email) && (bool)$_GET['delete'] === true) {
        $statement = $connection->prepare('DELETE FROM emails WHERE id = :id');

        $statement->execute(['id' => $emailId]);

        header("Location: /admin/emails.php");
    }
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $to = 'svoy-hod@mail.ru';
    $subject = 'Свой ход - Новое сообщение';
    $mailMessage = sprintf('Пользователь: `%s`, email: `%s`, оставил следующее сообщение: %s', $email['name'], $email['email'], $email['message']);
    $headers = 'From: svoy-hod@mail.ru' . "\r\n" . 'X-Mailer: PHP/' . phpversion();

    mail($to, $subject, $mailMessage, $headers);

    header("Location: /admin/emails.php");
    exit;
}

?>

<!doctype html>
<html lang="ru">

<?php $pageKey = "admin"; require_once(__DIR__ . '/../templates/head.php'); ?>

<body>
    <?php require_once(__DIR__ . '/../templates/header.php') ?>
    <main>
        <div class="admin-nav column">
            <p class="admin-nav__title">АДМИНИСТРИРОВАНИЕ</p>
            <a class="admin-nav__button button-pale" href="/admin/cards.php">Карточки игр</a>
            <a class="admin-nav__button button-pale" href="/admin/schedule.php">Расписание</a>
            <a class="admin-nav__button button-pale" href="/admin/pages.php">Страницы</a>
            <a class="admin-nav__button button-green" href="/admin/emails.php">Emails</a>
        </div>

        <div class="admin column">
            <div class="column">
                <p class="games__title">Просмотр письма</p>
                <p class="games__description">Email / Управление</p>
            </div>

            <form class="basic-form card-manage column" method="post" enctype="multipart/form-data" action="/admin/emails-manage.php<?= $emailId !== 0 ? '?id=' . $emailId : '' ?>">
                <p class="card-manage__title">Основная информация</p>
                <div class="column">
                    <label class="basic-form__label" for="name">Представьтесь</label>
                    <input class="basic-form__input" name="name" id="name" placeholder="Ваше имя" disabled
                            <?php
                            if (!empty($email['name'])) {
                                echo 'value="' . $email['name'] . '"';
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
                    <input class="basic-form__input" name="email" id="email" placeholder="name@example.com" disabled
                            <?php
                            if (!empty($email['email'])) {
                                echo 'value="' . $email['email'] . '"';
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
                    <label class="basic-form__label" for="message">Текст сообщения</label>
                    <input class="basic-form__input" name="message" id="message" placeholder="Что вы хотели бы узнать?" disabled
                        <?php
                            if (!empty($email['message'])) {
                                echo 'value="' . $email['message'] . '"';
                            }
                        ?>
                    >
                    <?php
                    echo !empty($errors['message'])
                            ? '<p class="basic-form__error">' . $errors['message'] . '</p>'
                            : '';
                    ?>
                </div>

                <div class="row center" style="gap: 20px">
                    <button class="button-green" type="submit">Отправить еще раз</button>
                    <?php if (is_array($email)): ?>
                        <a class="link button-green" href="/admin/emails-manage.php?delete=true&id=<?php echo $emailId ?>">Удалить</a>
                    <?php endif ?>
                </div>
            </form>


        </div>
    </main>
<script type="module" src="/src/js/script.js"></script>
</body>
</html>

