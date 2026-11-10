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

$pageId = $_GET['id'];
$page = null;

/** @var PDO $connection */
require_once(__DIR__ . "/../src/service/database.php");

if ($pageId !== 0) {
    $statement = $connection->prepare('SELECT * FROM pages WHERE `key` = :key');

    $statement->execute([
        ":key" => $_GET["id"]
    ]);

    $page = $statement->fetch(PDO::FETCH_ASSOC);
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $isValid = true;

    $title = htmlspecialchars(trim($_POST['title']), ENT_QUOTES, 'UTF-8');
    $description = htmlspecialchars(trim($_POST['description']), ENT_QUOTES, 'UTF-8');

    if (mb_strlen($title) < 2 || mb_strlen($title) > 150) {
        $errors['title'] = 'Seo Title слишком длинный';
        $isValid = false;
    }

    if (mb_strlen($description) < 2 || mb_strlen($description) > 1000) {
        $errors['category'] = 'Seo Description слишком длинный';
        $isValid = false;
    }

    if ($isValid) {
        $parameters = [
            'title' => $title,
            'description' => $description,
        ];
        $statement = $connection->prepare('UPDATE pages SET
                title = :title,
                description = :description
            WHERE `key` = :id'
        );
        $parameters['id'] = $pageId;

        $statement->execute($parameters);

        header("Location: /admin/pages.php");

        exit;
    }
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
            <a class="admin-nav__button button-green" href="/admin/pages.php">Страницы</a>
            <a class="admin-nav__button button-pale" href="/admin/emails.php">Emails</a>
        </div>

        <div class="admin column">
            <div class="column">
                <p class="games__title">Редактировать страницу</p>
                <p class="games__description">Страницы / Управление</p>
            </div>

            <form class="basic-form card-manage column" method="post" enctype="multipart/form-data" action="/admin/pages-manage.php<?= $pageId !== 0 ? '?id=' . $pageId : '' ?>">
                <p class="card  -manage__title">Основная информация</p>
                <div class="column">
                    <label class="basic-form__label" for="title">Seo Title</label>
                    <input class="basic-form__input" name="title" id="title" placeholder="Seo Title"
                        <?php
                            if (!empty($page['title'])) {
                                echo 'value="' . $page['title'] . '"';
                            }
                        ?>
                    >
                    <?php
                    echo !empty($errors['title'])
                        ? '<p class="basic-form__error">' . $errors['title'] . '</p>'
                        : '';
                    ?>
                </div>

                <div class="column">
                    <label class="basic-form__label" for="description">Описание</label>
                    <textarea class="basic-form__input" name="description" id="description" placeholder="Краткая информация"><?php if (!empty($page['description'])) echo trim($page['description']) ?></textarea>
                    <?php
                        echo !empty($errors['description'])
                            ? '<p class="basic-form__error">' . $errors['description'] . '</p>'
                            : '';
                    ?>
                </div>

                <?php
                echo !empty($errors['message'])
                        ? '<p class="basic-form__error">' . $errors['message'] . '</p>'
                        : '';
                ?>

                <div class="row center" style="gap: 20px">
                    <button class="button-green" type="submit">Сохранить</button>
                </div>
            </form>


        </div>
    </main>
<script type="module" src="/src/js/script.js"></script>

</body>
</html>

