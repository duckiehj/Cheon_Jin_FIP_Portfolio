<?php

declare(strict_types=1);

function getConnection()
{
    $hostname = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'portfolio_db';
    $port = 3306;

    $connection = mysqli_connect($hostname, $username, $password, $database, $port);

    if (!$connection) {
        exit('Database connection failed.');
    }

    mysqli_set_charset($connection, 'utf8mb4');

    return $connection;
}