<?php

// Server va PHP ishlayotganini tekshirish

date_default_timezone_set('Asia/Tashkent');

?>

<!doctype html>

<html lang="uz">

<head>

    <meta charset="UTF-8">

    <title>Server sinovi - IT Makon</title>

</head>

<body>

    <h1>PHP ishlayapti</h1>

    <p>Server vaqti: <?= date('Y-m-d H:i:s') ?></p>

    <p>PHP versiyasi: <?= PHP_VERSION ?></p>

    <p><a href="index.php">Bosh sahifa</a></p>

</body>

</html>