<?php
declare(strict_types=1);
/** @var array $binds */
/** @var array $selectedIds */
/** @var array $submittedKeys */
/** @var int $fpsMax */
/** @var bool $includeEcho */
/** @var string $configText */
/** @var array $errors */
/** @var string|null $successMsg */
?>
<div class="grid-2">
    <div class="card">
        <h2>1. Настройка биндов CS2</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert error" style="margin-bottom: 12px;">
                <?php foreach ($errors as $err): ?>
                    <div><?= e($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($successMsg !== null): ?>
            <div class="alert success" style="margin-bottom: 12px;"><?= e($successMsg) ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php" novalidate>
            <div class="binds-list">
                <?php foreach ($binds as $b): ?>
                    <?php
                        $id = (int) $b['id'];
                        $checked = in_array($id, $selectedIds, true);
                        $keyVal = $submittedKeys[$id] ?? $b['default_key'];
                    ?>
                    <div class="bind-item">
                        <div class="bind-info">
                            <input type="checkbox" name="selected_binds[]" value="<?= $id ?>" <?= $checked ? 'checked' : '' ?>>
                            <div>
                                <div class="bind-title"><?= e($b['title']) ?></div>
                                <div class="bind-desc"><?= e($b['description']) ?></div>
                            </div>
                        </div>
                        <div class="bind-key-box">
                            <label>Клавиша CS2</label>
                            <input type="text" name="keys[<?= $id ?>]" value="<?= e((string) $keyVal) ?>">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="form-row" style="margin-top: 14px;">
                <div class="form-group">
                    <label for="cfg-fps">Ограничение FPS (fps_max)</label>
                    <input type="number" id="cfg-fps" name="fps_max" min="0" max="999" value="<?= (int) $fpsMax ?>">
                </div>
                <div class="form-group checkbox-wrap">
                    <label class="checkbox-label">
                        <input type="checkbox" name="include_echo" value="1" <?= $includeEcho ? 'checked' : '' ?>>
                        Добавить echo в консоль
                    </label>
                </div>
            </div>

            <div class="btn-row">
                <button type="submit" name="action" value="generate" class="btn btn-primary">Сгенерировать (PHP)</button>
                <button type="submit" name="action" value="download" class="btn btn-success">Скачать autoexec.cfg</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>2. Готовый конфиг</h2>
        <p class="hint">Скопируйте команды в консоль CS2 или скачайте файл <code>autoexec.cfg</code>.</p>
        <textarea id="cfg-output" class="code-output" rows="16" readonly><?= e($configText) ?></textarea>
        <button type="button" class="btn btn-outline" style="margin-top: 12px;" onclick="copyConfigText()">
            Скопировать в буфер обмена
        </button>
        <div id="copy-note" class="alert success hidden">Скопировано!</div>
    </div>
</div>

<script>
function copyConfigText() {
    var el = document.getElementById('cfg-output');
    el.select();
    if (navigator.clipboard) navigator.clipboard.writeText(el.value);
    document.getElementById('copy-note').classList.remove('hidden');
}
</script>
