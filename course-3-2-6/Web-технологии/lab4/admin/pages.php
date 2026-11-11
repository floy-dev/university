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

$statement = $connection->prepare('SELECT * FROM pages');

$statement->execute();

$pages = $statement->fetchAll(PDO::FETCH_ASSOC);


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
            <a class="admin-nav__button button-green" href="/admin/pages.php">Страницы</a>
            <a class="admin-nav__button button-pale" href="/admin/emails.php">Emails</a>
        </div>

        <div class="admin column">
            <div class="column">
                <p class="games__title">Страницы</p>
                <p class="games__description">Управляйте seo тегами страниц</p>
            </div>
            <div class="row admin__info">
                <p class="admin__info-count"><?php echo stringCase(count($pages), 'страниц', 'страницы', 'страница') ?> в коллекции</p>
            </div>
            <table class="admin-table">
                <thead>
                    <tr style="background-color: #E9EFE8">
                        <th scope="col" class="admin-table__head">Название</th>
                        <th scope="col" class="admin-table__head">Описание</th>
                        <th scope="col" class="admin-table__head">Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pages as $page) : ?>
                        <tr>
                            <td class="admin-table__body"><?= $page['title'] ?></td>
                            <td class="admin-table__body"><?= $page['description'] ?></td>
                            <td class="admin-table__body">
                                <a class="admin-nav__button button-pale" href="/admin/pages-manage.php?id=<?php echo rawurlencode($page['key']) ?>">Редактировать</a>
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

