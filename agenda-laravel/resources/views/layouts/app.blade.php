<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Agenda') — Meus Compromissos</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet" />
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg:      #0b0d12;
      --surface: #11141c;
      --card:    #171b26;
      --card2:   #1d2233;
      --border:  #242b3d;
      --accent:  #c9a96e;
      --blue:    #7b9cff;
      --green:   #6bc98a;
      --red:     #e06b6b;
      --purple:  #b07bff;
      --text:    #eae6dd;
      --muted:   #6e7490;
      --r:       12px;
      --sh:      0 12px 48px rgba(0,0,0,.55);
    }
    html { scroll-behavior: smooth; }
    body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }
    body::before {
      content: ''; position: fixed; inset: 0; z-index: 0; pointer-events: none;
      background:
        radial-gradient(ellipse 90% 55% at 75% -5%,  rgba(201,169,110,.08) 0%, transparent 55%),
        radial-gradient(ellipse 60% 45% at -5%  85%,  rgba(123,156,255,.07) 0%, transparent 55%),
        radial-gradient(ellipse 40% 30% at 50%  110%, rgba(107,201,138,.05) 0%, transparent 50%);
    }
    .app { position: relative; z-index: 1; max-width: 1180px; margin: 0 auto; padding: 0 24px 100px; }

    /* ── Header ── */
    header { display: flex; align-items: flex-end; justify-content: space-between; padding: 48px 0 32px; border-bottom: 1px solid var(--border); gap: 20px; flex-wrap: wrap; }
    .brand h1 { font-family: 'Playfair Display', serif; font-size: clamp(2rem,5vw,3rem); font-weight: 700; letter-spacing: -.5px; line-height: 1.1; }
    .brand h1 em { color: var(--accent); font-style: italic; }
    .brand p { margin-top: 6px; font-size: .88rem; color: var(--muted); font-weight: 300; }
    .clock { text-align: right; font-size: .8rem; color: var(--muted); line-height: 2; }
    .clock strong { display: block; font-size: 1.65rem; font-weight: 600; color: var(--accent); letter-spacing: -.5px; }

    /* ── Nav ── */
    .main-nav { display: flex; gap: 4px; margin-top: 28px; border-bottom: 1px solid var(--border); }
    .nav-link { padding: 10px 20px; font-size: .88rem; color: var(--muted); border-bottom: 2px solid transparent; margin-bottom: -1px; text-decoration: none; transition: color .2s, border-color .2s; }
    .nav-link:hover { color: var(--text); }
    .nav-link.active { color: var(--accent); border-color: var(--accent); font-weight: 600; }

    /* ── Botões ── */
    .btn-add { display: inline-flex; align-items: center; gap: 7px; padding: 10px 20px; border-radius: var(--r); background: var(--accent); border: none; color: #0b0d12; font-family: inherit; font-size: .88rem; font-weight: 700; cursor: pointer; text-decoration: none; white-space: nowrap; transition: opacity .2s, transform .15s; }
    .btn-add:hover { opacity: .85; transform: translateY(-1px); }
    .btn-edit { display: inline-flex; align-items: center; gap: 5px; padding: 7px 12px; border-radius: 8px; border: 1px solid var(--border); background: transparent; color: var(--blue); text-decoration: none; font-family: inherit; font-size: .8rem; transition: all .2s; }
    .btn-edit:hover { background: rgba(123,156,255,.07); border-color: var(--blue); }
    .btn-del { display: inline-flex; align-items: center; gap: 5px; padding: 7px 12px; border-radius: 8px; border: 1px solid var(--border); background: transparent; color: var(--red); font-family: inherit; font-size: .8rem; cursor: pointer; transition: all .2s; }
    .btn-del:hover { background: rgba(224,107,107,.07); border-color: var(--red); }
    .btn-back { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: var(--r); border: 1px solid var(--border); background: transparent; color: var(--muted); text-decoration: none; font-size: .85rem; transition: all .2s; margin-bottom: 20px; }
    .btn-back:hover { color: var(--text); border-color: var(--text); }
    .btn-save { width: 100%; padding: 12px; border-radius: var(--r); background: var(--accent); border: none; color: #0b0d12; font-family: inherit; font-size: .95rem; font-weight: 700; cursor: pointer; transition: opacity .2s; }
    .btn-save:hover { opacity: .85; }
    .btn-cancel { display: inline-block; padding: 11px 18px; border-radius: var(--r); background: transparent; border: 1px solid var(--border); color: var(--muted); text-decoration: none; font-size: .88rem; transition: all .2s; }
    .btn-cancel:hover { border-color: var(--text); color: var(--text); }

    /* ── Toolbar ── */
    .toolbar { display: flex; align-items: center; gap: 10px; padding-top: 22px; flex-wrap: wrap; }
    .search-wrap { flex: 1; min-width: 200px; position: relative; }
    .search-wrap svg { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--muted); pointer-events: none; }
    input[type="search"] { width: 100%; padding: 10px 14px 10px 42px; background: var(--card); border: 1px solid var(--border); border-radius: var(--r); color: var(--text); font-size: .88rem; font-family: inherit; outline: none; transition: border-color .2s; }
    input[type="search"]:focus { border-color: var(--accent); }
    input[type="search"]::placeholder { color: var(--muted); }
    .filter-group { display: flex; gap: 6px; flex-wrap: wrap; }
    .pill { padding: 7px 16px; border-radius: 99px; font-size: .8rem; font-family: inherit; border: 1px solid var(--border); background: transparent; color: var(--muted); cursor: pointer; text-decoration: none; transition: all .2s; }
    .pill:hover { border-color: var(--accent); color: var(--accent); }
    .pill.on { background: var(--accent); border-color: var(--accent); color: #0b0d12; font-weight: 600; }

    /* ── Stats ── */
    .stats { display: flex; margin-top: 20px; background: var(--card); border: 1px solid var(--border); border-radius: var(--r); overflow: hidden; }
    .stat-item { flex: 1; padding: 14px 18px; text-align: center; border-right: 1px solid var(--border); font-size: .78rem; color: var(--muted); }
    .stat-item:last-child { border-right: none; }
    .stat-item strong { display: block; font-size: 1.4rem; font-weight: 700; color: var(--text); line-height: 1.2; }
    .stat-item.hi strong { color: var(--accent); }

    /* ── Grid de cards ── */
    .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(310px, 1fr)); gap: 18px; padding-top: 24px; }
    .card { background: var(--card); border: 1px solid var(--border); border-radius: var(--r); padding: 20px 20px 16px; display: flex; flex-direction: column; gap: 10px; transition: transform .2s, border-color .2s, box-shadow .2s; position: relative; overflow: hidden; }
    .card::after { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; }
    .card[data-cat="trabalho"]::after { background: var(--blue); }
    .card[data-cat="saude"]::after    { background: var(--green); }
    .card[data-cat="pessoal"]::after  { background: var(--accent); }
    .card[data-cat="outro"]::after    { background: var(--purple); }
    .card:hover { transform: translateY(-3px); border-color: #303a55; box-shadow: var(--sh); }
    .card-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; }
    .card-title { font-family: 'Playfair Display', serif; font-size: 1.05rem; font-weight: 700; line-height: 1.3; color: var(--text); }
    .badge { font-size: .7rem; padding: 3px 9px; border-radius: 99px; font-weight: 600; white-space: nowrap; text-transform: uppercase; letter-spacing: .06em; flex-shrink: 0; }
    .b-trabalho { background: rgba(123,156,255,.15); color: var(--blue); }
    .b-saude    { background: rgba(107,201,138,.15); color: var(--green); }
    .b-pessoal  { background: rgba(201,169,110,.15); color: var(--accent); }
    .b-outro    { background: rgba(176,123,255,.15); color: var(--purple); }
    .card-desc { font-size: .85rem; color: var(--muted); flex: 1; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .card-meta { display: flex; align-items: center; gap: 12px; font-size: .78rem; color: var(--muted); border-top: 1px solid var(--border); padding-top: 10px; flex-wrap: wrap; }
    .meta-item { display: flex; align-items: center; gap: 4px; }
    .meta-date { color: var(--text); font-weight: 500; }
    .chip { font-size: .72rem; padding: 2px 8px; border-radius: 6px; font-weight: 600; margin-left: auto; }
    .chip-future { background: rgba(201,169,110,.12); color: var(--accent); }
    .chip-today  { background: rgba(107,201,138,.15); color: var(--green); }
    .chip-past   { background: rgba(224,107,107,.12); color: var(--red); }
    .card-actions { display: flex; gap: 6px; }

    /* ── Formulário ── */
    .page-card { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 32px; max-width: 560px; margin: 32px auto 0; }
    .page-card h2 { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; margin-bottom: 26px; }
    .fc { display: flex; flex-direction: column; gap: 16px; }
    .fg { display: flex; flex-direction: column; gap: 6px; }
    .fg2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    label { font-size: .78rem; font-weight: 600; color: var(--muted); letter-spacing: .04em; text-transform: uppercase; }
    input[type="text"], input[type="date"], input[type="time"], select, textarea {
      padding: 10px 13px; background: var(--card); border: 1px solid var(--border);
      border-radius: 9px; color: var(--text); font-size: .9rem; font-family: inherit;
      outline: none; transition: border-color .2s; width: 100%;
    }
    input:focus, select:focus, textarea:focus { border-color: var(--accent); }
    input::placeholder, textarea::placeholder { color: var(--muted); }
    textarea { resize: vertical; min-height: 86px; line-height: 1.55; }
    select option { background: var(--card); }
    .ferr { font-size: .75rem; color: var(--red); min-height: 16px; }
    .form-foot { display: flex; gap: 8px; margin-top: 22px; }

    /* ── Detalhe ── */
    .detail-wrap { max-width: 560px; margin: 32px auto 0; }
    .detail-card { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 32px; }
    .detail-cat { display: inline-flex; align-items: center; gap: 6px; font-size: .8rem; margin-bottom: 12px; }
    .detail-title { font-family: 'Playfair Display', serif; font-size: 1.8rem; font-weight: 700; margin-bottom: 10px; line-height: 1.2; }
    .detail-desc { font-size: .9rem; color: var(--muted); line-height: 1.65; margin-bottom: 18px; white-space: pre-wrap; }
    .detail-meta { display: flex; flex-direction: column; gap: 8px; margin-bottom: 24px; }
    .detail-meta-row { display: flex; align-items: center; gap: 8px; font-size: .88rem; color: var(--muted); }
    .detail-meta-row svg { color: var(--accent); flex-shrink: 0; }
    .detail-actions { display: flex; gap: 8px; }

    /* ── Empty ── */
    .empty { text-align: center; padding: 80px 20px; }
    .empty .icon-wrap { width: 72px; height: 72px; border-radius: 50%; background: var(--card); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: var(--border); }
    .empty strong { display: block; font-size: 1.1rem; color: var(--text); margin-bottom: 6px; }
    .empty p { color: var(--muted); font-size: .88rem; }

    /* ── Toast / Alert ── */
    .alert-wrap { position: fixed; bottom: 24px; right: 24px; z-index: 999; display: flex; flex-direction: column; gap: 8px; pointer-events: none; }
    .alert { background: var(--card2); border: 1px solid var(--border); border-radius: 10px; padding: 12px 18px; font-size: .86rem; display: flex; align-items: center; gap: 10px; box-shadow: var(--sh); min-width: 240px; max-width: 340px; animation: toastIn .28s ease; pointer-events: all; }
    .alert-success { border-left: 3px solid var(--green); }
    .alert-error   { border-left: 3px solid var(--red); }
    .alert-success .ai { color: var(--green); }
    .alert-error   .ai { color: var(--red); }
    @keyframes toastIn { from { opacity:0; transform: translateX(16px); } to { opacity:1; transform:none; } }

    /* ── Confirm delete modal ── */
    .overlay { position: fixed; inset: 0; z-index: 200; background: rgba(0,0,0,.72); backdrop-filter: blur(8px); display: flex; align-items: center; justify-content: center; padding: 20px; }
    .modal { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; width: 100%; max-width: 380px; padding: 30px; box-shadow: var(--sh); }
    .confirm-body { text-align: center; }
    .confirm-body .icon-big { margin: 0 auto 16px; display: flex; align-items: center; justify-content: center; width: 60px; height: 60px; border-radius: 50%; background: rgba(224,107,107,.1); color: var(--red); }
    .confirm-body h2 { font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 700; }
    .confirm-body p { color: var(--muted); font-size: .88rem; margin-top: 8px; }
    .confirm-body strong { display: block; font-size: 1rem; color: var(--text); margin-top: 6px; font-family: 'Playfair Display', serif; }
    .btn-del-confirm { flex: 1; padding: 11px; border-radius: var(--r); background: var(--red); border: none; color: #fff; font-family: inherit; font-size: .9rem; font-weight: 700; cursor: pointer; transition: opacity .2s; }
    .btn-del-confirm:hover { opacity: .85; }
    .modal-foot { display: flex; gap: 8px; margin-top: 24px; }

    /* ── Scrollbar ── */
    ::-webkit-scrollbar { width: 5px; }
    ::-webkit-scrollbar-track { background: var(--bg); }
    ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 3px; }

    @media (max-width: 600px) {
      .fg2 { grid-template-columns: 1fr; }
      .stats { flex-wrap: wrap; }
    }
  </style>
</head>
<body>
<div class="app">

  <header>
    <div class="brand">
      <h1>Minha <em>Agenda</em></h1>
      <p>Organize seus compromissos com elegância</p>
    </div>
    <div class="clock" id="clock"></div>
  </header>

  <nav class="main-nav">
    <a href="{{ route('compromissos.index') }}"
       class="nav-link {{ request()->routeIs('compromissos.index') ? 'active' : '' }}">
      📋 Lista
    </a>
    <a href="{{ route('compromissos.create') }}"
       class="nav-link {{ request()->routeIs('compromissos.create','compromissos.edit') ? 'active' : '' }}">
      ➕ Novo
    </a>
  </nav>

  <main>
    @yield('content')
  </main>

</div><!-- /.app -->

{{-- Alertas flash (toast) --}}
<div class="alert-wrap" id="alertWrap">
  @if(session('success'))
    <div class="alert alert-success">
      <svg class="ai" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
      {{ session('success') }}
    </div>
  @endif
  @if(session('error'))
    <div class="alert alert-error">
      <svg class="ai" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6M9 9l6 6"/></svg>
      {{ session('error') }}
    </div>
  @endif
</div>

<script>
/* Relógio */
function renderClock() {
  const n = new Date();
  document.getElementById('clock').innerHTML =
    n.toLocaleDateString('pt-BR', { weekday: 'long' }) +
    `<strong>${n.toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit', second: '2-digit' })}</strong>` +
    n.toLocaleDateString('pt-BR', { day: '2-digit', month: 'long', year: 'numeric' });
}
renderClock();
setInterval(renderClock, 1000);

/* Auto-remove toasts */
setTimeout(() => {
  document.querySelectorAll('.alert').forEach(el => el.remove());
}, 4000);
</script>

@yield('scripts')
</body>
</html>
