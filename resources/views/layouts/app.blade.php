<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda de Ropa</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { background:#0a0a0a; color:#f0f0f0; font-family:'Segoe UI',sans-serif; }

        nav {
            background:#111;
            border-bottom: 2px solid #ff2d78;
            padding: 14px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        nav .brand { color:#ff2d78; font-size:1.4rem; font-weight:bold; text-shadow: 0 0 10px #ff2d78; }
        nav a { color:#ff2d78; text-decoration:none; margin-left:18px; font-size:0.95rem; }
        nav a:hover { text-shadow: 0 0 8px #ff2d78; }

        .container { max-width:1100px; margin:30px auto; padding:0 20px; }

        .btn {
            display:inline-block; padding:8px 18px; border-radius:6px;
            cursor:pointer; font-size:0.9rem; border:none; text-decoration:none;
        }
        .btn-primary { background:#ff2d78; color:#000; font-weight:bold; }
        .btn-primary:hover { background:#ff5fa0; box-shadow:0 0 12px #ff2d78; }
        .btn-danger  { background:#700; color:#fff; }
        .btn-danger:hover { background:#a00; }
        .btn-secondary { background:#333; color:#ff2d78; border:1px solid #ff2d78; }

        table { width:100%; border-collapse:collapse; margin-top:15px; }
        th { background:#ff2d78; color:#000; padding:10px; text-align:left; }
        td { padding:10px; border-bottom:1px solid #222; }
        tr:hover td { background:#1a1a1a; }

        .form-group { margin-bottom:18px; }
        label { display:block; color:#ff2d78; margin-bottom:6px; font-size:0.9rem; }
        input, select, textarea {
            width:100%; padding:10px; background:#1a1a1a;
            border:1px solid #ff2d78; border-radius:6px;
            color:#f0f0f0; font-size:0.95rem;
        }
        input:focus, select:focus, textarea:focus {
            outline:none; box-shadow:0 0 8px #ff2d78;
        }

        .alert-success { background:#0a2a0a; border:1px solid #0f0; color:#0f0; padding:10px; border-radius:6px; margin:15px 0; }
        .alert-error   { background:#2a0a0a; border:1px solid #f00; color:#f00; padding:10px; border-radius:6px; margin:15px 0; }
        .error-msg { color:#ff5555; font-size:0.82rem; margin-top:4px; }

        h1, h2 { color:#ff2d78; margin-bottom:20px; text-shadow:0 0 8px #ff2d7855; }

        .card {
            background:#111; border:1px solid #ff2d7855;
            border-radius:10px; padding:25px; margin-bottom:20px;
        }
    </style>
</head>
<body>
@if(session('usuario_id'))
<nav>
    <span class="brand">👗 Tienda de Ropa</span>
    <div>
        <span style="color:#aaa; font-size:0.85rem;">Hola, {{ session('usuario_nombre') }}</span>
        @if(session('usuario_rol') === 'admin')
            <a href="/admin/categorias">Categorías</a>
            <a href="/admin/prendas">Prendas</a>
        @else
            <a href="/catalogo">Catálogo</a>
            <a href="/carrito">🛒 Carrito
                @if(session('carrito'))
                    <span style="background:#ff2d78;color:#000;border-radius:50%;padding:1px 6px;font-size:0.75rem;">
                        {{ array_sum(array_column(session('carrito'), 'cantidad')) }}
                    </span>
                @endif
            </a>
        @endif
        <a href="/perfil">Mi Perfil</a>
        <form action="/logout" method="POST" style="display:inline;">
            @csrf <button type="submit" style="background:none;border:none;color:#ff2d78;cursor:pointer;margin-left:18px;">Salir</button>
        </form>
    </div>
</nav>
@endif
<div class="container">
    @if(session('success'))<div class="alert-success">✔ {{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert-error">✖ {{ session('error') }}</div>@endif
    @yield('content')
</div>
</body>
</html>