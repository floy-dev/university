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

/** @var PDO $connection */
require_once(__DIR__ . "/../src/service/database.php");

$statement = $connection->prepare('SELECT emails.id, u.name, u.email, emails.message FROM emails LEFT JOIN games.users u on u.id = emails.user_id');

$statement->execute();

$emails = $statement->fetchAll(PDO::FETCH_ASSOC);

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
                <p class="games__title">Emails</p>
                <p class="games__description">Управляйте сообщениями от пользователей</p>
            </div>
            <div class="row admin__info">
                <p class="admin__info-count"><?php echo stringCase(count($emails), 'писем', 'письма', 'письмо') ?> в коллекции</p>
            </div>
            <table class="admin-table">
                <thead>
                <tr style="background-color: #E9EFE8">
                    <th scope="col" class="admin-table__head">Имя</th>
                    <th scope="col" class="admin-table__head">Email</th>
                    <th scope="col" class="admin-table__head">Сообщение</th>
                    <th scope="col" class="admin-table__head">Действие</th>
                </tr>
                </thead>

                <tbody>
                <?php foreach ($emails as $email) : ?>
                    <tr>
                        <td class="admin-table__body"><?= $email['name'] ?></td>
                        <td class="admin-table__body"><?= $email['email'] ?></td>
                        <td class="admin-table__body"><?= $email['message'] ?></td>
                        <td class="admin-table__body">
                            <a class="admin-nav__button button-pale" href="/admin/emails-manage.php?id=<?php echo $email['id'] ?>">Редактировать</a>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </main>
<script type="module" src="/src/js/script.js"></script>

</body>
</html>

