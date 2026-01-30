<?php
use App\Config;

$baseUrl  = Config::baseUrl();
$isActive = (int)($settings['is_active'] ?? 0) === 1;
$allowReg = (int)($settings['allow_registration'] ?? 1) === 1;

function h($s) { return htmlspecialchars((string)$s); }
?>

<link rel="stylesheet" href="<?= $baseUrl ?>assets/css/roulette.css?v=3">

<div class="ra-wrap">
  <div class="ra-row" style="justify-content:space-between">
    <div>
      <h1 class="ra-h1">⚙️ Админка рулетки</h1>
      <div class="ra-row" style="gap:8px">
        <span class="ra-pill <?= $isActive ? 'green' : 'red' ?>"><?= $isActive ? 'Рулетка открыта' : 'Рулетка закрыта' ?></span>
        <span class="ra-pill <?= $allowReg ? 'green' : 'red' ?>"><?= $allowReg ? 'Регистрация открыта' : 'Регистрация закрыта' ?></span>
      </div>
    </div>
    <div class="ra-row">
      <a class="ra-btn" href="<?= $baseUrl ?>roulette">← На рулетку</a>
    </div>
  </div>

  <div class="ra-section">
    <h2>Настройки</h2>
    <form method="post" action="<?= $baseUrl ?>roulette/admin/settings" class="ra-row">
      <label class="ra-row" style="gap:8px">
        <input type="checkbox" name="is_active" <?= $isActive ? 'checked' : '' ?>>
        <span>Открыть рулетку (дать возможность крутить)</span>
      </label>
      <label class="ra-row" style="gap:8px">
        <input type="checkbox" name="allow_registration" <?= $allowReg ? 'checked' : '' ?>>
        <span>Открыть регистрацию</span>
      </label>
      <button class="ra-btn primary" type="submit">💾 Сохранить</button>
    </form>
    <div class="ra-help">Важно: игроки смогут крутить только если <b>рулетка открыта</b>, пользователь <b>подтверждён</b> и ему <b>назначены</b> призы на 3 спина.</div>
  </div>

  <div class="ra-section">
    <h2>Призы</h2>
    <div class="ra-help ra-muted">Создай призы здесь. Ограниченные — с лимитом. Неограниченный (например «1000 голды») просто без галочки «ограничен».</div>

    <div style="margin-top:10px" class="ra-grid">
      <form method="post" action="<?= $baseUrl ?>roulette/admin/prize/add" class="ra-row" style="align-items:flex-end">
        <div style="flex:1;min-width:220px">
          <div class="ra-muted" style="font-size:12px;margin-bottom:6px">Название</div>
          <input class="ra-in" name="title" placeholder="Например: 1000 голды" required>
        </div>
        <div style="flex:1;min-width:220px">
          <div class="ra-muted" style="font-size:12px;margin-bottom:6px">Описание</div>
          <input class="ra-in" name="description" placeholder="Короткое пояснение">
        </div>
        <div style="flex:1;min-width:220px">
          <div class="ra-muted" style="font-size:12px;margin-bottom:6px">Картинка (путь)</div>
          <input class="ra-in" name="image_path" placeholder="images/shop/... или assets/...">
        </div>
        <div class="ra-row" style="gap:10px">
          <label class="ra-row" style="gap:8px">
            <input type="checkbox" name="is_limited">
            <span>Ограничен</span>
          </label>
          <input class="ra-in" style="width:110px" name="limit_total" type="number" min="1" placeholder="лимит">
          <button class="ra-btn primary" type="submit">➕ Добавить</button>
        </div>
      </form>

      <?php if (empty($prizes)): ?>
        <div class="ra-muted">Призов пока нет.</div>
      <?php else: ?>
        <table class="ra-table" style="margin-top:10px">
          <thead>
          <tr>
            <th>ID</th>
            <th>Приз</th>
            <th>Ограничение</th>
            <th>Действия</th>
          </tr>
          </thead>
          <tbody>
          <?php foreach ($prizes as $p): ?>
            <tr>
              <td style="white-space:nowrap">#<?= (int)$p['id'] ?></td>
              <td>
                <form method="post" action="<?= $baseUrl ?>roulette/admin/prize/update" class="ra-grid" style="gap:8px">
                  <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                  <input class="ra-in" name="title" value="<?= h($p['title']) ?>" required>
                  <input class="ra-in" name="description" value="<?= h($p['description']) ?>">
                  <input class="ra-in" name="image_path" value="<?= h($p['image_path']) ?>" placeholder="путь">
                  <div class="ra-row" style="gap:10px">
                    <label class="ra-row" style="gap:8px">
                      <input type="checkbox" name="is_limited" <?= ((int)$p['is_limited'] === 1) ? 'checked' : '' ?>>
                      <span>Ограничен</span>
                    </label>
                    <input class="ra-in" style="width:110px" name="limit_total" type="number" min="1" value="<?= (int)($p['limit_total'] ?? 0) ?>" placeholder="лимит">
                    <button class="ra-btn" type="submit">💾</button>
                  </div>
                </form>
              </td>
              <td>
                <?php if ((int)$p['is_limited'] === 1): ?>
                  <span class="ra-pill red">лимит: <?= (int)$p['limit_total'] ?></span>
                <?php else: ?>
                  <span class="ra-pill green">без лимита</span>
                <?php endif; ?>
              </td>
              <td style="white-space:nowrap">
                <form method="post" action="<?= $baseUrl ?>roulette/admin/prize/delete" onsubmit="return confirm('Удалить приз? (Если он уже назначен, удалить не получится)')">
                  <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                  <button class="ra-btn danger" type="submit">🗑</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>

  <div class="ra-section">
    <h2>Участники и назначения</h2>
    <div class="ra-help ra-muted">Игрок регистрируется → появляется здесь → ты назначаешь 3 приза (и автоматически подтверждаешь). Полученные спины фиксируются и становятся «залоченными».</div>

    <?php if (empty($participants)): ?>
      <div class="ra-muted">Пока никто не зарегистрировался.</div>
    <?php else: ?>
      <table class="ra-table" style="margin-top:10px">
        <thead>
        <tr>
          <th>Игрок</th>
          <th>Статус</th>
          <th>Круток</th>
          <th>Сброс / крутки</th>
          <th>Назначить 3 приза</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($participants as $u):
          $uid = (int)$u['user_id'];
          $ap  = (int)($u['is_approved'] ?? 0) === 1;
          $sp  = (int)($u['spins_left'] ?? 0);
        ?>
          <tr>
            <td>
              <div style="font-weight:900"><?= h($u['nickname'] ?: ('user#'.$uid)) ?></div>
              <div class="ra-muted" style="font-size:13px">Ingame: <?= h($u['ingame_nick'] ?: '-') ?></div>
            </td>
            <td>
              <span class="ra-pill <?= $ap ? 'green' : 'red' ?>"><?= $ap ? 'подтверждён' : 'ожидает' ?></span>
              <?php if (!$ap): ?>
                <form method="post" action="<?= $baseUrl ?>roulette/admin/participant/approve" style="margin-top:8px">
                  <input type="hidden" name="user_id" value="<?= $uid ?>">
                  <button class="ra-btn" type="submit">✅ Подтвердить</button>
                </form>
              <?php endif; ?>
            </td>
            <td><span class="ra-pill"><?= $sp ?></span></td>
            <td>
              <form method="post" action="<?= $baseUrl ?>roulette/admin/participant/reset" class="ra-grid" style="gap:8px">
                <input type="hidden" name="user_id" value="<?= $uid ?>">

                <div class="ra-row" style="gap:8px;flex-wrap:wrap">
                  <div style="width:120px">
                    <input class="ra-in" name="spins_left" type="number" min="0" value="<?= $sp ?>" required>
                    <div class="ra-help">сколько круток</div>
                  </div>

                  <label class="ra-row" style="gap:8px">
                    <input type="checkbox" name="clear_wins" checked>
                    <span>Удалить выигрыши</span>
                  </label>

                  <label class="ra-row" style="gap:8px">
                    <input type="checkbox" name="unlock_assigned" checked>
                    <span>Снять “получено”</span>
                  </label>
                </div>

                <div class="ra-row" style="justify-content:flex-start">
                  <button class="ra-btn danger" type="submit"
                          onclick="return confirm('Сбросить выигрыши и выставить крутки пользователю?')">
                    ♻️ Сбросить
                  </button>
                </div>
              </form>
            </td>
            <td>
              <form method="post" action="<?= $baseUrl ?>roulette/admin/assign" class="ra-grid" style="gap:8px">
                <input type="hidden" name="user_id" value="<?= $uid ?>">

                <?php for ($i=1;$i<=3;$i++):
                  $ar = $assignedMap[$uid][$i] ?? null;
                  $locked = $ar && (int)($ar['is_received'] ?? 0) === 1;
                  $currentPrizeId = $ar ? (int)$ar['prize_id'] : 0;
                ?>
                  <div class="ra-row" style="gap:10px">
                    <div style="width:70px" class="ra-muted">Спин <?= $i ?></div>
                    <select class="ra-in" name="spin_<?= $i ?>" <?= $locked ? 'disabled' : '' ?> required>
                      <option value="" disabled <?= $currentPrizeId ? '' : 'selected' ?>>— выбери приз —</option>
                      <?php foreach ($prizes as $p): $pid=(int)$p['id']; ?>
                        <option value="<?= $pid ?>" <?= ($pid===$currentPrizeId) ? 'selected' : '' ?>>#<?= $pid ?> — <?= h($p['title']) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <?php if ($locked): ?>
                      <span class="ra-pill green">получено</span>
                    <?php elseif ($ar): ?>
                      <span class="ra-pill">назначено</span>
                    <?php else: ?>
                      <span class="ra-pill red">нет</span>
                    <?php endif; ?>
                  </div>
                <?php endfor; ?>

                <div class="ra-row" style="justify-content:flex-end">
                  <button class="ra-btn primary" type="submit">🎯 Назначить</button>
                </div>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>
