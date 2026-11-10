<?php

ini_set('display_errors', '1');
error_reporting(E_ERROR);

session_start();

if (!is_string($_SESSION['role']) || !in_array('ROLE_ADMIN', json_decode($_SESSION['role'], true))) {
    header("Location: /index.php");
}

require_once (__DIR__ . "/../src/service/utils.php");

/** @var PDO $connection */
require_once(__DIR__ . "/../src/service/database.php");

$statement = $connection->prepare('SELECT * FROM cards');

$statement->execute();

$cards = $statement->fetchAll(PDO::FETCH_ASSOC);


?>

<!doctype html>
<html lang="ru">

<?php $pageKey = "admin"; require_once(__DIR__ . '/../templates/head.php'); ?>

<body>
    <?php require_once(__DIR__ . '/../templates/header.php') ?>
    <main>
        <div class="admin-nav column">
            <p class="admin-nav__title">АДМИНИСТРИРОВАНИЕ</p>
            <a class="admin-nav__button button-green" href="/admin/cards.php">Карточки игр</a>
            <a class="admin-nav__button button-pale" href="/admin/schedule.php">Расписание</a>
            <a class="admin-nav__button button-pale" href="/admin/pages.php">Страницы</a>
            <a class="admin-nav__button button-pale" href="/admin/emails.php">Emails</a>
        </div>

        <div class="admin column">
            <div class="column">
                <p class="games__title">Карточки игр</p>
                <p class="games__description">Управляйте коллекцией и содержимым карточек на сайте</p>
            </div>
            <div class="row admin__info">
                <p class="admin__info-count"><?php echo stringCase(count($cards), 'игр', 'игры', 'игра') ?> в коллекции</p>
                <a href="/admin/cards-manage.php" class="admin__info-button button-green">+ Добавить игру</a>
            </div>
            <table class="admin-table">
                <thead>
                <tr style="background-color: #E9EFE8">
                    <th scope="col" class="admin-table__head">Название</th>
                    <th scope="col" class="admin-table__head">Категория</th>
                    <th scope="col" class="admin-table__head">Игроков</th>
                    <th scope="col" class="admin-table__head">Время</th>
                    <th scope="col" class="admin-table__head">Действие</th>
                </tr>
                </thead>

                <tbody>
                <?php foreach ($cards as $card) : ?>
                    <tr>
                        <td class="admin-table__body"><?= $card['name'] ?></td>
                        <td class="admin-table__body"><?= $card['category'] ?></td>
                        <td class="admin-table__body"><?= $card['player_info'] ?></td>
                        <td class="admin-table__body"><?= $card['time_info'] ?></td>
                        <td class="admin-table__body">
                            <a class="admin-nav__button button-pale" href="/admin/cards-manage.php?id=<?php echo $card['id'] ?>">Редактировать</a>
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

