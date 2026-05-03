<?php

declare(strict_types=1);

/**
 * Escapes text before HTML output.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Returns available moods for forms.
 *
 * @return array<string, string>
 */
function moodOptions(): array
{
    return [
        'calm' => 'Спокойное',
        'happy' => 'Радостное',
        'sad' => 'Грустное',
        'chaotic' => 'Хаотичное',
    ];
}

/**
 * Returns a small text icon for the mood key.
 */
function moodIcon(string $mood): string
{
    return match ($mood) {
        'calm' => ':)',
        'happy' => ':D',
        'sad' => ':(',
        'chaotic' => ':|',
        default => '?',
    };
}

function requestedView(mixed $value): string
{
    return $value === 'twig' ? 'twig' : 'php';
}

function requestedSort(mixed $value): string
{
    return in_array($value, ['created_at', 'category', 'author'], true) ? (string) $value : 'created_at';
}

function setFlash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function popFlash(): ?string
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return is_string($message) ? $message : null;
}

function redirectTo(string $location): never
{
    header('Location: ' . $location);
    exit;
}

/**
 * Renders either native PHP or Twig templates.
 *
 * @param array<string, mixed> $viewData
 */
function renderView(string $view, string $template, array $viewData, ?Twig\Environment $twig): void
{
    if ($view === 'twig' && $twig !== null) {
        echo $twig->render($template . '.twig', $viewData);
        return;
    }

    extract($viewData, EXTR_SKIP);
    ob_start();
    require __DIR__ . '/../templates/' . $template . '.php';
    $content = ob_get_clean();
    require __DIR__ . '/../templates/layout.php';
}
