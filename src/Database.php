<?php

declare(strict_types=1);

/**
 * Wraps the MySQL PDO connection and simple SQL-file migrations.
 */
final class Database
{
    private ?PDO $connection = null;

    /**
     * @param array{host:string,port:int,database:string,username:string,password:string,charset:string} $config
     */
    public function __construct(
        private array $config
    ) {
    }

    public function getConnection(): PDO
    {
        if ($this->connection === null) {
            $this->createDatabaseIfMissing();

            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                $this->config['host'],
                $this->config['port'],
                $this->config['database'],
                $this->config['charset']
            );

            $this->connection = new PDO($dsn, $this->config['username'], $this->config['password']);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        }

        return $this->connection;
    }

    private function createDatabaseIfMissing(): void
    {
        $database = $this->config['database'];

        if (!preg_match('/^[a-zA-Z0-9_]+$/', $database)) {
            throw new InvalidArgumentException('Database name may contain only letters, numbers and underscores.');
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%d;charset=%s',
            $this->config['host'],
            $this->config['port'],
            $this->config['charset']
        );

        $pdo = new PDO($dsn, $this->config['username'], $this->config['password']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->exec(sprintf(
            'CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET %s COLLATE %s_unicode_ci',
            $database,
            $this->config['charset'],
            $this->config['charset']
        ));
    }

    /**
     * Applies all SQL migrations from a directory exactly once.
     */
    public function applyMigrations(string $directory): void
    {
        $pdo = $this->getConnection();
        $pdo->exec('CREATE TABLE IF NOT EXISTS migrations (name VARCHAR(255) PRIMARY KEY, applied_at VARCHAR(40) NOT NULL)');

        $files = glob(rtrim($directory, '/') . '/*.sql') ?: [];
        sort($files);

        foreach ($files as $file) {
            $name = basename($file);
            $statement = $pdo->prepare('SELECT COUNT(*) FROM migrations WHERE name = :name');
            $statement->execute(['name' => $name]);

            if ((int) $statement->fetchColumn() > 0) {
                continue;
            }

            $sql = file_get_contents($file);
            if ($sql === false) {
                continue;
            }

            $pdo->exec($sql);
            $insert = $pdo->prepare('INSERT INTO migrations (name, applied_at) VALUES (:name, :applied_at)');
            $insert->execute([
                'name' => $name,
                'applied_at' => date('c'),
            ]);
        }
    }
}
