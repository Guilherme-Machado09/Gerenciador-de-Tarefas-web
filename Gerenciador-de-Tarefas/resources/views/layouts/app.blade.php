<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Tarefas</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; color: #333; }
        nav { background: #2d3748; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        nav span { color: white; font-weight: bold; }
        nav a, nav button { color: #cbd5e0; background: none; border: none; cursor: pointer; font-size: 1rem; text-decoration: none; margin-left: 1rem; }
        nav a:hover, nav button:hover { color: white; }
        .container { max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .btn { padding: 0.5rem 1rem; border-radius: 4px; border: none; cursor: pointer; font-size: 0.9rem; text-decoration: none; display: inline-block; }
        .btn-primary { background: #4299e1; color: white; }
        .btn-success { background: #48bb78; color: white; }
        .btn-danger { background: #f56565; color: white; }
        .btn-warning { background: #ed8936; color: white; }
        .btn:hover { opacity: 0.85; }
        .alert-sucesso { background: #c6f6d5; color: #276749; padding: 1rem; border-radius: 4px; margin-bottom: 1rem; }
        .alert-erro { background: #fed7d7; color: #9b2c2c; padding: 1rem; border-radius: 4px; margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.3rem; font-weight: bold; font-size: 0.9rem; }
        input, select, textarea { width: 100%; padding: 0.5rem; border: 1px solid #cbd5e0; border-radius: 4px; font-size: 1rem; margin-bottom: 1rem; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: #4299e1; }
    </style>
</head>
<body>

@auth
<nav>
    <span>📋 Gerenciador de Tarefas</span>
    <div>
        <span style="color:#cbd5e0">Olá, {{ Auth::user()->nome }}</span>
        <a href="{{ route('tarefas.index') }}">Minhas Tarefas</a>
        <form action="{{ route('logout') }}" method="POST" style="display:inline">
            @csrf
            <button type="submit">Sair</button>
        </form>
    </div>
</nav>
@endauth

<div class="container">
    @yield('content')
</div>

</body>
</html>