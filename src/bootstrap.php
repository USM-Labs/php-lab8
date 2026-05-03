<?php

declare(strict_types=1);

$sessionPath = __DIR__ . '/../storage/sessions';

if (!is_dir($sessionPath)) {
    mkdir($sessionPath, 0777, true);
}

session_save_path($sessionPath);
session_start();

$config = require __DIR__ . '/../config.php';

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Csrf.php';
require_once __DIR__ . '/ValidatorInterface.php';
require_once __DIR__ . '/SecretNoteValidator.php';
require_once __DIR__ . '/CategoryRepository.php';
require_once __DIR__ . '/SecretNoteRepository.php';
require_once __DIR__ . '/helpers.php';

$database = new Database($config['db']);
$database->applyMigrations(__DIR__ . '/../migrations');

$pdo = $database->getConnection();
$categoryRepository = new CategoryRepository($pdo);
$categoryRepository->seedDefaults();
$noteRepository = new SecretNoteRepository($pdo);
$validator = new SecretNoteValidator();
$csrf = new Csrf();
$categories = $categoryRepository->getAll();

$twig = null;
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';

    $loader = new Twig\Loader\FilesystemLoader(__DIR__ . '/../templates/twig');
    $twig = new Twig\Environment($loader);
    $twig->addFilter(new Twig\TwigFilter('mood_icon', 'moodIcon'));
}
