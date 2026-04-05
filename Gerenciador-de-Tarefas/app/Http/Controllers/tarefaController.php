<?php

namespace App\Http\Controllers;

use App\Models\Tarefa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class tarefaController extends Controller
{

    public function index(Request $request)
    {
        $query = Tarefa::where('usuario_id', Auth::id());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tarefas = $query->orderByDesc('id')->get();

        return view('tarefas.index', compact('tarefas'));
    }


    public function create()
    {
        return view('tarefas.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'titulo'       => ['required', 'string', 'max:255'],
            'descricao'    => ['nullable', 'string'],
            'status'       => ['required', 'string'],
            'prioridade'   => ['required', 'string'],
            'data_entrega' => ['nullable', 'date'],
        ]);

        Tarefa::create([
            'usuario_id'   => Auth::id(),
            'titulo'       => $request->titulo,
            'descricao'    => $request->descricao,
            'status'       => $request->status,
            'prioridade'   => $request->prioridade,
            'data_entrega' => $request->data_entrega,
        ]);

        return redirect()->route('tarefas.index')->with('sucesso', 'Tarefa criada!');
    }


    public function edit(Tarefa $tarefa)
    {

        if ($tarefa->usuario_id !== Auth::id()) {
            return redirect()->route('tarefas.index');
        }

        return view('tarefas.edit', compact('tarefa'));
    }


    public function update(Request $request, Tarefa $tarefa)
    {
        if ($tarefa->usuario_id !== Auth::id()) {
            return redirect()->route('tarefas.index');
        }

        $request->validate([
            'titulo'       => ['required', 'string', 'max:255'],
            'descricao'    => ['nullable', 'string'],
            'status'       => ['required', 'string'],
            'prioridade'   => ['required', 'string'],
            'data_entrega' => ['nullable', 'date'],
        ]);

        $tarefa->update($request->all());

        return redirect()->route('tarefas.index')->with('sucesso', 'Tarefa atualizada!');
    }


    public function concluir(Tarefa $tarefa)
    {
        if ($tarefa->usuario_id !== Auth::id()) {
            return redirect()->route('tarefas.index');
        }

        $tarefa->update(['status' => 'concluida']);

        return redirect()->route('tarefas.index')->with('sucesso', 'Tarefa concluída!');
    }


    public function destroy(Tarefa $tarefa)
    {
        if ($tarefa->usuario_id !== Auth::id()) {
            return redirect()->route('tarefas.index');
        }

        $tarefa->delete();

        return redirect()->route('tarefas.index')->with('sucesso', 'Tarefa excluída!');
    }
}