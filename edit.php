<?php

declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';

$view = requestedView($_GET['view'] ?? $_POST['view'] ?? 'php');
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$record = $noteRepository->getRecordById($id);

if ($record === null) {
    http_response_code(404);
    echo 'Запись не найдена.';
    exit;
}

$errors = [];
$flash = popFlash();
$formData = [
    'title' => $record['title'],
    'author' => $record['author'],
    'category_id' => (string) $record['category_id'],
    'mood' => $record['mood'],
    'confession' => $record['confession'],
    'created_at' => $record['created_at'],
    'visibility' => $record['visibility'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = [
        'title' => trim((string) ($_POST['title'] ?? '')),
        'author' => trim((string) ($_POST['author'] ?? '')),
        'category_id' => trim((string) ($_POST['category_id'] ?? '')),
        'mood' => trim((string) ($_POST['mood'] ?? '')),
        'confession' => trim((string) ($_POST['confession'] ?? '')),
        'created_at' => trim((string) ($_POST['created_at'] ?? '')),
        'visibility' => trim((string) ($_POST['visibility'] ?? '')),
    ];

    if (!$csrf->validate($_POST['csrf_token'] ?? null)) {
        $errors[] = 'CSRF-токен недействителен. Обновите страницу и попробуйте снова.';
    } else {
        $errors = $validator->validate($formData, array_column($categories, 'id'));
    }

    if ($errors === []) {
        $noteRepository->updateRecord($id, $formData);
        setFlash('Запись успешно обновлена.');
        redirectTo('index.php?view=' . $view);
    }
}

$viewData = [
    'title' => 'Редактирование записи',
    'view' => $view,
    'sort' => 'created_at',
    'search' => '',
    'notes' => [],
    'categories' => $categories,
    'moods' => moodOptions(),
    'csrfToken' => $csrf->token(),
    'errors' => $errors,
    'flash' => $flash,
    'formData' => $formData,
    'formAction' => 'edit.php?id=' . $id . '&view=' . $view,
    'submitLabel' => 'Обновить',
    'pageMode' => 'edit',
    'recordId' => $id,
];

renderView($view, 'edit', $viewData, $twig);
