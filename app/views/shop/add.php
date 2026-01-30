<?php
$old = $old ?? [];
?>
<section class="home">
    <h1 class="page-title">Выставить товар</h1>

    <?php if (!empty($errors)): ?>
        <div class="home-card" style="background:#ffd1d1;border-color:#ff9f9f;margin-bottom:12px;">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="home-card">
        <form method="post" action="/shop/add" class="auth-form" id="shop-add-form">
            <input type="hidden" name="catalog_id" id="catalog_id" value="">

            <label class="auth-label">
                Название товара
                <input type="text"
                       name="name"
                       class="auth-input"
                       id="item_name_input"
                       autocomplete="off"
                       required
                       value="<?= htmlspecialchars($old['name'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                <div id="item_suggestions" class="suggestions-box" style="display:none;"></div>
            </label>

            <label class="auth-label">
                Количество
                <input type="number" name="quantity" class="auth-input" min="1" required
                       value="<?= htmlspecialchars((string)($old['quantity'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
            </label>

            <label class="auth-label">
                Цена за 1 шт
                <input type="number" step="0.01" min="0.01" name="unit_price" class="auth-input" required
                       value="<?= htmlspecialchars((string)($old['unit_price'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
            </label>

            <button type="submit" class="auth-button">Добавить</button>
        </form>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input       = document.getElementById('item_name_input');
    const box         = document.getElementById('item_suggestions');
    const catalogIdEl = document.getElementById('catalog_id');

    let timer = null;

    function clearSuggestions() {
        box.innerHTML = '';
        box.style.display = 'none';
    }

    function setName(name, id) {
        input.value = name;
        catalogIdEl.value = id || '';
        clearSuggestions();
    }

    input.addEventListener('input', function () {
        const q = input.value.trim();
        catalogIdEl.value = ''; // если изменили вручную – забываем старый id

        if (timer) {
            clearTimeout(timer);
        }
        if (q.length < 2) {
            clearSuggestions();
            return;
        }

        timer = setTimeout(function () {
            fetch('/shop/autocomplete?q=' + encodeURIComponent(q))
                .then(r => r.json())
                .then(data => {
                    if (!Array.isArray(data) || data.length === 0) {
                        clearSuggestions();
                        return;
                    }

                    box.innerHTML = '';
                    data.forEach(item => {
                        const div = document.createElement('div');
                        div.className = 'suggestion-item';
                        div.textContent = item.name;
                        div.addEventListener('click', () => setName(item.name, item.id));
                        box.appendChild(div);
                    });
                    box.style.display = 'block';
                })
                .catch(() => clearSuggestions());
        }, 250);
    });

    // скрывать подсказки при клике вне
    document.addEventListener('click', function (e) {
        if (!box.contains(e.target) && e.target !== input) {
            clearSuggestions();
        }
    });
});
</script>
