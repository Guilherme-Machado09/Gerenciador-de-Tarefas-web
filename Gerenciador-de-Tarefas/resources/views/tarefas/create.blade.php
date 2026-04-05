@extends('layouts.app')

@section('content')
<div style="max-width:600px; margin:0 auto">
    <h2 style="margin-bottom:1.5rem">Nova Tarefa</h2>

    <div class="card">
        @if($errors->any())
            <div class="alert-erro">
                @foreach($errors->all() as $erro)
                    <div>{{ $erro }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('tarefas.store') }}" method="POST">
            @csrf

            <label>Título</label>
            <input type="text" name="titulo" value="{{ old('titulo') }}" required>

            <label>Descrição</label>
            <textarea name="descricao" rows="3">{{ old('descricao') }}</textarea>

            <label>Status</label>
            <select name="status">
                <option value="pendente">Pendente</option>
                <option value="em_andamento">Em andamento</option>
                <option value="concluida">Concluída</option>
            </select>

            <label>Prioridade</label>
            <select name="prioridade">
                <option value="baixa">Baixa</option>
                <option value="media" selected>Média</option>
                <option value="alta">Alta</option>
            </select>

            <label>Data de Entrega</label>
            <input type="date" name="data_entrega" value="{{ old('data_entrega') }}">

            <div style="display:flex; gap:1rem">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <a href="{{ route('tarefas.index') }}" class="btn" style="background:#e2e8f0">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection