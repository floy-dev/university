<?php

/** @var PDO $connection */
require_once(__DIR__ . "/../src/service/database.php");

if (!isset($pageKey)) {
    throw new LogicException('не задан ключ страницы');
}

$statement = $connection->prepare('SELECT * FROM pages WHERE `key` = :key');
$statement->execute([
        'key' => $pageKey
]);
$page = $statement->fetch(PDO::FETCH_ASSOC);

?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="<?php echo '/style.css' ?>">

    <title><?php echo $page['title']?></title>
    <meta name="description" content="<?php echo $page['description']?>" />
</head>