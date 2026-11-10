<?php

ini_set('display_errors', '1');
error_reporting(E_ERROR);

/** @var PDO $connection */
require_once(__DIR__ . "/../src/service/database.php");

$statement = $connection->prepare('SELECT * FROM cards');

$statement->execute();

$cards = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="cards-list column">
    <div class="cards-list__title row">
        <p>Во что сыграем?</p>
        <a class="cards-list__link" href="#">Все игры →</a>
    </div>
    <div class="cards">
        <?php foreach ($cards as $card) : ?>
            <div class="card column">
                <div class="card__img" style="background-image: url('<?= $card['image_path'] ?>')"></div>
                <p class="card__category"><?= $card['category'] ?></p>
                <p class="card__title"><?= $card['name'] ?></p>
                <p class="card__description"><?= $card['description'] ?></p>
                <p class="card__info"><?= $card['player_info'] ?> · <?= $card['time_info'] ?></p>
            </div>
        <?php endforeach ?>
    </div>
</div>