<?php

declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Метод не поддерживается.';
    exit;
}

$view = requestedView($_POST['view'] ?? 'php');
$id = (int) ($_POST['id'] ?? 0);

if (!$csrf->validate($_POST['csrf_token'] ?? null)) {
    setFlash('Не удалось удалить запись: неверный CSRF-токен.');
    redirectTo('index.php?view=' . $view);
}

$noteRepository->deleteRecord($id);
setFlash('Запись удалена.');
redirectTo('index.php?view=' . $view);
