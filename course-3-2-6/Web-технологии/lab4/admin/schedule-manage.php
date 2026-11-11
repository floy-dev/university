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

$scheduleId = intval($_GET['id'] ?? 0);
$schedule = null;

/** @var PDO $connection */
require_once(__DIR__ . "/../src/service/database.php");

if ($scheduleId !== 0) {
    $statement = $connection->prepare('SELECT * FROM schedule WHERE id = :id');

    $statement->execute([
        ":id" => $_GET["id"]
    ]);

    $schedule = $statement->fetch(PDO::FETCH_ASSOC);

    if (is_array($schedule) && (bool)$_GET['delete'] === true) {
        $statement = $connection->prepare('DELETE FROM schedule WHERE id = :id');

        $statement->execute(['id' => $scheduleId]);

        header("Location: /admin/schedule.php");
    }
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $isValid = true;

    $title = htmlspecialchars(trim($_POST['title']), ENT_QUOTES, 'UTF-8');
    $day = htmlspecialchars(trim($_POST['day']), ENT_QUOTES, 'UTF-8');
    $time = htmlspecialchars(trim($_POST['time']), ENT_QUOTES, 'UTF-8');
    $level = htmlspecialchars(trim($_POST['level']), ENT_QUOTES, 'UTF-8');

    if (mb_strlen($title) < 2 || mb_strlen($title) > 100) {
        $errors['title'] = 'Неверное название события';
        $isValid = false;
    }

    if (mb_strlen($day) < 2 || mb_strlen($day) > 20) {
        $errors['day'] = 'Длина слишком большая';
        $isValid = false;
    }

    if (mb_strlen($time) < 2 || mb_strlen($time) > 30) {
        $errors['time'] = 'Длина слишком большая';
        $isValid = false;
    }

    if (mb_strlen($level) < 2 || mb_strlen($level) > 50) {
        $errors['level'] = 'Длина слишком большая';
        $isValid = false;
    }

    if ($isValid) {
        $parameters = [
            'title' => $title,
            'day' => $day,
            'time' => $time,
            'level' => $level,
        ];

        if ($scheduleId === 0) {
            $statement = $connection->prepare('INSERT INTO schedule
                (title, day, time, level)
                VALUES (:title, :day, :time, :level);'
            );
        } else {
            $statement = $connection->prepare('UPDATE schedule SET
                title = :title,
                day = :day,
                time = :time,
                level = :level
            WHERE id = :id'
            );
            $parameters['id'] = $scheduleId;
        }

        $statement->execute($parameters);

        header("Location: /admin/schedule.php");
        exit;
    }
    else {
        $errors['message'] = 'Невалидные данные';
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
            <a class="admin-nav__button button-green" href="/admin/schedule.php">Расписание</a>
            <a class="admin-nav__button button-pale" href="/admin/pages.php">Страницы</a>
            <a class="admin-nav__button button-pale" href="/admin/emails.php">Emails</a>
        </div>

        <div class="admin column">
            <div class="column">
                <p class="games__title"><?php echo is_array($schedule) ? 'Редактировать расписание' : 'Новое расписание' ?></p>
                <p class="games__description">Расписание / Управление</p>
            </div>

            <form class="basic-form card-manage column" method="post" enctype="multipart/form-data" action="/admin/schedule-manage.php<?= $scheduleId !== 0 ? '?id=' . $scheduleId : '' ?>">
                <p class="card-manage__title">Основная информация</p>
                <div class="column">
                    <label class="basic-form__label" for="title">Название события</label>
                    <input class="basic-form__input" name="title" id="title" placeholder="Вечер знакомств"
                        <?php
                            if (!empty($schedule['title'])) {
                                echo 'value="' . $schedule['title'] . '"';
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
                    <label class="basic-form__label" for="day">День</label>
                    <input class="basic-form__input" name="day" id="day" placeholder="Пятница"
                        <?php
                            if (!empty($schedule['day'])) {
                                echo 'value="' . $schedule['day'] . '"';
                            }
                        ?>
                >
                    <?php
                    echo !empty($errors['day'])
                            ? '<p class="basic-form__error">' . $errors['day'] . '</p>'
                            : '';
                    ?>
                </div>

                <div class="column">
                    <label class="basic-form__label" for="time">Время</label>
                    <input class="basic-form__input" name="time" id="time" placeholder="19:00–22:00"
                        <?php
                            if (!empty($schedule['time'])) {
                                echo 'value="' . $schedule['time'] . '"';
                            }
                        ?>
                    >
                    <?php
                    echo !empty($errors['time'])
                            ? '<p class="basic-form__error">' . $errors['time'] . '</p>'
                            : '';
                    ?>
                </div>

                <div class="column">
                    <label class="basic-form__label" for="level">Кому подойдёт</label>
                    <input class="basic-form__input" name="level" id="level" placeholder="Новичкам"
                        <?php
                            if (!empty($schedule['level'])) {
                                echo 'value="' . $schedule['level'] . '"';
                            }
                        ?>
                    >
                    <?php
                    echo !empty($errors['level'])
                            ? '<p class="basic-form__error">' . $errors['level'] . '</p>'
                            : '';
                    ?>
                </div>

                <div class="row center" style="gap: 20px">
                    <button class="button-green" type="submit"><?php echo is_array($schedule) ? 'Сохранить' : 'Создать' ?></button>
                    <?php if (is_array($schedule)): ?>
                        <a class="link button-green" href="/admin/schedule-manage.php?delete=true&id=<?php echo $scheduleId ?>">Удалить</a>
                    <?php endif ?>
                </div>
            </form>


        </div>
    </main>
<script type="module" src="/src/js/script.js"></script>

</body>
</html>

