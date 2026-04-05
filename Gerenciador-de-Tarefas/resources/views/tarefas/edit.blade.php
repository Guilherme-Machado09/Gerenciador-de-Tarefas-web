@extends('layouts.app')

@section('content')
<div style="max-width:600px; margin:0 auto">
    <h2 style="margin-bottom:1.5rem">Editar Tarefa</h2>

    <div class="card">
        @if($errors->any())
            <div class="alert-erro">
                @foreach($errors->all() as $erro)
                    <div>{{ $erro }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('tarefas.update', $tarefa) }}" method="POST">
            @csrf @method('PUT')

            <label>Título</label>
            <input type="text" name="titulo" value="{{ old('titulo', $tarefa->titulo) }}" required>

            <label>Descrição</label>
            <textarea name="descricao" rows="3">{{ old('descricao', $tarefa->descricao) }}</textarea>

            <label>Status</label>
            <select name="status">
                <option value="pendente" {{ $tarefa->status == 'pendente' ? 'selected' : '' }}>Pendente</option>
                <option value="em_andamento" {{ $tarefa->status == 'em_andamento' ? 'selected' : '' }}>Em andamento</option>
                <option value="concluida" {{ $tarefa->status == 'concluida' ? 'selected' : '' }}>Concluída</option>
            </select>

            <label>Prioridade</label>
            <select name="prioridade">
                <option value="baixa" {{ $tarefa->prioridade == 'baixa' ? 'selected' : '' }}>Baixa</option>
                <option value="media" {{ $tarefa->prioridade == 'media' ? 'selected' : '' }}>Média</option>
                <option value="alta" {{ $tarefa->prioridade == 'alta' ? 'selected' : '' }}>Alta</option>
            </select>

            <label>Data de Entrega</label>
            <input type="date" name="data_entrega" value="{{ old('data_entrega', $tarefa->data_entrega) }}">

            <div style="display:flex; gap:1rem">
                <button type="submit" class="btn btn-primary">Atualizar</button>
                <a href="{{ route('tarefas.index') }}" class="btn" style="background:#e2e8f0">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection