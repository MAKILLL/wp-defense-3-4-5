# Защита практических работ № 3, 4, 5 (WordPress / PHP)

Репозиторий со всеми отчётами, исходным кодом, дампами БД и шпаргалками для быстрой подготовки к защите.

## Быстрый старт (что открыть перед защитой)
* ⚡ **[БЛИЦ-ВОПРОСЫ по всем трём работам (прочитать за 3 минуты)](./БЛИЦ_ВОПРОСЫ_ПЕРЕД_ЗАЩИТОЙ.md)**
* 📘 **[Шпаргалка к Практике 3 — Классические и дочерние темы](./Шпаргалка_Практика_3.md)**
* 📗 **[Шпаргалка к Практике 4 — Работа с хуками (Actions & Filters)](./Шпаргалка_Практика_4.md)**
* 📙 **[Шпаргалка к Практике 5 — Проектирование и PHP-прототип плагина](./Шпаргалка_Практика_5.md)**

---

## Содержимое папок

### 1. [`Practice_3_Classic_Theme/`](./Practice_3_Classic_Theme/)
* Отчёт: `Практика3_WordPress.docx` и `Практика3_WordPress.pdf`
* Исходники:
  * `src/task1_custom-classic-theme/` — базовая классическая тема с нуля
  * `src/task1_twentytwentyone-child/` — дочерняя тема для Twenty Twenty-One
  * `src/task2_html-template/` — исходная статическая HTML/CSS/JS вёрстка
  * `src/task2_gameclub-theme/` — портированная классическая тема WordPress (и архив `gameclub-theme.zip`)
* База данных: `Практика3_GameClub_Respawn_database.sql`

### 2. [`Practice_4_Hooks/`](./Practice_4_Hooks/)
* Отчёт: `Практика4_WordPress.docx` и `Практика4_WordPress.pdf`
* Исходники темы с хуками: `src_theme_hooks/` (главные файлы: `inc/hooks.php`, `inc/post-insights.php`, `header.php`, `footer.php`, `archive.php`, `single.php`, `functions.php`)
* Архив: `Скрипты_Практика4.zip`
* База данных: `Практика4_GameClub_Respawn_database.sql`

### 3. [`Practice_5_Plugin_Prototype/`](./Practice_5_Plugin_Prototype/)
* Отчёт: `Практика5_WordPress.docx`
* Исходники (`src/`):
  * `task1-static-ui/` — статический HTML/CSS/JS-макет (экран посетителя + экран администратора)
  * `task2-php-prototype/` — автономный PHP + MySQL (PDO) прототип генератора биндов CS2 (`sql/schema.sql`, `config/db.php`, `src/generator.php`, `src/validator.php`, `src/repository.php`, `index.php`, `admin.php`)
* Архив: `Практика5_Прототип_плагина.zip`
