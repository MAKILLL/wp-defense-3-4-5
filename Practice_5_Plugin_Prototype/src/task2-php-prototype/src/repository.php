<?php
declare(strict_types=1);

/**
 * Слой работы с данными (CRUD) через подготовленные выражения PDO.
 */
function getAllCategories(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT id, slug, title FROM bind_categories ORDER BY id ASC');
    return $stmt->fetchAll();
}

function getBinds(PDO $pdo, string $categorySlug = 'all', bool $onlyActive = false): array
{
    $sql = 'SELECT b.id, b.category_id, b.title, b.command_template, b.default_key,
                   b.description, b.is_active, c.slug AS category_slug, c.title AS category_title
            FROM cs2_binds b
            INNER JOIN bind_categories c ON c.id = b.category_id';

    $conditions = [];
    $params = [];

    if ($onlyActive) {
        $conditions[] = 'b.is_active = 1';
    }
    if ($categorySlug !== 'all') {
        $conditions[] = 'c.slug = :slug';
        $params[':slug'] = $categorySlug;
    }

    if (!empty($conditions)) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }
    $sql .= ' ORDER BY b.id ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function createBind(PDO $pdo, array $data): int
{
    $stmt = $pdo->prepare(
        'INSERT INTO cs2_binds (category_id, title, command_template, default_key, description, is_active)
         VALUES (:category_id, :title, :command_template, :default_key, :description, 1)'
    );
    $stmt->execute([
        ':category_id'      => $data['category_id'],
        ':title'            => $data['title'],
        ':command_template' => $data['command_template'],
        ':default_key'      => $data['default_key'],
        ':description'      => $data['description'],
    ]);
    return (int) $pdo->lastInsertId();
}

function toggleBindStatus(PDO $pdo, int $bindId): bool
{
    if ($bindId <= 0) {
        return false;
    }
    $stmt = $pdo->prepare('UPDATE cs2_binds SET is_active = 1 - is_active WHERE id = :id');
    $stmt->execute([':id' => $bindId]);
    return $stmt->rowCount() > 0;
}

function deleteBindById(PDO $pdo, int $bindId): bool
{
    if ($bindId <= 0) {
        return false;
    }
    $stmt = $pdo->prepare('DELETE FROM cs2_binds WHERE id = :id');
    $stmt->execute([':id' => $bindId]);
    return $stmt->rowCount() > 0;
}
