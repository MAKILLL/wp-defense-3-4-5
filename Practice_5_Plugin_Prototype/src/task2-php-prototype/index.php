<?php
declare(strict_types=1);

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/src/helpers.php';
require_once __DIR__ . '/src/validator.php';
require_once __DIR__ . '/src/generator.php';
require_once __DIR__ . '/src/repository.php';

$activePage = 'visitor';
$binds = [];
$errors = [];
$successMsg = null;
$selectedIds = [];
$submittedKeys = [];
$fpsMax = 400;
$includeEcho = true;
$configText = '';

try {
    $pdo = getDbConnection();
    $binds = getBinds($pdo, 'all', true);

    foreach ($binds as $b) {
        $selectedIds[] = (int) $b['id'];
        $submittedKeys[(int) $b['id']] = $b['default_key'];
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = (string) ($_POST['action'] ?? 'generate');
        $selectedIds = array_map('intval', is_array($_POST['selected_binds'] ?? null) ? $_POST['selected_binds'] : []);
        $submittedKeys = is_array($_POST['keys'] ?? null) ? $_POST['keys'] : [];
        $fpsMax = (int) ($_POST['fps_max'] ?? 0);
        $includeEcho = !empty($_POST['include_echo']);

        $validation = validateGeneratorInput($_POST, $binds);
        if ($validation['valid']) {
            $d = $validation['data'];
            $configText = buildCs2AutoexecConfig($d['binds'], $d['fps_max'], $d['include_echo']);

            if ($action === 'download') {
                header('Content-Type: text/plain; charset=utf-8');
                header('Content-Disposition: attachment; filename="autoexec.cfg"');
                echo $configText;
                exit;
            }
            $successMsg = 'Конфиг успешно сгенерирован на сервере (' . count($d['binds']) . ' бинд.).';
        } else {
            $errors = $validation['errors'];
        }
    } else {
        $defaultChosen = [];
        foreach ($binds as $b) {
            $defaultChosen[] = [
                'id'               => (int) $b['id'],
                'title'            => $b['title'],
                'command_template' => $b['command_template'],
                'key'              => $b['default_key'],
            ];
        }
        $configText = buildCs2AutoexecConfig($defaultChosen, $fpsMax, $includeEcho);
    }
} catch (Throwable $e) {
    error_log('[CS2 Generator Error] ' . $e->getMessage());
    $errors[] = 'Произошла внутренняя ошибка при работе с данными.';
}

require __DIR__ . '/views/layout_header.php';
require __DIR__ . '/views/visitor.php';
require __DIR__ . '/views/layout_footer.php';
