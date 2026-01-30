<?php
// app/views/profile/wall.php
// Ожидаются: $user, $posts, $commentsByPost, $isOwner
?>

<style>
    .wall-form {
        margin-bottom: 20px;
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

    .wall-editor:focus {
        outline: 1px solid rgba(255, 255, 255, 0.4);
    }

    .wall-post {
        margin-bottom: 20px;
    }

    .wall-post__header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 4px;
        font-size: 0.9rem;
        opacity: 0.9;
    }

    .wall-post__body {
        margin-bottom: 6px;
    }

    .wall-post__footer {
        display: flex;
        gap: 12px;
        align-items: center;
        font-size: 0.9rem;
        margin-bottom: 6px;
        flex-wrap: wrap;
    }

    .wall-post__comments {
        margin-left: 10px;
        border-left: 2px solid rgba(255, 255, 255, 0.1);
        padding-left: 10px;
    }

    .comment {
        margin-bottom: 8px;
    }

    .comment__header {
        display: flex;
        justify-content: space-between;
        font-size: 0.85rem;
        opacity: 0.9;
        margin-bottom: 2px;
    }

    .comment__body {
        font-size: 0.95rem;
    }

    .comment-form textarea {
        width: 100%;
        box-sizing: border-box;
        resize: vertical;
        min-height: 60px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const editor  = document.getElementById('wall_editor');
    const hidden  = document.getElementById('wall_text');
    const form    = document.getElementById('wall_form');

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

    bindBtn('btn-bold', 'bold');
    bindBtn('btn-italic', 'italic');
    bindBtn('btn-underline', 'underline');
    bindBtn('btn-strike', 'strikeThrough');

    const linkBtn = document.getElementById('btn-link');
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

<hr id="wall">

<h2>Стена</h2>

<?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($_SESSION['flash_error']) ?>
    </div>
    <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($_SESSION['flash_success']) ?>
    </div>
    <?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>

<?php if (!empty($isOwner)): ?>
    <form id="wall_form" action="/wall/add" method="post" class="wall-form">
        <?= \App\Core\Csrf::field() ?>
        <div class="wall-toolbar">
            <button id="btn-bold" type="button"><b>B</b></button>
            <button id="btn-italic" type="button"><i>I</i></button>
            <button id="btn-underline" type="button"><u>U</u></button>
            <button id="btn-strike" type="button"><s>S</s></button>
            <button id="btn-link" type="button">🔗</button>
            <span style="margin-left: auto; font-size: 0.85rem; opacity: 0.8;">
                Ctrl+B / Ctrl+I / Ctrl+U
            </span>
        </div>

        <div id="wall_editor" class="wall-editor" contenteditable="true"></div>
        <textarea id="wall_text" name="text" hidden></textarea>

        <button type="submit" class="auth-button" style="margin-top: 10px;">
            Опубликовать –1 🍺
        </button>
    </form>
<?php else: ?>
    <p>Писать на этой стене может только владелец профиля.</p>
<?php endif; ?>

<hr>

<?php if (empty($posts)): ?>
    <p>На этой стене пока нет постов.</p>
<?php else: ?>
    <?php foreach ($posts as $post): ?>
        <?php
            $postOwnerId = (int)$post['user_id'];
            $currentUserId = !empty($_SESSION['user']) ? (int)$_SESSION['user']['id'] : null;
            $canLike = !empty($currentUserId) && $currentUserId !== $postOwnerId;
            $isPostOwner = !empty($isOwner) && $postOwnerId === (int)$user['id'];
        ?>
        <div class="wall-post">
            <div class="wall-post__header">
                <strong><?= htmlspecialchars($post['author_nick']) ?></strong>
                <span class="date"><?= htmlspecialchars($post['created_at']) ?></span>
            </div>

            <div class="wall-post__body">
                <?php if (trim((string)$post['text']) !== ''): ?>
                    <div class="wall-post__text">
                        <?= \App\Core\HtmlSanitizer::sanitize($post['text']) ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="wall-post__footer">
                <span>Лайков: <?= (int)$post['likes_count'] ?></span>
                <span>Комментариев: <?= (int)$post['comments_count'] ?></span>

                <?php if (!empty($_SESSION['user'])): ?>
                    <?php if ($canLike): ?>
                        <form action="/wall/<?= (int)$post['id'] ?>/like" method="post" style="display:inline;">
                            <?= \App\Core\Csrf::field() ?>
                            <button type="submit" class="auth-button" style="padding: 2px 8px; font-size: 0.85rem;">
                                👍 +2 🍺 автору
                            </button>
                        </form>
                    <?php else: ?>
                        <span style="font-size: 0.85rem; opacity: 0.7;">Нельзя лайкать свои посты</span>
                    <?php endif; ?>
                <?php else: ?>
                    <span>Войдите, чтобы ставить лайки.</span>
                <?php endif; ?>

                <?php if ($isPostOwner): ?>
                    <a href="/wall/<?= (int)$post['id'] ?>/edit"
                       class="auth-button"
                       style="padding: 2px 8px; font-size: 0.85rem;">
                        Редактировать
                    </a>

                    <form action="/wall/<?= (int)$post['id'] ?>/delete"
                          method="post"
                          style="display:inline;"
                          onsubmit="return confirm('Удалить этот пост?');">
                        <?= \App\Core\Csrf::field() ?>
                        <button type="submit"
                                class="auth-button"
                                style="padding: 2px 8px; font-size: 0.85rem; background:#8b1f1f;">
                            Удалить
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <div class="wall-post__comments">
                <?php if (!empty($commentsByPost[$post['id']])): ?>
                    <?php foreach ($commentsByPost[$post['id']] as $comment): ?>
                        <div class="comment">
                            <div class="comment__header">
                                <strong><?= htmlspecialchars($comment['author_nick']) ?></strong>
                                <span class="date"><?= htmlspecialchars($comment['created_at']) ?></span>
                            </div>
                            <div class="comment__body">
                                <?= nl2br(htmlspecialchars($comment['text'])) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (!empty($_SESSION['user'])): ?>
                    <form action="/wall/<?= (int)$post['id'] ?>" method="post" class="comment-form">
                        <?= \App\Core\Csrf::field() ?>
                        <textarea name="text" placeholder="Написать комментарий"></textarea>
                        <button type="submit" class="auth-button" style="margin-top: 5px; padding: 2px 10px; font-size: 0.85rem;">
                            Отправить
                        </button>
                    </form>
                <?php else: ?>
                    <p>Войдите, чтобы комментировать.</p>
                <?php endif; ?>
            </div>
        </div>

        <hr>
    <?php endforeach; ?>
<?php endif; ?>
