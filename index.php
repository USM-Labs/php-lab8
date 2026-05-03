<?php

declare(strict_types=1);

require __DIR__ . '/src/bootstrap.php';

$view = requestedView($_GET['view'] ?? $_POST['view'] ?? 'php');
$sort = requestedSort($_GET['sort'] ?? 'created_at');
$search = trim((string) ($_GET['q'] ?? ''));
$flash = popFlash();
$errors = [];
$formData = [
    'title' => '',
    'author' => '',
    'category_id' => '',
    'mood' => '',
    'confession' => '',
    'created_at' => '',
    'visibility' => '',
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
        $noteRepository->createRecord($formData);
        setFlash('Запись успешно добавлена.');
        redirectTo('index.php?view=' . $view . '&sort=' . $sort);
    }
}

$notes = $search !== ''
    ? $noteRepository->searchRecords($search, $sort)
    : $noteRepository->getAllRecords($sort);

$viewData = [
    'title' => 'Лабораторная работа №8. Работа с базой данных',
    'view' => $view,
    'sort' => $sort,
    'search' => $search,
    'notes' => $notes,
    'categories' => $categories,
    'moods' => moodOptions(),
    'csrfToken' => $csrf->token(),
    'errors' => $errors,
    'flash' => $flash,
    'formData' => $formData,
    'formAction' => 'index.php?view=' . $view,
    'submitLabel' => 'Сохранить',
    'pageMode' => 'create',
];

renderView($view, 'index', $viewData, $twig);
