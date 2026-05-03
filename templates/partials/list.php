<section>
    <h2>Список записей</h2>

    <form method="get" action="index.php" class="search-form">
        <input type="hidden" name="view" value="<?= e($view) ?>">
        <input type="hidden" name="sort" value="<?= e($sort) ?>">
        <input type="text" name="q" placeholder="Поиск по заголовку, автору или тексту" value="<?= e($search) ?>">
        <button type="submit">Найти</button>
    </form>

    <p class="sort">
        Сортировка:
        <a href="index.php?view=<?= e($view) ?>&sort=created_at">по дате</a>
        <a href="index.php?view=<?= e($view) ?>&sort=category">по категории</a>
        <a href="index.php?view=<?= e($view) ?>&sort=author">по автору</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>Дата</th>
                <th>Заголовок</th>
                <th>Автор</th>
                <th>Категория</th>
                <th>Настроение</th>
                <th>Публичность</th>
                <th>Текст</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($notes as $note): ?>
                <tr>
                    <td><?= e((string) $note['created_at']) ?></td>
                    <td><?= e((string) $note['title']) ?></td>
                    <td><?= e((string) $note['author']) ?></td>
                    <td><?= e((string) $note['category_name']) ?></td>
                    <td><?= e(moodIcon((string) $note['mood']) . ' ' . ($moods[(string) $note['mood']] ?? (string) $note['mood'])) ?></td>
                    <td><?= e((string) $note['visibility']) ?></td>
                    <td><?= nl2br(e((string) $note['confession'])) ?></td>
                    <td>
                        <a href="edit.php?id=<?= (int) $note['id'] ?>&view=<?= e($view) ?>">Редактировать</a>
                        <form method="post" action="delete.php" class="inline-form">
                            <input type="hidden" name="id" value="<?= (int) $note['id'] ?>">
                            <input type="hidden" name="view" value="<?= e($view) ?>">
                            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                            <button type="submit">Удалить</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
