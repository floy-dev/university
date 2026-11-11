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

$cardId = intval($_GET['id'] ?? 0);
$card = null;

/** @var PDO $connection */
require_once(__DIR__ . "/../src/service/database.php");

if ($cardId !== 0) {
    $statement = $connection->prepare('SELECT * FROM cards WHERE id = :id');

    $statement->execute([
        ":id" => $_GET["id"]
    ]);

    $card = $statement->fetch(PDO::FETCH_ASSOC);

    if (is_array($card) && (bool)$_GET['delete'] === true) {
        $statement = $connection->prepare('DELETE FROM cards WHERE id = :id');

        $statement->execute(['id' => $cardId]);

        header("Location: /admin/cards.php");
    }
}

$errors = [];
$imagePath = $card['image_path'] ?? null;
$imageUploaded = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $isValid = true;

    $name = htmlspecialchars(trim($_POST['name']), ENT_QUOTES, 'UTF-8');
    $category = htmlspecialchars(trim($_POST['category']), ENT_QUOTES, 'UTF-8');
    $description = htmlspecialchars(trim($_POST['description']), ENT_QUOTES, 'UTF-8');
    $playerInfo = htmlspecialchars(trim($_POST['player_info']), ENT_QUOTES, 'UTF-8');
    $timeInfo = htmlspecialchars(trim($_POST['time_info']), ENT_QUOTES, 'UTF-8');

    if (mb_strlen($name) < 2 || mb_strlen($name) > 50) {
        $errors['name'] = 'Неверное название игры';
        $isValid = false;
    }

    if (mb_strlen($category) < 2 || mb_strlen($category) > 30) {
        $errors['category'] = 'Неверное название категории';
        $isValid = false;
    }

    if (mb_strlen($description) < 2 || mb_strlen($description) > 500) {
        $errors['description'] = 'Описание слишком длинное';
        $isValid = false;
    }

    if (mb_strlen($playerInfo) < 2 || mb_strlen($playerInfo) > 20) {
        $errors['player_info'] = 'Описание игроков слишком длинное';
        $isValid = false;
    }

    if (mb_strlen($timeInfo) < 2 || mb_strlen($timeInfo) > 20) {
        $errors['time_info'] = 'Описание времени игры слишком длинное';
        $isValid = false;
    }

    if ($isValid && isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $image = $_FILES['image'];

        if ($image['error'] !== UPLOAD_ERR_OK) {
            $errors['image'] = 'выберите изображение до 900 кб';
        } elseif ($image['size'] > 900 * 1024) {
            $errors['image'] = 'изображение должно быть не больше 900 кб';
        } else {
            $extensions = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
            ];
            $imageInfo = getimagesize($image['tmp_name']);

            if ($imageInfo === false || !isset($extensions[$imageInfo['mime']])) {
                $errors['image'] = 'Выберите изображение в формате JPG, PNG';
            } else {
                $extension = $extensions[$imageInfo['mime']];
                $path = 'data/' . bin2hex(random_bytes(8)) . '.' . $extension;

                if (move_uploaded_file($image['tmp_name'], __DIR__ . '/../' . $path)) {
                    chmod(__DIR__ . '/../' . $path, 0664);
                    $imagePath = $path;
                    $imageUploaded = true;
                } else {
                    $errors['image'] = 'не удалось сохранить изображение';
                }
            }
        }
    }

    if ($isValid && empty($errors['image'])) {
        $parameters = [
            'name' => $name,
            'category' => $category,
            'description' => $description,
            'player_info' => $playerInfo,
            'time_info' => $timeInfo,
            'image_path' => $imagePath,
        ];

        if ($cardId === 0) {
            $statement = $connection->prepare('INSERT INTO cards
                (name, category, description, player_info, time_info, image_path)
                VALUES (:name, :category, :description, :player_info, :time_info, :image_path)'
            );
        } else {
            $statement = $connection->prepare('UPDATE cards SET
                name = :name,
                category = :category,
                description = :description,
                player_info = :player_info,
                time_info = :time_info,
                image_path = :image_path
            WHERE id = :id'
            );
            $parameters['id'] = $cardId;
        }

        $statement->execute($parameters);

        header("Location: /admin/cards.php");
        exit;
    }
    else{
        $errors['message'] = 'Невалид';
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
            <a class="admin-nav__button button-green" href="/admin/cards.php">Карточки игр</a>
            <a class="admin-nav__button button-pale" href="/admin/schedule.php">Расписание</a>
            <a class="admin-nav__button button-pale" href="/admin/pages.php">Страницы</a>
            <a class="admin-nav__button button-pale" href="/admin/emails.php">Emails</a>
        </div>

        <div class="admin column">
            <div class="column">
                <p class="games__title"><?php echo is_array($card) ? 'Редактировать игру' : 'Новая игра' ?></p>
                <p class="games__description">Карточки игр / Управление</p>
            </div>

            <form class="basic-form card-manage column" method="post" enctype="multipart/form-data" action="/admin/cards-manage.php<?= $cardId !== 0 ? '?id=' . $cardId : '' ?>">
                <p class="card-manage__title">Основная информация</p>
                <div class="column">
                    <label class="basic-form__label" for="name">Название игры</label>
                    <input class="basic-form__input" name="name" id="name" placeholder="Монополия"
                        <?php
                            if (!empty($card['name'])) {
                                echo 'value="' . $card['name'] . '"';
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
                    <label class="basic-form__label" for="category">Категория</label>
                    <input class="basic-form__input" name="category" id="category" placeholder="Стратегия"
                        <?php
                            if (!empty($card['category'])) {
                                echo 'value="' . $card['category'] . '"';
                            }
                        ?>
                >
                    <?php
                    echo !empty($errors['category'])
                            ? '<p class="basic-form__error">' . $errors['category'] . '</p>'
                            : '';
                    ?>
                </div>

                <div class="column">
                    <label class="basic-form__label" for="description">Описание</label>
                    <textarea class="basic-form__input" name="description" id="description" placeholder="Краткая информация"><?php if (!empty($card['description'])) echo trim($card['description']) ?></textarea>
                    <?php
                        echo !empty($errors['description'])
                            ? '<p class="basic-form__error">' . $errors['description'] . '</p>'
                            : '';
                    ?>
                </div>

                <div class="column">
                    <label class="basic-form__label" for="player_info">Минимум-максимум игроков</label>
                    <input class="basic-form__input" name="player_info" id="player_info" placeholder="2-4 игрока"
                        <?php
                            if (!empty($card['player_info'])) {
                                echo 'value="' . $card['player_info'] . '"';
                            }
                        ?>
                    >
                    <?php
                    echo !empty($errors['player_info'])
                            ? '<p class="basic-form__error">' . $errors['player_info'] . '</p>'
                            : '';
                    ?>
                </div>

                <div class="column">
                    <label class="basic-form__label" for="time_info">Время игры</label>
                    <input class="basic-form__input" name="time_info" id="time_info" placeholder="30–45 минут"
                            <?php
                            if (!empty($card['time_info'])) {
                                echo 'value="' . $card['time_info'] . '"';
                            }
                            ?>
                    >
                    <?php
                    echo !empty($errors['time_info'])
                            ? '<p class="basic-form__error">' . $errors['time_info'] . '</p>'
                            : '';
                    ?>
                </div>

                <div class="card-manage__upload row">
                    <div class="card-manage__controls column">
                        <p class="card-manage__label">Изображение</p>
                        <input class="card-manage__file" type="file" name="image" id="image" accept="image/jpeg,image/png">
                        <label class="card-manage__choose button-white" for="image"><?= $imagePath !== null ? 'Заменить изображение' : 'Выбрать изображение' ?></label>
                        <p class="basic-form__hint">JPG или PNG, до 900 КБ</p>
                        <?php if (!empty($errors['image'])): ?>
                            <p class="basic-form__error"><?= $errors['image'] ?></p>
                        <?php endif; ?>
                        <?php if ($imageUploaded): ?>
                            <p>Картинка загружена</p>
                        <?php endif; ?>
                    </div>
                    <?php if ($imagePath !== null): ?>
                        <img class="card-manage__image" src="/<?= $imagePath ?>" alt="Изображение игры">
                    <?php endif; ?>
                </div>

                <div class="row center" style="gap: 20px">
                    <button class="button-green" type="submit"><?php echo is_array($card) ? 'Сохранить' : 'Создать' ?></button>
                    <?php if (is_array($card)): ?>
                        <a class="link button-green" href="/admin/cards-manage.php?delete=true&id=<?php echo $cardId ?>">Удалить</a>
                    <?php endif ?>
                </div>
            </form>


        </div>
    </main>
<script type="module" src="/src/js/script.js"></script>

</body>
</html>

