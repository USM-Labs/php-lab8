<?php

declare(strict_types=1);

/**
 * Provides access to note categories.
 */
final class CategoryRepository
{
    public function __construct(
        private PDO $pdo
    ) {
    }

    /**
     * Seeds default categories once.
     */
    public function seedDefaults(): void
    {
        $count = (int) $this->pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();

        if ($count > 0) {
            return;
        }

        $statement = $this->pdo->prepare('INSERT INTO categories (slug, name) VALUES (:slug, :name)');

        foreach ([
            ['slug' => 'study', 'name' => 'Учеба'],
            ['slug' => 'work', 'name' => 'Работа'],
            ['slug' => 'life', 'name' => 'Жизнь'],
            ['slug' => 'fun', 'name' => 'Забавное'],
        ] as $category) {
            $statement->execute($category);
        }
    }

    /**
     * @return array<int, array{id:int,slug:string,name:string}>
     */
    public function getAll(): array
    {
        return $this->pdo->query('SELECT id, slug, name FROM categories ORDER BY name')->fetchAll();
    }
}
