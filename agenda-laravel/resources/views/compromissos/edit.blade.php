@extends('layouts.app')

@section('title', 'Editar Compromisso')

@section('content')

<div class="page-card">
  <a href="{{ route('compromissos.index') }}" class="btn-back">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
    Voltar
  </a>

  <h2>Editar Compromisso</h2>

  <form action="{{ route('compromissos.update', $compromisso) }}" method="POST" novalidate>
    @csrf
    @method('PUT')

    <div class="fc">

      <div class="fg">
        <label for="titulo">Título *</label>
        <input type="text" id="titulo" name="titulo"
               value="{{ old('titulo', $compromisso->titulo) }}"
               placeholder="Nome do compromisso" maxlength="120" />
        @error('titulo')
          <span class="ferr">{{ $message }}</span>
        @enderror
      </div>

      <div class="fg2">
        <div class="fg">
          <label for="data">Data *</label>
          <input type="date" id="data" name="data"
                 value="{{ old('data', $compromisso->data->format('Y-m-d')) }}" />
          @error('data')
            <span class="ferr">{{ $message }}</span>
          @enderror
        </div>
        <div class="fg">
          <label for="horario">Horário *</label>
          <input type="time" id="horario" name="horario"
                 value="{{ old('horario', \Illuminate\Support\Str::substr($compromisso->horario, 0, 5)) }}" />
          @error('horario')
            <span class="ferr">{{ $message }}</span>
          @enderror
        </div>
      </div>

      <div class="fg">
        <label for="categoria">Categoria</label>
        <select id="categoria" name="categoria">
          @foreach($categorias as $cat)
            @php $icones = ['trabalho'=>'💼','saude'=>'🏥','pessoal'=>'🎉','outro'=>'📌']; @endphp
            <option value="{{ $cat }}"
              {{ old('categoria', $compromisso->categoria) === $cat ? 'selected' : '' }}>
              {{ $icones[$cat] ?? '' }} {{ ucfirst($cat) }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="fg">
        <label for="descricao">Descrição</label>
        <textarea id="descricao" name="descricao"
                  placeholder="Detalhes, observações, localização…"
                  maxlength="600">{{ old('descricao', $compromisso->descricao) }}</textarea>
      </div>

    </div><!-- /.fc -->

    <div class="form-foot">
      <a href="{{ route('compromissos.show', $compromisso) }}" class="btn-cancel">Cancelar</a>
      <button type="submit" class="btn-save">Salvar alterações</button>
    </div>
  </form>
</div>

@endsection
