<?php if ($flash !== null): ?>
    <p class="success"><?= e($flash) ?></p>
<?php endif; ?>

<?php if ($errors !== []): ?>
    <div class="errors">
        <strong>Исправьте ошибки:</strong>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<section>
    <h2><?= e($formTitle) ?></h2>
    <form method="post" action="<?= e($formAction) ?>">
        <input type="hidden" name="view" value="<?= e($view) ?>">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

        <label for="title">Заголовок</label>
        <input id="title" name="title" type="text" minlength="3" maxlength="80" required value="<?= e((string) ($formData['title'] ?? '')) ?>">

        <label for="author">Автор</label>
        <input id="author" name="author" type="text" minlength="2" maxlength="60" required value="<?= e((string) ($formData['author'] ?? '')) ?>">

        <label for="category_id">Категория</label>
        <select id="category_id" name="category_id" required>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>" <?= (string) $category['id'] === (string) ($formData['category_id'] ?? '') ? 'selected' : '' ?>>
                    <?= e($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="mood">Настроение</label>
        <select id="mood" name="mood" required>
            <?php foreach ($moods as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= $value === ($formData['mood'] ?? '') ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="confession">Текст признания</label>
        <textarea id="confession" name="confession" minlength="10" maxlength="1000" required><?= e((string) ($formData['confession'] ?? '')) ?></textarea>

        <label for="created_at">Дата создания</label>
        <input id="created_at" name="created_at" type="date" required value="<?= e((string) ($formData['created_at'] ?? '')) ?>">

        <label class="checkbox">
            <input type="checkbox" name="visibility" value="public" <?= ($formData['visibility'] ?? '') === 'public' ? 'checked' : '' ?>>
            Можно показывать публично
        </label>

        <div class="buttons">
            <button type="submit"><?= e($submitLabel) ?></button>
            <?php if ($pageMode === 'edit'): ?>
                <a class="link-button" href="index.php?view=<?= e($view) ?>">Назад к списку</a>
            <?php endif; ?>
        </div>
    </form>
</section>
