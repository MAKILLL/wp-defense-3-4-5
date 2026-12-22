<?php
declare(strict_types=1);

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/src/helpers.php';
require_once __DIR__ . '/src/validator.php';
require_once __DIR__ . '/src/repository.php';

$activePage = 'admin';
$catFilter = (string) ($_GET['category'] ?? 'all');
$categories = [];
$binds = [];
$adminErrors = [];
$adminMessage = null;

$formInput = [
    'category_id'      => '1',
    'title'            => '',
    'default_key'      => '',
    'command_template' => '',
    'description'      => '',
];

try {
    $pdo = getDbConnection();
    $categories = getAllCategories($pdo);
    $allowedCatIds = array_map(static fn($c) => (int) $c['id'], $categories);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = (string) ($_POST['action'] ?? '');

        if ($action === 'add') {
            $formInput = [
                'category_id'      => (string) ($_POST['category_id'] ?? '1'),
                'title'            => (string) ($_POST['title'] ?? ''),
                'default_key'      => (string) ($_POST['default_key'] ?? ''),
                'command_template' => (string) ($_POST['command_template'] ?? ''),
                'description'      => (string) ($_POST['description'] ?? ''),
            ];
            $validation = validateAdminBindInput($_POST, $allowedCatIds);
            if ($validation['valid']) {
                $newId = createBind($pdo, $validation['data']);
                $adminMessage = "Бинд #{$newId} успешно добавлен в базу данных.";
                $formInput['title'] = '';
                $formInput['default_key'] = '';
                $formInput['command_template'] = '';
                $formInput['description'] = '';
            } else {
                $adminErrors = $validation['errors'];
            }
        } elseif ($action === 'toggle') {
            $bindId = (int) ($_POST['bind_id'] ?? 0);
            if (toggleBindStatus($pdo, $bindId)) {
                $adminMessage = "Статус видимости бинда #{$bindId} обновлен.";
            } else {
                $adminErrors[] = "Не удалось изменить статус бинда #{$bindId}.";
            }
        } elseif ($action === 'delete') {
            $bindId = (int) ($_POST['bind_id'] ?? 0);
            if (deleteBindById($pdo, $bindId)) {
                $adminMessage = "Бинд #{$bindId} удален из базы данных.";
            } else {
                $adminErrors[] = "Не удалось удалить бинд #{$bindId}.";
            }
        }
    }

    $binds = getBinds($pdo, $catFilter, false);
} catch (Throwable $e) {
    error_log('[CS2 Admin Error] ' . $e->getMessage());
    $adminErrors[] = 'Временная ошибка при загрузке данных из базы.';
}

require __DIR__ . '/views/layout_header.php';
require __DIR__ . '/views/admin.php';
require __DIR__ . '/views/layout_footer.php';
