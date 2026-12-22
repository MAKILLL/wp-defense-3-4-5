<?php
declare(strict_types=1);
/** @var string $activePage */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CS2 Bind &amp; Config Generator — PHP-прототип (Задание 2)</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <header class="plugin-header">
            <div>
                <h1>CS2 Bind &amp; Config Generator</h1>
                <p class="subtitle">Функциональный PHP-прототип без WordPress API (Задание 2 — MySQL + PDO)</p>
            </div>
            <nav class="tabs" aria-label="Навигация прототипа">
                <a href="index.php" class="tab-btn <?= $activePage === 'visitor' ? 'active' : '' ?>">Экран посетителя</a>
                <a href="admin.php" class="tab-btn <?= $activePage === 'admin' ? 'active' : '' ?>">Панель администратора</a>
            </nav>
        </header>
