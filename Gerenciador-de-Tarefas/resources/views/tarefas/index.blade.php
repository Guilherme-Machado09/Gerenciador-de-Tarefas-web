@extends('layouts.app')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem">
    <h2>Minhas Tarefas</h2>
    <a href="{{ route('tarefas.create') }}" class="btn btn-primary">+ Nova Tarefa</a>
</div>

@if(session('sucesso'))
    <div class="alert-sucesso">{{ session('sucesso') }}</div>
@endif

{{-- Filtro de status --}}
<div class="card" style="margin-bottom:1rem; padding:1rem">
    <form method="GET" action="{{ route('tarefas.index') }}" style="display:flex; gap:1rem; align-items:center">
        <label style="margin:0">Filtrar por status:</label>
        <select name="status" style="width:auto; margin:0">
            <option value="">Todos</option>
            <option value="pendente" {{ request('status') == 'pendente' ? 'selected' : '' }}>Pendente</option>
            <option value="em_andamento" {{ request('status') == 'em_andamento' ? 'selected' : '' }}>Em andamento</option>
            <option value="concluida" {{ request('status') == 'concluida' ? 'selected' : '' }}>Concluída</option>
        </select>
        <button type="submit" class="btn btn-primary">Filtrar</button>
        <a href="{{ route('tarefas.index') }}" class="btn" style="background:#e2e8f0">Limpar</a>
    </form>
</div>

@if($tarefas->isEmpty())
    <div class="card" style="text-align:center; color:#888">
        Nenhuma tarefa encontrada.
    </div>
@else
    @foreach($tarefas as $tarefa)
    <div class="card" style="margin-bottom:1rem; border-left: 4px solid
        {{ $tarefa->status == 'concluida' ? '#48bb78' : ($tarefa->prioridade == 'alta' ? '#f56565' : '#4299e1') }}">
        
        <div style="display:flex; justify-content:space-between; align-items:start">
            <div>
                <h3 style="{{ $tarefa->status == 'concluida' ? 'text-decoration:line-through; color:#888' : '' }}">
                    {{ $tarefa->titulo }}
                </h3>
                @if($tarefa->descricao)
                    <p style="color:#666; margin-top:0.3rem">{{ $tarefa->descricao }}</p>
                @endif
                <div style="margin-top:0.5rem; font-size:0.85rem; color:#888">
                    <span>📌 {{ ucfirst($tarefa->prioridade) }}</span> &nbsp;
                    <span>📅 {{ $tarefa->data_entrega ? \Carbon\Carbon::parse($tarefa->data_entrega)->format('d/m/Y') : 'Sem prazo' }}</span> &nbsp;
                    <span>🔖 {{ ucfirst(str_replace('_', ' ', $tarefa->status)) }}</span>
                </div>
            </div>

            <div style="display:flex; gap:0.5rem; flex-shrink:0; margin-left:1rem">
                @if($tarefa->status !== 'concluida')
                    <form action="{{ route('tarefas.concluir', $tarefa) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-success">✔ Concluir</button>
                    </form>
                @endif

                <a href="{{ route('tarefas.edit', $tarefa) }}" class="btn btn-warning">✏ Editar</a>

                <form action="{{ route('tarefas.destroy', $tarefa) }}" method="POST"
                    onsubmit="return confirm('Tem certeza que deseja excluir?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">🗑 Excluir</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
@endif
@endsection