<?php
declare(strict_types=1);

/**
 * Безопасное экранирование пользовательских данных для вывода в HTML.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
