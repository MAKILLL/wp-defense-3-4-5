<?php
declare(strict_types=1);
/** @var array $categories */
/** @var array $binds */
/** @var string $catFilter */
/** @var array $formInput */
/** @var array $adminErrors */
/** @var string|null $adminMessage */
?>
<div class="grid-admin">
    <div class="card">
        <h2>Добавить бинд в базу</h2>

        <?php if (!empty($adminErrors)): ?>
            <div class="alert error" style="margin-bottom: 12px;">
                <?php foreach ($adminErrors as $err): ?>
                    <div><?= e($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="admin.php?category=<?= e($catFilter) ?>" novalidate>
            <input type="hidden" name="action" value="add">

            <div class="form-group">
                <label for="add-title">Название бинда *</label>
                <input type="text" id="add-title" name="title" placeholder="Например: Очистка чата" value="<?= e($formInput['title']) ?>">
            </div>

            <div class="form-group">
                <label for="add-cat">Категория</label>
                <select id="add-cat" name="category_id">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= (int) $formInput['category_id'] === (int) $cat['id'] ? 'selected' : '' ?>>
                            <?= e($cat['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="add-key">Клавиша по умолчанию *</label>
                <input type="text" id="add-key" name="default_key" placeholder="Например: C или MWHEELDOWN" value="<?= e($formInput['default_key']) ?>">
            </div>

            <div class="form-group">
                <label for="add-cmd">Шаблон команды ({KEY}) *</label>
                <input type="text" id="add-cmd" name="command_template" placeholder='bind "{KEY}" "slot7"' value="<?= e($formInput['command_template']) ?>">
            </div>

            <div class="form-group">
                <label for="add-desc">Краткое описание</label>
                <input type="text" id="add-desc" name="description" placeholder="Назначение команды" value="<?= e($formInput['description']) ?>">
            </div>

            <button type="submit" class="btn btn-primary">Сохранить в MySQL</button>
        </form>
    </div>

    <div class="card">
        <div class="admin-toolbar">
            <h2>Справочник биндов (БД MySQL)</h2>
            <form method="GET" action="admin.php" class="filter-group">
                <label for="admin-filter">Категория:</label>
                <select id="admin-filter" name="category" onchange="this.form.submit()">
                    <option value="all" <?= $catFilter === 'all' ? 'selected' : '' ?>>Все категории</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= e($cat['slug']) ?>" <?= $catFilter === $cat['slug'] ? 'selected' : '' ?>>
                            <?= e($cat['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <?php if ($adminMessage !== null): ?>
            <div class="alert success" style="margin-bottom: 12px;"><?= e($adminMessage) ?></div>
        <?php endif; ?>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Категория</th>
                        <th>Клавиша</th>
                        <th>Шаблон команды</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($binds)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; color: #64748b;">Бинды не найдены.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($binds as $row): ?>
                            <tr>
                                <td>#<?= (int) $row['id'] ?></td>
                                <td><?= e($row['title']) ?></td>
                                <td><?= e($row['category_title']) ?></td>
                                <td><code><?= e($row['default_key']) ?></code></td>
                                <td><code><?= e($row['command_template']) ?></code></td>
                                <td>
                                    <span class="badge <?= (int) $row['is_active'] === 1 ? 'badge-active' : 'badge-inactive' ?>">
                                        <?= (int) $row['is_active'] === 1 ? 'Активен' : 'Скрыт' ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="admin.php?category=<?= e($catFilter) ?>" class="inline-form">
                                        <input type="hidden" name="bind_id" value="<?= (int) $row['id'] ?>">
                                        <button type="submit" name="action" value="toggle" class="btn btn-sm btn-outline">
                                            <?= (int) $row['is_active'] === 1 ? 'Скрыть' : 'Включить' ?>
                                        </button>
                                        <button type="submit" name="action" value="delete" class="btn btn-sm btn-danger">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
