<?php
declare(strict_types=1);

/**
 * Чистая бизнес-логика формирования текста файла autoexec.cfg для CS2.
 * Не зависит от HTTP, HTML и базы данных — готова к переносу в WordPress без изменений.
 */
function buildCs2AutoexecConfig(array $chosenBinds, int $fpsMax = 0, bool $includeEcho = true): string
{
    $lines = [
        '// autoexec.cfg — сгенерировано в CS2 Bind & Config Generator',
        '// Поместите файл в папку: game/csgo/cfg/autoexec.cfg',
        '',
    ];

    foreach ($chosenBinds as $item) {
        $lines[] = '// ' . $item['title'];
        $lines[] = str_replace('{KEY}', $item['key'], $item['command_template']);
    }

    if ($fpsMax > 0) {
        $lines[] = '';
        $lines[] = '// Ограничение частоты кадров';
        $lines[] = 'fps_max ' . $fpsMax;
    }

    if ($includeEcho) {
        $lines[] = '';
        $lines[] = 'echo "[BindMaster CS2] autoexec.cfg loaded!"';
    }

    $lines[] = 'host_writeconfig';

    return implode("\n", $lines);
}
