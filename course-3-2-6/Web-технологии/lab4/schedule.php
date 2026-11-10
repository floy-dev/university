<?php

ini_set('display_errors', '1');
error_reporting(E_ERROR);

/** @var PDO $connection */
require_once(__DIR__ . "/src/service/database.php");

$statement = $connection->prepare('SELECT * FROM schedule');

$statement->execute();

$schedules = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html lang="ru">

<?php $pageKey = "schedule"; require_once(__DIR__ . '/templates/head.php'); ?>

<body>

    <?php require_once 'templates/header.php' ?>
    <main>
        <div class="games-about column">
            <p class="games__top">ВСТРЕЧАЕМСЯ ЗА ИГРОЙ</p>
            <p class="games__title">Расписание встреч</p>
            <p class="games__description">Выберите удобный вечер. Для участия достаточно хорошего настроения</p>
        </div>

        <div class="research-tab row">
            <div class="research-left column">
                <p class="research-tab__pretitle">БЛИЖАЙШАЯ ВСТРЕЧА</p>
                <p class="research-tab__title">Пятница · Вечер знакомств</p>
                <p class="research-tab__description">19:00–22:00  /  Лёгкие игры для новых компаний</p>
            </div>
            <div class="research-right">
                <button class="button-green button-ask-qa">Задать вопрос</button>
            </div>
        </div>

        <table class="schedule-table">
            <thead>
                <tr style="background-color: #E9EFE8">
                    <th scope="col" class="schedule-table__head">День</th>
                    <th scope="col" class="schedule-table__head">Время</th>
                    <th scope="col" class="schedule-table__head">Встреча</th>
                    <th scope="col" class="schedule-table__head">Кому подойдёт</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($schedules as $schedule) : ?>
                    <tr>
                        <td class="schedule-table__body"><?= $schedule['day'] ?></td>
                        <td class="schedule-table__body"><?= $schedule['time'] ?></td>
                        <td class="schedule-table__body"><?= $schedule['title'] ?></td>
                        <td class="schedule-table__body"><?= $schedule['level'] ?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>

        <div class="schedule-info column">
            <p class="schedule__title">Если вы у нас впервые</p>
            <div class="column">
                <p class="schedule__point">• Приходите за 10 минут до начала</p>
                <p class="schedule__point">• Выбирайте игры по настроению, а не по опыту</p>
                <p class="schedule__point">• Задавайте вопросы ведущему — он поможет с правилами</p>
            </div>
        </div>
    </main>
    <?php require_once 'templates/footer.php' ?>

<script type="module" src="/src/js/script.js"></script>

</body>
</html>
