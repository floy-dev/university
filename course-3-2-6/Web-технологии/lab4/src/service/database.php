<?php

ini_set('display_errors', '1');
error_reporting(E_ERROR);

$host="localhost";
$port="3306";
$database="games";
$dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";;

try {
    $connection = new PDO($dsn, 'acce', 'password');
} catch (PDOException $error) {
    var_dump($error->getMessage());
    throw new LogicException($error->getMessage());
}

return $database;