@extends('layouts.app')

@section('title', 'Lista')

@section('content')

{{-- ── Toolbar ── --}}
<div class="toolbar">
  <div class="search-wrap">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
    </svg>
    <input type="search" id="searchInput" placeholder="Buscar por título ou descrição…" />
  </div>

  <div class="filter-group">
    <button class="pill on" data-f="todos">Todos</button>
    <button class="pill" data-f="trabalho">💼 Trabalho</button>
    <button class="pill" data-f="saude">🏥 Saúde</button>
    <button class="pill" data-f="pessoal">🎉 Pessoal</button>
    <button class="pill" data-f="outro">📌 Outro</button>
  </div>

  <a href="{{ route('compromissos.create') }}" class="btn-add">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
      <path d="M12 5v14M5 12h14"/>
    </svg>
    Novo Compromisso
  </a>
</div>

{{-- ── Stats ── --}}
<div class="stats">
  <div class="stat-item hi">
    <strong>{{ $totais['total'] }}</strong>Total
  </div>
  <div class="stat-item">
    <strong style="color:var(--blue)">{{ $totais['trabalho'] }}</strong>Trabalho
  </div>
  <div class="stat-item">
    <strong style="color:var(--green)">{{ $totais['saude'] }}</strong>Saúde
  </div>
  <div class="stat-item">
    <strong style="color:var(--accent)">{{ $totais['pessoal'] }}</strong>Pessoal
  </div>
  <div class="stat-item">
    <strong style="color:var(--purple)">{{ $totais['outro'] }}</strong>Outro
  </div>
</div>

{{-- ── Grid ── --}}
<div class="grid" id="grid">

  @forelse($compromissos as $c)
    @php
      $hoje  = now()->toDateString();
      $cData = $c->data->toDateString();
      $chip  = $cData === $hoje ? 'chip-today' : ($cData > $hoje ? 'chip-future' : 'chip-past');
      $label = $cData === $hoje ? 'Hoje'        : ($cData > $hoje ? 'Em breve'    : 'Passado');
      $icones = ['trabalho'=>'💼','saude'=>'🏥','pessoal'=>'🎉','outro'=>'📌'];
    @endphp

    <div class="card" data-cat="{{ $c->categoria }}" data-titulo="{{ strtolower($c->titulo) }}" data-desc="{{ strtolower($c->descricao) }}">
      <div class="card-top">
        <div class="card-title">{{ $c->titulo }}</div>
        <span class="badge b-{{ $c->categoria }}">
          {{ ($icones[$c->categoria] ?? '📌') }} {{ ucfirst($c->categoria) }}
        </span>
      </div>

      @if($c->descricao)
        <div class="card-desc">{{ $c->descricao }}</div>
      @endif

      <div class="card-meta">
        <span class="meta-item">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
          <span class="meta-date">{{ $c->data->format('d/m/Y') }}</span>
        </span>
        <span class="meta-item">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
          {{ \Illuminate\Support\Str::substr($c->horario, 0, 5) }}
        </span>
        <span class="chip {{ $chip }}">{{ $label }}</span>
      </div>

      <div class="card-actions">
        <a href="{{ route('compromissos.show', $c) }}" class="btn-act edit"
           style="flex:1;padding:7px 10px;border-radius:8px;border:1px solid var(--border);background:transparent;color:var(--muted);text-decoration:none;font-family:inherit;font-size:.78rem;display:flex;align-items:center;justify-content:center;gap:5px;transition:all .2s;"
           onmouseover="this.style.borderColor='var(--blue)';this.style.color='var(--blue)';this.style.background='rgba(123,156,255,.07)'"
           onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--muted)';this.style.background='transparent'">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          Ver
        </a>
        <a href="{{ route('compromissos.edit', $c) }}" class="btn-act"
           style="flex:1;padding:7px 10px;border-radius:8px;border:1px solid var(--border);background:transparent;color:var(--muted);text-decoration:none;font-family:inherit;font-size:.78rem;display:flex;align-items:center;justify-content:center;gap:5px;transition:all .2s;"
           onmouseover="this.style.borderColor='var(--blue)';this.style.color='var(--blue)';this.style.background='rgba(123,156,255,.07)'"
           onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--muted)';this.style.background='transparent'">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4Z"/></svg>
          Editar
        </a>
        <button class="btn-act del"
           style="flex:1;padding:7px 10px;border-radius:8px;border:1px solid var(--border);background:transparent;color:var(--muted);font-family:inherit;font-size:.78rem;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:5px;transition:all .2s;"
           onmouseover="this.style.borderColor='var(--red)';this.style.color='var(--red)';this.style.background='rgba(224,107,107,.07)'"
           onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--muted)';this.style.background='transparent'"
           onclick="confirmarExclusao('{{ $c->id }}','{{ addslashes($c->titulo) }}')">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg>
          Excluir
        </button>
      </div>
    </div>
  @empty
    <div class="empty" style="grid-column:1/-1">
      <div class="icon-wrap">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
      </div>
      <strong>Nenhum compromisso encontrado</strong>
      <p>Clique em "Novo Compromisso" para começar.</p>
    </div>
  @endforelse

</div><!-- /.grid -->

{{-- ── Modal de confirmação de exclusão ── --}}
<div class="overlay" id="ovConfirm" style="display:none" onclick="if(event.target===this) fecharModal()">
  <div class="modal">
    <div class="confirm-body">
      <div class="icon-big">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
          <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/>
        </svg>
      </div>
      <h2>Excluir compromisso?</h2>
      <p>Esta ação não pode ser desfeita.</p>
      <strong id="confirmName"></strong>
    </div>
    <div class="modal-foot">
      <button class="btn-cancel" onclick="fecharModal()" style="flex:none;padding:11px 18px">Cancelar</button>
      <form id="deleteForm" method="POST" style="flex:1">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-del-confirm" style="width:100%">Sim, excluir</button>
      </form>
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script>
/* ── Filtro + Busca client-side ── */
const cards = document.querySelectorAll('.card');
let filtroAtivo = 'todos';
let buscaAtiva  = '';

function aplicarFiltros() {
  cards.forEach(card => {
    const cat    = card.dataset.cat;
    const titulo = card.dataset.titulo;
    const desc   = card.dataset.desc;
    const okCat  = filtroAtivo === 'todos' || cat === filtroAtivo;
    const okBusca= !buscaAtiva || titulo.includes(buscaAtiva) || desc.includes(buscaAtiva);
    card.style.display = (okCat && okBusca) ? '' : 'none';
  });
}

document.querySelectorAll('.pill').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.pill').forEach(b => b.classList.remove('on'));
    btn.classList.add('on');
    filtroAtivo = btn.dataset.f;
    aplicarFiltros();
  });
});

document.getElementById('searchInput').addEventListener('input', e => {
  buscaAtiva = e.target.value.trim().toLowerCase();
  aplicarFiltros();
});

/* ── Modal de exclusão ── */
function confirmarExclusao(id, nome) {
  document.getElementById('confirmName').textContent = nome;
  document.getElementById('deleteForm').action = '/compromissos/' + id;
  document.getElementById('ovConfirm').style.display = 'flex';
}
function fecharModal() {
  document.getElementById('ovConfirm').style.display = 'none';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') fecharModal(); });
</script>
@endsection
