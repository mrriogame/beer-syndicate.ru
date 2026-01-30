<?php
// app/views/profile/wall_edit.php
// Ожидается: $post
?>
<section class="home-card">
    <h2>Редактирование поста</h2>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($_SESSION['flash_error']) ?>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <style>
        .wall-editor {
            width: 100%;
            min-height: 120px;
            padding: 8px;
            border-radius: 4px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(0, 0, 0, 0.15);
            box-sizing: border-box;
            overflow-y: auto;
        }
        .wall-toolbar {
            display: flex;
            gap: 6px;
            margin-bottom: 6px;
        }
        .wall-toolbar button {
            padding: 2px 8px;
            font-size: 0.9rem;
            cursor: pointer;
        }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const editor  = document.getElementById('edit_wall_editor');
        const hidden  = document.getElementById('edit_wall_text');
        const form    = document.getElementById('edit_wall_form');

        if (form && editor && hidden) {
            form.addEventListener('submit', function () {
                hidden.value = editor.innerHTML.trim();
            });
        }

        function bindBtn(id, command) {
            const btn = document.getElementById(id);
            if (!btn) return;
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                document.execCommand(command, false, null);
                editor.focus();
            });
        }

        bindBtn('edit-btn-bold', 'bold');
        bindBtn('edit-btn-italic', 'italic');
        bindBtn('edit-btn-underline', 'underline');
        bindBtn('edit-btn-strike', 'strikeThrough');

        const linkBtn = document.getElementById('edit-btn-link');
        if (linkBtn) {
            linkBtn.addEventListener('click', function (e) {
                e.preventDefault();
                const url = prompt('Введите ссылку (http://...)');
                if (url) {
                    document.execCommand('createLink', false, url);
                    editor.focus();
                }
            });
        }
    });
    </script>

    <form id="edit_wall_form" action="/wall/<?= (int)$post['id'] ?>/edit" method="post">
        <?= \App\Core\Csrf::field() ?>
        <div class="wall-toolbar">
            <button id="edit-btn-bold" type="button"><b>B</b></button>
            <button id="edit-btn-italic" type="button"><i>I</i></button>
            <button id="edit-btn-underline" type="button"><u>U</u></button>
            <button id="edit-btn-strike" type="button"><s>S</s></button>
            <button id="edit-btn-link" type="button">🔗</button>
            <span style="margin-left: auto; font-size: 0.85rem; opacity: 0.8;">
                Ctrl+B / Ctrl+I / Ctrl+U
            </span>
        </div>

        <div id="edit_wall_editor" class="wall-editor" contenteditable="true">
            <?= \App\Core\HtmlSanitizer::sanitize($post['text']) ?>
        </div>
        <textarea id="edit_wall_text" name="text" hidden></textarea>

        <button type="submit" class="auth-button" style="margin-top: 10px;">
            Сохранить
        </button>
        <a href="/profile/<?= (int)$post['user_id'] ?>#wall"
           class="auth-button"
           style="margin-top: 10px; margin-left: 10px;">
            Отмена
        </a>
    </form>
</section>
