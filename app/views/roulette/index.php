<?php
use App\Config;

$isActive = (int)($settings['is_active'] ?? 0) === 1;
$allowReg = (int)($settings['allow_registration'] ?? 1) === 1;

$registered = (bool)$participant;
$approved = $registered && (int)($participant['is_approved'] ?? 0) === 1;
$spinsLeft = $registered ? (int)($participant['spins_left'] ?? 0) : 0;

$baseUrl = Config::baseUrl();

// JSON для JS (картинки + названия призов для визуальной ленты)
$prizeList = [];
foreach (($prizes ?? []) as $p) {
    $prizeList[] = [
        'id' => (int)$p['id'],
        'title' => (string)$p['title'],
        'image' => !empty($p['image_path']) ? ($baseUrl . ltrim((string)$p['image_path'], '/')) : null,
    ];
}
$prizeListJson = json_encode($prizeList, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>

<link rel="stylesheet" href="<?= $baseUrl ?>assets/css/roulette.css?v=100">

<!--
  ВАЖНО:
  evt = полноэкранный фон (fixed/inset:0) + canvas/конфетти/гирлянда
  evt-stage = контейнер-центрировщик
  evt-ui = масштабируемый центр-контейнер (масштаб задаём в CSS через --evt-scale)
-->
<div class="evt" id="evtRoot">
  <canvas class="evt-canvas" id="snowCanvas"></canvas>
  <div class="confetti" id="confetti"></div>

  <div class="lights" aria-hidden="true">
    <div class="wire"></div>
    <div class="bulbs" id="bulbs"></div>
  </div>

  <div class="evt-stage">
    <div class="evt-ui">

      <div class="evt-top">
        <div class="evt-brand">
          <div class="t">🎄 Новогодняя рулетка</div>
          <div class="s">Beer-Syndicate • 3 крутки • новогодний дроп</div>
        </div>

        <div class="evt-actions">
          <a class="evt-btn" href="<?= $baseUrl ?>">⬅️ На главную</a>
          <button class="evt-btn" id="musicBtn" type="button">🔊 Музыка: выкл</button>
          <?php if (!empty($isAdmin)): ?>
            <a class="evt-btn admin" href="<?= $baseUrl ?>roulette/admin">⚙️ Админка рулетки</a>
          <?php endif; ?>
        </div>
      </div>

      <div class="evt-wrap">
        <div class="evt-hero">
          <h1>С Новым годом, пивной воин! 🍺✨</h1>
          <p>Дед Мороз, точнее ГЛ уже сложил подарки в мешок.</p>

          <div class="evt-badges">
            <span class="badge state <?= $isActive ? 'green' : 'red' ?>">
              <?= $isActive ? 'Рулетка открыта' : 'Рулетка закрыта' ?>
            </span>

            <?php if ($registered): ?>
              <span class="badge blue">Круток осталось: <b><?= $spinsLeft ?></b></span>
              <span class="badge <?= $approved ? 'green' : 'red' ?>">
                <?= $approved ? 'Участие подтверждено' : 'Ожидает подтверждения' ?>
              </span>
            <?php else: ?>
              <span class="badge blue">Круток будет: <b><?= (int)$baseSpins ?></b></span>
              <span class="badge <?= $allowReg ? 'green' : 'red' ?>">
                <?= $allowReg ? 'Регистрация открыта' : 'Регистрация закрыта' ?>
              </span>
            <?php endif; ?>
          </div>
        </div>

        <div class="evt-grid">
          <div class="card">
            <h2>🎰 Полоска-рулетка</h2>

            <?php if (!$registered): ?>
              <p class="muted">
                Сначала запишись в ивент. Крутить можно будет только после того, как админ подтвердит участие и запустит рулетку.
              </p>

              <form method="post" action="<?= $baseUrl ?>roulette/register" style="margin-top:10px">
                <button class="evt-btn primary" type="submit" <?= $allowReg ? '' : 'disabled' ?>>✨ Участвовать</button>
              </form>

              <div class="divider"></div>

              <p class="mini">
                Подсказка: музыку можно включить кнопкой сверху. Она стартует только после первого клика (так браузеры разрешают).
              </p>

            <?php else: ?>

              <?php if (empty($prizeList)) : ?>
                <p class="muted">
                  Админ ещё не добавил призы. Как только появятся — здесь будет крутящаяся лента с картинками.
                </p>
              <?php endif; ?>

              <div class="reelWrap" id="reelWrap">
                <div class="reelViewport" id="reelViewport">
                  <div class="reelTrack" id="reelTrack"></div>
                  <div class="marker" aria-hidden="true"></div>
                </div>
              </div>

              <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;align-items:center">
                <button id="spinBtn"
                        class="evt-btn primary"
                        type="button"
                        <?= ($isActive && $approved && $spinsLeft > 0) ? '' : 'disabled' ?>>
                  🎁 Крутить
                </button>

                <span class="muted" id="hint">
                  <?php if (!$approved): ?>Ждём подтверждения админом.
                  <?php elseif (!$isActive): ?>Рулетка пока закрыта.
                  <?php elseif ($spinsLeft <= 0): ?>Крутки закончились.
                  <?php else: ?>Крути — и пусть снежок принесёт удачу.
                  <?php endif; ?>
                </span>
              </div>

              <div class="resultBox" id="resultBox" style="display:none">
                <div class="resultTitle" id="resultTitle"></div>
                <div class="muted" id="resultDesc" style="margin-top:4px"></div>
              </div>

              <div class="mini" style="margin-top:10px">Испытай свою удачу!.</div>

            <?php endif; ?>
          </div>

          <div class="card">
            <h2>🎁 Твои выигрыши</h2>

            <?php if (!$registered): ?>
              <p class="muted">Пока пусто. Сначала зарегистрируйся в ивенте.</p>

            <?php else: ?>

              <?php if (empty($wins)): ?>
                <p class="muted">Пока нет выигрышей.</p>
              <?php else: ?>
                <div class="wins" id="winsList">
                  <?php foreach ($wins as $w): ?>
                    <div class="win">
                      <?php if (!empty($w['image_path'])): ?>
                        <img src="<?= $baseUrl . ltrim($w['image_path'], '/') ?>" alt="">
                      <?php else: ?>
                        <div style="width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.08)">🍺</div>
                      <?php endif; ?>

                      <div>
                        <div class="winTitle">#<?= (int)$w['spin_number'] ?> — <?= htmlspecialchars($w['title']) ?></div>
                        <?php if (!empty($w['description'])): ?>
                          <div class="muted"><?= htmlspecialchars($w['description']) ?></div>
                        <?php endif; ?>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>

            <?php endif; ?>
          </div>
        </div>
      </div>

    </div><!-- /.evt-ui -->
  </div><!-- /.evt-stage -->
</div>

<script>
(function(){
  const PRIZES = <?= $prizeListJson ?: '[]' ?>;
  const baseUrl = <?= json_encode($baseUrl, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) ?>;

  // -------------------------
  // Гирлянда (HSL)
  // -------------------------
  const bulbs = document.getElementById('bulbs');
  if(bulbs){
    const n = 22;
    for(let i=0;i<n;i++){
      const b = document.createElement('div');
      b.className = 'bulb';
      b.style.background = `hsl(${Math.floor((i*360)/n)}, 85%, 60%)`;
      b.style.boxShadow = `0 0 18px hsla(${Math.floor((i*360)/n)}, 85%, 60%, .35)`;
      bulbs.appendChild(b);
    }
  }

  // -------------------------
  // Снег (canvas)
  // -------------------------
  const canvas = document.getElementById('snowCanvas');
  const ctx = canvas?.getContext('2d');
  let flakes = [];

  function resize(){
    if(!canvas) return;
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    const count = Math.min(220, Math.floor((canvas.width*canvas.height)/12000));
    flakes = new Array(count).fill(0).map(() => ({
      x: Math.random()*canvas.width,
      y: Math.random()*canvas.height,
      r: 0.8 + Math.random()*2.2,
      s: 0.6 + Math.random()*1.6,
      a: 0.25 + Math.random()*0.55,
      w: -0.5 + Math.random()*1.0,
    }));
  }

  function tickSnow(){
    if(!canvas || !ctx) return;
    ctx.clearRect(0,0,canvas.width,canvas.height);

    for(const f of flakes){
      f.y += f.s;
      f.x += f.w;

      if(f.y > canvas.height + 10){ f.y = -10; f.x = Math.random()*canvas.width; }
      if(f.x < -10) f.x = canvas.width+10;
      if(f.x > canvas.width+10) f.x = -10;

      ctx.beginPath();
      ctx.arc(f.x, f.y, f.r, 0, Math.PI*2);
      ctx.fillStyle = `rgba(255,255,255,${f.a})`;
      ctx.fill();
    }

    requestAnimationFrame(tickSnow);
  }

  resize();
  window.addEventListener('resize', resize);
  tickSnow();

  // -------------------------
  // WebAudio: музыка + звуки (без внешних файлов)
  // -------------------------
  let audioCtx = null;
  let musicOn = false;
  let musicTimer = null;
  let spinNoise = null;
  const musicBtn = document.getElementById('musicBtn');

  function ensureAudio(){
    if(!audioCtx){
      const AC = window.AudioContext || window.webkitAudioContext;
      audioCtx = AC ? new AC() : null;
    }
    return audioCtx;
  }

  function playNote(freq, t, dur, type='triangle', gain=0.06){
    const ac = ensureAudio();
    if(!ac) return;

    const o = ac.createOscillator();
    const g = ac.createGain();
    o.type = type;
    o.frequency.setValueAtTime(freq, t);

    g.gain.setValueAtTime(0.0001, t);
    g.gain.exponentialRampToValueAtTime(gain, t+0.02);
    g.gain.exponentialRampToValueAtTime(0.0001, t+dur);

    o.connect(g).connect(ac.destination);
    o.start(t);
    o.stop(t+dur+0.03);
  }

  function startMusic(){
    const ac = ensureAudio();
    if(!ac) return;
    if(musicTimer) return;

    const seq = [
      523.25, 659.25, 587.33, 783.99, 659.25, 523.25,
      493.88, 587.33, 523.25, 659.25, 587.33, 493.88,
    ];

    let i = 0;
    const step = 0.28;
    const base = ac.currentTime + 0.05;

    function schedule(){
      const now = ac.currentTime;
      for(let k=0;k<16;k++){
        const t = Math.max(now, base) + k*step;
        const f = seq[(i+k)%seq.length];
        playNote(f, t, 0.18, 'triangle', 0.05);
        playNote(f/2, t, 0.18, 'sine', 0.02);
      }
      i = (i+16)%seq.length;
    }

    schedule();
    musicTimer = setInterval(schedule, step*16*1000);
  }

  function stopMusic(){
    if(musicTimer){
      clearInterval(musicTimer);
      musicTimer = null;
    }
  }

  function updateMusicBtn(){
    if(!musicBtn) return;
    musicBtn.textContent = musicOn ? '🔊 Музыка: вкл' : '🔊 Музыка: выкл';
  }

  updateMusicBtn();

  musicBtn?.addEventListener('click', async () => {
    const ac = ensureAudio();
    if(!ac) return;
    if(ac.state === 'suspended') await ac.resume();

    musicOn = !musicOn;
    if(musicOn) startMusic(); else stopMusic();
    updateMusicBtn();
  });

  function startSpinSound(){
    const ac = ensureAudio();
    if(!ac) return;
    if(ac.state === 'suspended') ac.resume();

    const bufferSize = 2 * ac.sampleRate;
    const noiseBuffer = ac.createBuffer(1, bufferSize, ac.sampleRate);
    const output = noiseBuffer.getChannelData(0);
    for(let i=0;i<bufferSize;i++) output[i] = Math.random()*2-1;

    const noise = ac.createBufferSource();
    noise.buffer = noiseBuffer;
    noise.loop = true;

    const filter = ac.createBiquadFilter();
    filter.type = 'bandpass';
    filter.frequency.value = 900;
    filter.Q.value = 0.9;

    const gain = ac.createGain();
    gain.gain.value = 0.0001;
    gain.gain.exponentialRampToValueAtTime(0.08, ac.currentTime+0.05);

    noise.connect(filter).connect(gain).connect(ac.destination);
    noise.start();

    const lfo = ac.createOscillator();
    const lfoGain = ac.createGain();
    lfo.type = 'sine';
    lfo.frequency.value = 8;
    lfoGain.gain.value = 240;
    lfo.connect(lfoGain).connect(filter.frequency);
    lfo.start();

    spinNoise = {noise, lfo, gain};
  }

  function stopSpinSound(){
    const ac = ensureAudio();
    if(!ac || !spinNoise) return;

    spinNoise.gain.gain.exponentialRampToValueAtTime(0.0001, ac.currentTime+0.08);
    setTimeout(() => {
      try{spinNoise.noise.stop();}catch(e){}
      try{spinNoise.lfo.stop();}catch(e){}
      spinNoise = null;
    }, 120);
  }

  function playWinSound(){
    const ac = ensureAudio();
    if(!ac) return;
    if(ac.state === 'suspended') ac.resume();

    const t = ac.currentTime + 0.03;
    const chord = [523.25, 659.25, 783.99];
    chord.forEach((f, idx) => playNote(f, t + idx*0.02, 0.22, 'sine', 0.07));
    chord.forEach((f, idx) => playNote(f*2, t + 0.12 + idx*0.02, 0.18, 'triangle', 0.045));
  }

  function onFirstUserAction(){
    document.removeEventListener('pointerdown', onFirstUserAction);
    ensureAudio();
  }
  document.addEventListener('pointerdown', onFirstUserAction, {once:true});

  // -------------------------
  // Рулетка-лента
  // -------------------------
  const spinBtn = document.getElementById('spinBtn');
  const track = document.getElementById('reelTrack');
  const viewport = document.getElementById('reelViewport');
  const box = document.getElementById('resultBox');
  const tEl = document.getElementById('resultTitle');
  const dEl = document.getElementById('resultDesc');
  const conf = document.getElementById('confetti');

  function escapeHtml(s){
    return String(s).replace(/[&<>\"']/g, m => ({
      '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'
    }[m]));
  }

  if(track && viewport && PRIZES.length){
    function shuffled(arr){
      const a = arr.slice();
      for(let i=a.length-1;i>0;i--){
        const j = Math.floor(Math.random()*(i+1));
        [a[i],a[j]] = [a[j],a[i]];
      }
      return a;
    }

    const reps = 22;
    const seq = [];
    for(let r=0;r<reps;r++) seq.push(...shuffled(PRIZES));

    const pad = shuffled(PRIZES).slice(0, Math.min(6, PRIZES.length));
    const finalSeq = [...pad, ...seq, ...pad];

    track.innerHTML = finalSeq.map(p => {
      const img = p.image
        ? `<img src="${p.image}" alt="">`
        : `<div style="width:54px;height:54px;border-radius:12px;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.08)">🍺</div>`;
      return `<div class="reelItem" data-id="${p.id}">${img}<div class="name">${escapeHtml(p.title)}</div></div>`;
    }).join('');

    let currentX = -120;
    let spinning = false;

    function setTranslateX(x){
      currentX = x;
      track.style.transform = `translate3d(${x}px,0,0)`;
    }
    setTranslateX(currentX);

    function getItemWidth(){
      const first = track.querySelector('.reelItem');
      if(!first) return 160;
      const rect = first.getBoundingClientRect();
      return rect.width + 10;
    }

    function launchConfetti(){
      if(!conf) return;
      const count = 60;
      conf.innerHTML = '';
      for(let i=0;i<count;i++){
        const el = document.createElement('i');
        const x = Math.random()*100;
        const hue = Math.floor(Math.random()*360);
        el.style.left = x + 'vw';
        el.style.background = `hsl(${hue},85%,60%)`;
        el.style.animationDuration = (900 + Math.random()*650) + 'ms';
        el.style.transform = `translateY(0) rotate(${Math.random()*360}deg)`;
        conf.appendChild(el);
      }
      setTimeout(() => { conf.innerHTML = ''; }, 1600);
    }

    async function doSpin(){
      if(spinning) return;
      spinning = true;

      if(spinBtn) spinBtn.disabled = true;
      if(box) box.style.display = 'none';

      startSpinSound();

      let data = null;
      try{
        const res = await fetch(baseUrl + 'roulette/spin', {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'X-Requested-With': 'fetch' }
        });
        data = await res.json();
      }catch(e){
        data = {ok:false, message:'Не получилось связаться с сервером.'};
      }

      const itemW = getItemWidth();
      const viewRect = viewport.getBoundingClientRect();
      const markerX = viewRect.width / 2;

      if(!data.ok){
        stopSpinSound();
        if(tEl) tEl.textContent = 'Не удалось крутить';
        if(dEl) dEl.textContent = data.message || 'Ошибка';
        if(box) box.style.display = 'block';
        spinning = false;
        return;
      }

      const prizeId = Number(data.prize?.id || 0);

      const items = Array.from(track.querySelectorAll('.reelItem'));
      const matches = items
        .map((el, idx) => ({el, idx, id: Number(el.getAttribute('data-id')||0)}))
        .filter(o => o.id === prizeId);

      const minIdx = Math.floor(items.length * 0.55);
      const nearEnd = matches.filter(m => m.idx >= minIdx);
      const bucket = (nearEnd.length ? nearEnd : matches);
      const pick = bucket[Math.floor(Math.random() * bucket.length)];
      const targetIdx = pick ? pick.idx : Math.floor(items.length*0.7);

      const targetCenter = 10 + targetIdx * itemW + (itemW - 10)/2;
      const targetX = markerX - targetCenter;

      track.style.transition = 'transform 4.2s cubic-bezier(.10,.82,.10,1)';
      setTranslateX(currentX - 60);
      requestAnimationFrame(() => setTranslateX(targetX));

      setTimeout(() => {
        track.style.transition = 'none';
        stopSpinSound();
        playWinSound();
        launchConfetti();

        if(tEl) tEl.textContent = data.prize.title || 'Подарок';
        if(dEl) dEl.textContent = data.prize.description || '';
        if(box) box.style.display = 'block';

        setTimeout(() => window.location.reload(), 950);
      }, 4400);
    }

    spinBtn?.addEventListener('click', doSpin);
  }
})();
</script>
