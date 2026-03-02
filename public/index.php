<?php

declare(strict_types=1);

/**
 * Тестовая страница: запись и чтение из MariaDB через PDO.
 *
 * Учётные данные — стандартные для DDEV-окружения.
 */

// --- Подключение к базе данных ---

$dsn  = 'mysql:host=db;dbname=db;charset=utf8mb4';
$user = 'db';
$pass = 'db';

try {
    $pdo = new PDO(
        $dsn,
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('<pre>Ошибка подключения: ' . htmlspecialchars($e->getMessage()) . '</pre>');
}

// --- Создание таблицы (если не существует) ---

$pdo->exec(
    <<<SQL
    CREATE TABLE IF NOT EXISTS test_records (
        id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        message    VARCHAR(255) NOT NULL,
        created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    SQL
);

// --- Запись новой тестовой строки ---

$stmt = $pdo->prepare('INSERT INTO test_records (message) VALUES (:message)');
// ERRMODE_EXCEPTION гарантирует исключение вместо false, assert сужает тип для IDE
assert($stmt instanceof PDOStatement);
$stmt->execute([
    ':message' => 'Тестовая запись от ' . date('Y-m-d H:i:s'),
]);

// --- Чтение всех записей (последние 10) ---

$queryResult = $pdo->query(
    'SELECT id, message, created_at FROM test_records ORDER BY id DESC LIMIT 10'
);
assert($queryResult instanceof PDOStatement);
/** @var array<int, array{id: int, message: string, created_at: string}> $records */
$records = $queryResult->fetchAll();

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test PHP Project — DB Demo</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            margin: 0;
            padding: 2rem 1rem;
            background: #1a1a2e;
        }

        .card {
            background: #16213e;
            border-radius: 8px;
            padding: 2rem 3rem;
            box-shadow: 0 2px 16px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 720px;
        }

        h1 { color: #e0e0e0; margin-top: 0; }

        .badge {
            display: inline-block;
            background: #0f3460;
            color: #64b5f6;
            font-size: 0.75rem;
            padding: 0.2rem 0.6rem;
            border-radius: 4px;
            margin-bottom: 1.5rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            font-size: 0.9rem;
        }

        thead tr { background: #0f3460; }
        thead th { color: #90caf9; font-weight: 600; text-align: left; padding: 0.6rem 0.8rem; }

        tbody tr:nth-child(even) { background: rgba(255, 255, 255, 0.03); }
        tbody td { color: #ccc; padding: 0.55rem 0.8rem; border-top: 1px solid #1e3a5f; }

        .empty { color: #666; font-style: italic; margin-top: 1rem; }
    </style>
</head>
<body>
<div class="card">
    <h1>Hello, World!</h1>
    <span class="badge">PHP 8.3 + Nginx + MariaDB · DDEV</span>

    <p style="color:#888;">
        При каждом обновлении страницы добавляется новая запись в таблицу
        <code style="color:#90caf9;">test_records</code>.
        Ниже — последние 10 записей.
    </p>

    <?php if ($records === []): ?>
        <p class="empty">Записей пока нет.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Сообщение</th>
                    <th>Дата создания</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $row['id']) ?></td>
                        <td><?= htmlspecialchars($row['message']) ?></td>
                        <td><?= htmlspecialchars($row['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
