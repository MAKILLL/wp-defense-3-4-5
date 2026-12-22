const CATEGORY_NAMES = {
    movement: "Движение",
    weapons: "Оружие и гранаты",
    audio_ui: "Интерфейс и звук"
};

let mockBinds = [
    {
        id: 1,
        category: "movement",
        title: "Прыжок на колесико вниз",
        command: 'bind "{KEY}" "+jump"',
        defaultKey: "MWHEELDOWN",
        desc: "Удобный распрыг (bunnyhop) прокруткой колеса мыши",
        active: true
    },
    {
        id: 2,
        category: "weapons",
        title: "Быстрый выбор дымовой гранаты",
        command: 'bind "{KEY}" "slot8"',
        defaultKey: "X",
        desc: "Мгновенное доставание Smoke без перебора слотов",
        active: true
    },
    {
        id: 3,
        category: "weapons",
        title: "Быстрый сброс бомбы (C4)",
        command: 'bind "{KEY}" "use weapon_c4; drop"',
        defaultKey: "H",
        desc: "Выбрасывает C4 одним нажатием без переключения оружия",
        active: true
    },
    {
        id: 4,
        category: "audio_ui",
        title: "Увеличение громкости в клатче (вкл/выкл)",
        command: 'bind "{KEY}" "toggle volume 0.35 0.85"',
        defaultKey: "V",
        desc: "Повышает громкость шагов в ответственный момент раунда",
        active: true
    }
];

function renderVisitorBinds() {
    const container = document.getElementById("binds-list");
    container.innerHTML = "";
    mockBinds.filter((b) => b.active).forEach((b) => {
        const div = document.createElement("div");
        div.className = "bind-item";
        div.innerHTML = `
            <div class="bind-info">
                <input type="checkbox" class="bind-check" data-id="${b.id}" checked>
                <div>
                    <div class="bind-title">${escapeHtml(b.title)}</div>
                    <div class="bind-desc">${escapeHtml(b.desc)}</div>
                </div>
            </div>
            <div class="bind-key-box">
                <label>Клавиша CS2</label>
                <input type="text" class="bind-key-input" data-id="${b.id}" value="${escapeHtml(b.defaultKey)}">
            </div>
        `;
        container.appendChild(div);
    });
}

function generateConfigText() {
    const errBox = document.getElementById("gen-error");
    errBox.classList.add("hidden");

    const lines = ["// autoexec.cfg — сгенерировано в CS2 Bind & Config Generator", ""];
    const usedKeys = new Set();

    const checks = document.querySelectorAll(".bind-check");
    for (const chk of checks) {
        if (!chk.checked) continue;
        const id = parseInt(chk.dataset.id, 10);
        const bind = mockBinds.find((b) => b.id === id);
        const keyInput = document.querySelector(`.bind-key-input[data-id="${id}"]`);
        const key = (keyInput ? keyInput.value : "").trim().toUpperCase();

        if (!/^[A-Z0-9_]{1,12}$/.test(key)) {
            errBox.textContent = `Ошибка: недопустимая клавиша «${key}» для «${bind.title}».`;
            errBox.classList.remove("hidden");
            return false;
        }
        if (usedKeys.has(key)) {
            errBox.textContent = `Конфликт клавиш: клавиша «${key}» назначена дважды.`;
            errBox.classList.remove("hidden");
            return false;
        }
        usedKeys.add(key);
        lines.push(`// ${bind.title}`);
        lines.push(bind.command.replace("{KEY}", key));
    }

    const fps = parseInt(document.getElementById("cfg-fps").value, 10) || 0;
    if (fps > 0) {
        lines.push("", "// Ограничение FPS");
        lines.push(`fps_max ${fps}`);
    }
    if (document.getElementById("cfg-echo").checked) {
        lines.push("", 'echo "[BindMaster CS2] autoexec.cfg loaded!"');
    }
    lines.push("host_writeconfig");

    document.getElementById("cfg-output").value = lines.join("\n");
    return true;
}

document.getElementById("generator-form").addEventListener("submit", (e) => {
    e.preventDefault();
    generateConfigText();
});

document.getElementById("copy-btn").addEventListener("click", () => {
    const out = document.getElementById("cfg-output");
    out.select();
    if (navigator.clipboard) navigator.clipboard.writeText(out.value);
    const msg = document.getElementById("copy-msg");
    msg.textContent = "Конфиг скопирован в буфер обмена!";
    msg.classList.remove("hidden");
});

document.getElementById("download-btn").addEventListener("click", () => {
    const content = document.getElementById("cfg-output").value;
    const blob = new Blob([content], { type: "text/plain;charset=utf-8" });
    const a = document.createElement("a");
    a.href = URL.createObjectURL(blob);
    a.download = "autoexec.cfg";
    a.click();
});

// Вкладки
document.querySelectorAll(".tab-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
        document.querySelectorAll(".tab-btn").forEach((b) => b.classList.remove("active"));
        document.querySelectorAll(".tab-panel").forEach((p) => p.classList.remove("active"));
        btn.classList.add("active");
        document.getElementById("tab-" + btn.dataset.tab).classList.add("active");
    });
});

// Админ-таблица
function renderAdminTable() {
    const filter = document.getElementById("admin-filter").value;
    const tbody = document.getElementById("admin-binds-body");
    tbody.innerHTML = "";
    mockBinds
        .filter((b) => filter === "all" || b.category === filter)
        .forEach((b) => {
            const tr = document.createElement("tr");
            tr.innerHTML = `
                <td>#${b.id}</td>
                <td>${escapeHtml(b.title)}</td>
                <td>${CATEGORY_NAMES[b.category] || b.category}</td>
                <td><code>${escapeHtml(b.defaultKey)}</code></td>
                <td><code>${escapeHtml(b.command)}</code></td>
                <td><span class="badge ${b.active ? "badge-active" : "badge-inactive"}">${b.active ? "Активен" : "Скрыт"}</span></td>
                <td>
                    <button type="button" class="btn btn-sm btn-outline" onclick="toggleBind(${b.id})">${b.active ? "Скрыть" : "Включить"}</button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeBind(${b.id})">Удалить</button>
                </td>
            `;
            tbody.appendChild(tr);
        });
}

document.getElementById("admin-add-form").addEventListener("submit", (e) => {
    e.preventDefault();
    const msg = document.getElementById("admin-msg");
    const title = document.getElementById("add-title").value.trim();
    const cat = document.getElementById("add-cat").value;
    const key = document.getElementById("add-key").value.trim().toUpperCase();
    const cmd = document.getElementById("add-cmd").value.trim();

    if (title.length < 3 || !key || !cmd.includes("{KEY}")) {
        msg.className = "alert error";
        msg.textContent = "Укажите название, клавишу и шаблон команды с {KEY}.";
        return;
    }

    const newId = mockBinds.length ? Math.max(...mockBinds.map((b) => b.id)) + 1 : 1;
    mockBinds.push({ id: newId, category: cat, title, command: cmd, defaultKey: key, desc: "Добавлено администратором", active: true });
    msg.className = "alert success";
    msg.textContent = `Бинд «${title}» добавлен.`;
    renderAdminTable();
    renderVisitorBinds();
});

window.toggleBind = function (id) {
    const b = mockBinds.find((x) => x.id === id);
    if (b) { b.active = !b.active; renderAdminTable(); renderVisitorBinds(); }
};

window.removeBind = function (id) {
    mockBinds = mockBinds.filter((x) => x.id !== id);
    renderAdminTable();
    renderVisitorBinds();
};

document.getElementById("admin-filter").addEventListener("change", renderAdminTable);

function escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}

renderVisitorBinds();
generateConfigText();
renderAdminTable();

const params = new URLSearchParams(window.location.search);
if (params.get("tab") === "admin") {
    const btn = document.querySelector('.tab-btn[data-tab="admin"]');
    if (btn) btn.click();
}
