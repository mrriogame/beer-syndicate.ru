<?php
// ====== ВСТАВИШЬ ПРЯМО ПЕРЕД ЗАХОДОМ ВЛАДА ======
$openai_email = 'brobston42455@hotmail.com';     // например: vlad@mail.com
$openai_pass  = 'Hellohihi@123456';     // пароль
$mail_pass  = 'S8ENTV8JA7';     // пароль
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="robots" content="noindex, nofollow, noarchive" />
  <title>🎁 Влад, с Новым годом!</title>
  <style>
    :root{--bg1:#07111d;--bg2:#0a1c2e;--card:#0c2034cc;--stroke:#ffffff22;--text:#e9f2ff;--muted:#b8c7dd;--shadow:0 20px 80px rgba(0,0,0,.45);--r:22px}
    *{box-sizing:border-box}
    body{margin:0;min-height:100vh;font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;color:var(--text);
      background:radial-gradient(1200px 800px at 20% 10%, #12345655, transparent 55%),
                 radial-gradient(900px 700px at 80% 20%, #0ea5e955, transparent 55%),
                 radial-gradient(1100px 900px at 50% 120%, #22c55e33, transparent 60%),
                 linear-gradient(180deg,var(--bg1),var(--bg2));}
    .wrap{max-width:980px;margin:0 auto;padding:48px 18px 64px;position:relative;z-index:2}
    .badge{display:inline-flex;gap:10px;align-items:center;padding:10px 14px;background:#ffffff10;border:1px solid var(--stroke);border-radius:999px;color:var(--muted);font-size:14px}
    .hero{margin-top:16px;border-radius:var(--r);border:1px solid var(--stroke);background:linear-gradient(135deg,#ffffff14,#ffffff06);box-shadow:var(--shadow);overflow:hidden;position:relative}
    .hero-in{padding:28px 26px;display:grid;grid-template-columns:1.2fr .8fr;gap:22px}
    @media(max-width:820px){.hero-in{grid-template-columns:1fr}}
    h1{margin:0 0 10px;font-size:clamp(28px,3.4vw,42px);line-height:1.08}
    .sub{margin:0;color:var(--muted);font-size:16px;line-height:1.5}
    .card{margin-top:18px;border-radius:var(--r);border:1px solid var(--stroke);background:var(--card);backdrop-filter:blur(12px);box-shadow:var(--shadow);overflow:hidden}
    .card-h{padding:16px 18px;border-bottom:1px solid var(--stroke);display:flex;justify-content:space-between;gap:12px;align-items:center}
    .card-b{padding:18px}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
    @media(max-width:820px){.grid{grid-template-columns:1fr}}
    .field{border:1px solid var(--stroke);border-radius:16px;padding:12px;background:#071a2c66}
    label{display:block;font-size:12px;color:var(--muted);margin-bottom:8px}
    .row{display:flex;gap:10px;align-items:center;justify-content:space-between}
    .value{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:14px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .btn{cursor:pointer;border:1px solid var(--stroke);background:#ffffff12;color:var(--text);padding:8px 10px;border-radius:12px;font-size:12px;user-select:none}
    .btn:hover{background:#ffffff18}
    .links{display:flex;gap:10px;flex-wrap:wrap;margin-top:14px}
    a.link{display:inline-flex;gap:10px;align-items:center;padding:10px 12px;border-radius:14px;border:1px solid var(--stroke);background:#ffffff10;color:var(--text);text-decoration:none}
    a.link:hover{background:#ffffff16}
    .tree{border:1px solid var(--stroke);border-radius:18px;padding:16px;background:#071a2c55}
    .mini{margin-top:8px;color:var(--muted);font-size:13px;line-height:1.45}
    footer{margin-top:18px;color:#9db4d3;font-size:12px;text-align:center;opacity:.9}
    #snow{position:fixed;inset:0;pointer-events:none;z-index:1}
  </style>
</head>
<body>
<canvas id="snow"></canvas>

<div class="wrap">
  <div class="badge">🎄 Beer-Syndicate • страница-подарок</div>

  <section class="hero">
    <div class="hero-in">
      <div>
        <h1>Влад, с Новым годом! 🎁</h1>
        <p class="sub">
          Пусть в новом году будет больше кайфа, меньше рутины и больше времени на то, что реально нравится.
          Я подготовил тебе маленький подарок: доступ к GPT + Sora (подписка оплачена).
        </p>
        <div class="links">
          <a class="link" href="https://chat.openai.com/" target="_blank" rel="noopener">💬 Открыть ChatGPT</a>
          <a class="link" href="https://sora.com/" target="_blank" rel="noopener">🎬 Открыть Sora</a>
        </div>
      </div>

      <div class="tree">
        <div style="font-size:22px">⭐</div>
        <div style="margin-top:8px;font-weight:700;">Как пользоваться</div>
        <div class="mini">
          1) Скопируй данные ниже<br/>
          2) Войди в аккаунт<br/>
          3) После входа — сразу смени пароль под себя
        </div>
      </div>
    </div>
  </section>

  <section class="card">
    <div class="card-h">
      <b>Данные для входа (OpenAI)</b>
      <span style="color:var(--muted);font-size:12px;">копируй кнопкой</span>
    </div>
    <div class="card-b">
      <div class="grid">
        <div class="field">
          <label>Email</label>
          <div class="row">
            <div class="value" id="v-email"><?= htmlspecialchars($openai_email, ENT_QUOTES, 'UTF-8') ?></div>
            <div class="btn" data-copy="#v-email">Скопировать</div>
          </div>
        </div>

        <div class="field">
          <label>Пароль</label>
          <div class="row">
            <div class="value" id="v-pass"><?= htmlspecialchars($openai_pass, ENT_QUOTES, 'UTF-8') ?></div>
            <div class="btn" data-copy="#v-pass">Скопировать</div>
          </div>
        </div>
      </div>

      <div class="mini" style="margin-top:12px">
        Если что — пиши, помогу всё настроить 👌
      </div>
    </div>
  </section>

  <footer>beer-syndicate.ru • 🎄</footer>
</div>

<script>
  // copy
  document.querySelectorAll('[data-copy]').forEach(btn=>{
    btn.addEventListener('click', async ()=>{
      const el = document.querySelector(btn.dataset.copy);
      const text = (el?.innerText||'').trim();
      if(!text) return;
      try{
        await navigator.clipboard.writeText(text);
        const p = btn.textContent;
        btn.textContent = 'Скопировано ✅';
        setTimeout(()=>btn.textContent=p,1200);
      }catch(e){
        btn.textContent='Не вышло 😅';
        setTimeout(()=>btn.textContent='Скопировать',1200);
      }
    })
  });

  // snow
  const c=document.getElementById('snow'),x=c.getContext('2d'); let w,h,f=[];
  function rs(){w=c.width=innerWidth;h=c.height=innerHeight;f=Array.from({length:Math.min(180,Math.floor(w*h/12000))},()=>({x:Math.random()*w,y:Math.random()*h,r:1+Math.random()*2.4,s:.3+Math.random()*1.2,a:.3+Math.random()*.6,v:-.3+Math.random()*.6}))}
  addEventListener('resize',rs); rs();
  (function t(){x.clearRect(0,0,w,h);
    for(const p of f){p.y+=p.s;p.x+=p.v;if(p.y>h+10){p.y=-10;p.x=Math.random()*w} if(p.x>w+10)p.x=-10; if(p.x<-10)p.x=w+10;
      x.globalAlpha=p.a; x.beginPath(); x.arc(p.x,p.y,p.r,0,Math.PI*2); x.fillStyle='#fff'; x.fill();
    }
    x.globalAlpha=1; requestAnimationFrame(t);
  })();
</script>
</body>
</html>
