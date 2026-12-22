<?php
declare(strict_types=1);

/**
 * Возвращает белый список допустимых клавиш CS2.
 */
function getAllowedCs2Keys(): array
{
    $keys = array_merge(
        range('A', 'Z'),
        array_map('strval', range(0, 9)),
        ['F1','F2','F3','F4','F5','F6','F7','F8','F9','F10','F11','F12'],
        ['SPACE','MWHEELDOWN','MWHEELUP','MOUSE1','MOUSE2','MOUSE3','MOUSE4','MOUSE5'],
        ['SHIFT','RSHIFT','CTRL','RCTRL','ALT','RALT','TAB','CAPSLOCK','ENTER','BACKSPACE']
    );
    return $keys;
}

/**
 * Серверная валидация пользовательских настроек генератора конфига.
 */
function validateGeneratorInput(array $post, array $activeBinds): array
{
    $errors = [];
    $selectedIds = $post['selected_binds'] ?? [];
    if (!is_array($selectedIds) || count($selectedIds) === 0) {
        $errors[] = 'Выберите хотя бы один бинд для генерации конфига.';
    }

    $bindsById = [];
    foreach ($activeBinds as $b) {
        $bindsById[(int) $b['id']] = $b;
    }

    $allowedKeys = getAllowedCs2Keys();
    $submittedKeys = is_array($post['keys'] ?? null) ? $post['keys'] : [];
    $chosenBinds = [];
    $usedKeys = [];

    if (is_array($selectedIds)) {
        foreach ($selectedIds as $rawId) {
            $id = (int) $rawId;
            if (!isset($bindsById[$id])) {
                $errors[] = 'Указан несуществующий бинд.';
                continue;
            }
            $bind = $bindsById[$id];
            $key = strtoupper(trim((string) ($submittedKeys[$id] ?? $bind['default_key'])));

            if (!in_array($key, $allowedKeys, true)) {
                $errors[] = "Недопустимая клавиша «{$key}» для бинда «{$bind['title']}».";
                continue;
            }
            if (isset($usedKeys[$key])) {
                $errors[] = "Конфликт клавиш: «{$key}» назначена сразу на несколько биндов.";
                continue;
            }

            $usedKeys[$key] = true;
            $chosenBinds[] = [
                'id'               => $id,
                'title'            => $bind['title'],
                'command_template' => $bind['command_template'],
                'key'              => $key,
            ];
        }
    }

    $fpsMax = filter_var($post['fps_max'] ?? 0, FILTER_VALIDATE_INT);
    if ($fpsMax === false || $fpsMax < 0 || $fpsMax > 999) {
        $errors[] = 'Значение fps_max должно быть целым числом от 0 до 999.';
    }

    $includeEcho = !empty($post['include_echo']);

    return [
        'valid'  => count($errors) === 0,
        'errors' => $errors,
        'data'   => [
            'binds'        => $chosenBinds,
            'fps_max'      => (int) $fpsMax,
            'include_echo' => $includeEcho,
        ],
    ];
}

/**
 * Серверная валидация формы добавления нового бинда администратором.
 */
function validateAdminBindInput(array $post, array $allowedCategoryIds): array
{
    $errors = [];

    $categoryId = filter_var($post['category_id'] ?? 0, FILTER_VALIDATE_INT);
    if ($categoryId === false || !in_array((int) $categoryId, $allowedCategoryIds, true)) {
        $errors[] = 'Выберите корректную категорию бинда.';
    }

    $title = trim((string) ($post['title'] ?? ''));
    if (mb_strlen($title) < 3 || mb_strlen($title) > 120) {
        $errors[] = 'Название бинда должно содержать от 3 до 120 символов.';
    }

    $defaultKey = strtoupper(trim((string) ($post['default_key'] ?? '')));
    if (!in_array($defaultKey, getAllowedCs2Keys(), true)) {
        $errors[] = 'Укажите допустимую клавишу CS2 (например: C, X, SPACE, MWHEELDOWN).';
    }

    $template = trim((string) ($post['command_template'] ?? ''));
    if (mb_strlen($template) < 5 || mb_strlen($template) > 255 || strpos($template, '{KEY}') === false) {
        $errors[] = 'Шаблон команды должен содержать от 5 до 255 символов и включать {KEY}.';
    }

    $desc = trim((string) ($post['description'] ?? ''));
    if (mb_strlen($desc) > 255) {
        $errors[] = 'Описание не должно превышать 255 символов.';
    }

    return [
        'valid'  => count($errors) === 0,
        'errors' => $errors,
        'data'   => [
            'category_id'      => (int) $categoryId,
            'title'            => $title,
            'default_key'      => $defaultKey,
            'command_template' => $template,
            'description'      => $desc,
        ],
    ];
}
