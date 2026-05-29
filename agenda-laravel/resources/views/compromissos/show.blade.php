@extends('layouts.app')

@section('title', $compromisso->titulo)

@section('content')

@php
  $icones = ['trabalho'=>'💼','saude'=>'🏥','pessoal'=>'🎉','outro'=>'📌'];
  $hoje   = now()->toDateString();
  $cData  = $compromisso->data->toDateString();
  $chip   = $cData === $hoje ? 'chip-today'  : ($cData > $hoje ? 'chip-future' : 'chip-past');
  $label  = $cData === $hoje ? 'Hoje'         : ($cData > $hoje ? 'Em breve'    : 'Passado');
@endphp

<div class="detail-wrap">
  <a href="{{ route('compromissos.index') }}" class="btn-back">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
    Voltar
  </a>

  <div class="detail-card" data-cat="{{ $compromisso->categoria }}">
    {{-- Faixa de cor no topo via pseudo-element precisa de data-cat no card, mas aqui usamos border manual --}}
    <div style="height:4px;border-radius:4px;margin:-32px -32px 24px;
      background:{{ ['trabalho'=>'var(--blue)','saude'=>'var(--green)','pessoal'=>'var(--accent)','outro'=>'var(--purple)'][$compromisso->categoria] ?? 'var(--border)' }}">
    </div>

    <div class="detail-cat">
      <span class="badge b-{{ $compromisso->categoria }}">
        {{ $icones[$compromisso->categoria] ?? '📌' }} {{ ucfirst($compromisso->categoria) }}
      </span>
      <span class="chip {{ $chip }}">{{ $label }}</span>
    </div>

    <h1 class="detail-title">{{ $compromisso->titulo }}</h1>

    @if($compromisso->descricao)
      <p class="detail-desc">{{ $compromisso->descricao }}</p>
    @endif

    <div class="detail-meta">
      <div class="detail-meta-row">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
        {{ $compromisso->data->format('d/m/Y') }} ({{ $compromisso->data->locale('pt_BR')->isoFormat('dddd') }})
      </div>
      <div class="detail-meta-row">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
        {{ \Illuminate\Support\Str::substr($compromisso->horario, 0, 5) }}
      </div>
      <div class="detail-meta-row">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
        Criado em {{ $compromisso->created_at->format('d/m/Y \à\s H:i') }}
      </div>
    </div>

    <div class="detail-actions">
      <a href="{{ route('compromissos.edit', $compromisso) }}" class="btn-edit">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4Z"/></svg>
        Editar
      </a>
      <button class="btn-del" onclick="document.getElementById('ovConfirm').style.display='flex'">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg>
        Excluir
      </button>
    </div>
  </div>
</div>

{{-- Modal de confirmação --}}
<div class="overlay" id="ovConfirm" style="display:none" onclick="if(event.target===this)this.style.display='none'">
  <div class="modal">
    <div class="confirm-body">
      <div class="icon-big">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg>
      </div>
      <h2>Excluir compromisso?</h2>
      <p>Esta ação não pode ser desfeita.</p>
      <strong>{{ $compromisso->titulo }}</strong>
    </div>
    <div class="modal-foot">
      <button class="btn-cancel" onclick="document.getElementById('ovConfirm').style.display='none'"
              style="flex:none;padding:11px 18px">Cancelar</button>
      <form action="{{ route('compromissos.destroy', $compromisso) }}" method="POST" style="flex:1">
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
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') document.getElementById('ovConfirm').style.display = 'none';
});
</script>
@endsection
