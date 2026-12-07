<?php

require_once __DIR__ . '/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $connection = getConnection();

    $lastName = trim($_POST['last_name'] ?? '');
    $firstName = trim($_POST['first_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($firstName && $email && filter_var($email, FILTER_VALIDATE_EMAIL) && $message) {
        $sql = "INSERT INTO messages (user_id, last_name, first_name, email, message)
                VALUES (
                    1,
                    '" . mysqli_real_escape_string($connection, $lastName) . "',
                    '" . mysqli_real_escape_string($connection, $firstName) . "',
                    '" . mysqli_real_escape_string($connection, $email) . "',
                    '" . mysqli_real_escape_string($connection, $message) . "'
                );";

        mysqli_query($connection, $sql);
        mail('heejin@example.com', 'Contact Message', $firstName . ' ' . $lastName . ' - ' . $email . ' - ' . $message);
    }
}

header('Location: ../../index.php#contact');
exit;