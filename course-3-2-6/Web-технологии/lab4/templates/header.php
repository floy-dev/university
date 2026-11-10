<?php

session_start();

$isAuthenticated = $_SESSION['email'] ?? false;

?>

<header class="header row">
    <div class="header__content row">
        <div class="logo">
            <img class="logo-img" src="/data/logo.svg" alt="изображение">
            <div class="column">
                <h3 id="logo" class="color-inc">Свой ход</h3>
                <p class="color-muted">Клуб настольных игр</p>
            </div>
        </div>
        <div class="menu row color-green">
            <a class="menu-item" href="/index.php">Главная</a>
            <div class="menu-nav-slim">
                <button type="button" class="menu-item menu-trigger" aria-expanded="false">
                Игры
                    <svg class="nav-chevron" viewBox="0 0 12 12" aria-hidden="true"><path d="M2 4l4 4 4-4"></path></svg>
                </button>
                <select tabindex="-1" aria-hidden="true" class="menu-nav-select hide"></select>
                <div class="menu-nav-slim-content"></div>
            </div>
            <a class="menu-item" href="/schedule.php">Расписание</a>
            <a class="menu-item" href="/contacts.php">Контакты</a>
        </div>
        <div class="slogan">
            <p class="color-muted">Играем вместе</p>
            <?php if (!$isAuthenticated): ?>
                <a class="color-muted link" href="/login.php">Авторизироваться</a>
            <?php else: ?>
                <?php if (!empty($_SESSION['role']) && in_array('ROLE_ADMIN', json_decode($_SESSION['role'], true))): ?>
                    <a class="color-muted link" href="/admin/cards.php">Админ панель</a>
                <?php else: ?>
                    <p class="color-muted">Добро пожаловать, <?php echo $_SESSION['name'] ?>!</p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</header>