<?php
?>

<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="./assets/css/default.css">
    <title><?= $title ?? "ShotGame" ?></title>
</head>
<body class="layout">
    <?php require "./view/components/menu.php" ?>
    <?php require "./view/components/header.php" ?>
    <main><?= $content ?></main>
</body>
</html>
