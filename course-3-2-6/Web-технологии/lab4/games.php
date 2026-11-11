<!doctype html>
<html lang="ru">

<?php $pageKey = "games"; require_once(__DIR__ . '/templates/head.php'); ?>

<body>
    <?php require_once 'templates/header.php' ?>
    <main>
        <div class="games-about column">
            <p class="games__top">НАША КОЛЛЕКЦИЯ</p>
            <p class="games__title">Игры для любого настроения</p>
            <p class="games__description">Выбирайте спокойную стратегию, семейную игру или шумную партию с друзьями</p>
        </div>

        <div class="tabs row">
            <button class="tab tab-active">Все игры</button>
            <button class="tab">Стратегии</button>
            <button class="tab">Для семьи</button>
            <button class="tab">Для компании</button>
        </div>

        <?php require_once 'templates/cards.php' ?>

        <div class="research-tab row">
            <div class="research-left column">
                <p class="research-tab__title">Не знаете, с чего начать?</p>
                <p class="research-tab__description">Расскажите, сколько вас и какие игры вам нравятся — поможем выбрать</p>
            </div>
            <div class="research-right">
                <button class="button-green button-ask-qa">Задать вопрос</button>
            </div>
        </div>
    </main>
    <?php require_once 'templates/footer.php' ?>

<script type="module" src="/src/js/script.js"></script>

</body>
</html>
