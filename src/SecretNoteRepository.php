<?php

declare(strict_types=1);

/**
 * CRUD repository for secret notes stored in MySQL.
 */
final class SecretNoteRepository
{
    public function __construct(
        private PDO $pdo
    ) {
    }

    /**
     * @param array<string, string> $data
     */
    public function createRecord(array $data): void
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO notes (title, author, category_id, mood, confession, created_at, updated_at, visibility)
             VALUES (:title, :author, :category_id, :mood, :confession, :created_at, :updated_at, :visibility)'
        );

        $statement->execute([
            'title' => $data['title'],
            'author' => $data['author'],
            'category_id' => (int) $data['category_id'],
            'mood' => $data['mood'],
            'confession' => $data['confession'],
            'created_at' => $data['created_at'],
            'updated_at' => date('Y-m-d'),
            'visibility' => $data['visibility'] === 'public' ? 'public' : 'private',
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAllRecords(string $sort = 'created_at'): array
    {
        $orderBy = match ($sort) {
            'category' => 'c.name ASC, n.created_at DESC',
            'author' => 'n.author ASC, n.created_at DESC',
            default => 'n.created_at DESC',
        };

        $statement = $this->pdo->query(
            'SELECT n.id, n.title, n.author, n.category_id, c.name AS category_name, n.mood, n.confession, n.created_at, n.updated_at, n.visibility
             FROM notes n
             JOIN categories c ON c.id = n.category_id
             ORDER BY ' . $orderBy
        );

        return $statement->fetchAll();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function searchRecords(string $query, string $sort = 'created_at'): array
    {
        $orderBy = match ($sort) {
            'category' => 'c.name ASC, n.created_at DESC',
            'author' => 'n.author ASC, n.created_at DESC',
            default => 'n.created_at DESC',
        };

        $statement = $this->pdo->prepare(
            'SELECT n.id, n.title, n.author, n.category_id, c.name AS category_name, n.mood, n.confession, n.created_at, n.updated_at, n.visibility
             FROM notes n
             JOIN categories c ON c.id = n.category_id
             WHERE n.title LIKE :query OR n.author LIKE :query OR n.confession LIKE :query
             ORDER BY ' . $orderBy
        );

        $statement->execute(['query' => '%' . $query . '%']);

        return $statement->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getRecordById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT n.id, n.title, n.author, n.category_id, c.name AS category_name, n.mood, n.confession, n.created_at, n.updated_at, n.visibility
             FROM notes n
             JOIN categories c ON c.id = n.category_id
             WHERE n.id = :id'
        );
        $statement->execute(['id' => $id]);
        $record = $statement->fetch();

        return is_array($record) ? $record : null;
    }

    /**
     * @param array<string, string> $data
     */
    public function updateRecord(int $id, array $data): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE notes
             SET title = :title,
                 author = :author,
                 category_id = :category_id,
                 mood = :mood,
                 confession = :confession,
                 created_at = :created_at,
                 updated_at = :updated_at,
                 visibility = :visibility
             WHERE id = :id'
        );

        $statement->execute([
            'id' => $id,
            'title' => $data['title'],
            'author' => $data['author'],
            'category_id' => (int) $data['category_id'],
            'mood' => $data['mood'],
            'confession' => $data['confession'],
            'created_at' => $data['created_at'],
            'updated_at' => date('Y-m-d'),
            'visibility' => $data['visibility'] === 'public' ? 'public' : 'private',
        ]);
    }

    public function deleteRecord(int $id): void
    {
        $statement = $this->pdo->prepare('DELETE FROM notes WHERE id = :id');
        $statement->execute(['id' => $id]);
    }
}
