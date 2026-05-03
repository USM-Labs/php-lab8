<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        <h1><?= e($title) ?></h1>
        <p>PDO, MySQL, CRUD, CSRF, нативные шаблоны и Twig.</p>
        <nav>
            <a href="index.php?view=php">PHP-шаблоны</a>
            <a href="index.php?view=twig">Twig-шаблоны</a>
        </nav>
    </header>

    <main>
        <?= $content ?>
    </main>
</body>
</html>
