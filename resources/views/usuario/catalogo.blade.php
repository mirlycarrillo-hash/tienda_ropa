@extends('layouts.app')
@section('content')
<h1>👗 Catálogo de Prendas</h1>

{{-- BARRA DE BÚSQUEDA Y FILTRO --}}
<div style="display:flex; gap:15px; margin:20px 0; flex-wrap:wrap;">
    
    <input 
        type="text" 
        id="buscador" 
        placeholder="🔍 Buscar prenda por nombre, talla o categoría..."
        onkeyup="filtrar()"
        style="flex:1; min-width:200px; padding:12px; background:#1a1a1a; 
               border:2px solid #ff2d78; border-radius:8px; color:#f0f0f0; font-size:1rem;">

    <select 
        id="filtroCategoria" 
        onchange="filtrar()"
        style="padding:12px; background:#1a1a1a; border:2px solid #ff2d78;
               border-radius:8px; color:#f0f0f0; font-size:1rem; min-width:200px;">
        <option value="">🏷️ Todas las categorías</option>
        @foreach($categorias as $categoria)
            <option value="{{ strtolower($categoria->nombre) }}">
                {{ $categoria->nombre }}
            </option>
        @endforeach
    </select>

    <button 
        onclick="limpiarFiltros()"
        class="btn btn-secondary"
        style="padding:12px 20px; white-space:nowrap;">
        ✖ Limpiar filtros
    </button>

</div>

{{-- CONTADOR DE RESULTADOS --}}
<p id="contador" style="color:#aaa; font-size:0.85rem; margin-bottom:15px;">
    Mostrando <span id="num-resultados">{{ $prendas->count() }}</span> prenda(s)
</p>

{{-- GRID DE PRENDAS --}}
<div id="grid-prendas" 
     style="display:grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap:20px;">
    @foreach($prendas as $prenda)
    <div class="card prenda-card"
         data-nombre="{{ strtolower($prenda->nombre) }}"
         data-talla="{{ strtolower($prenda->talla) }}"
         data-categoria="{{ strtolower($prenda->categoria->nombre) }}"
         style="text-align:center;">

        @if($prenda->foto)
            <img src="{{ asset('storage/'.$prenda->foto) }}"
                 style="width:100%; height:200px; object-fit:cover; 
                        border-radius:8px; border:1px solid #ff2d78;">
        @else
            <div style="width:100%; height:200px; background:#1a1a1a; border-radius:8px;
                        border:1px solid #ff2d7855; display:flex; align-items:center; 
                        justify-content:center;">
                <span style="color:#555; font-size:2rem;">👕</span>
            </div>
        @endif

        {{-- BADGE CATEGORÍA --}}
        <span style="display:inline-block; background:#ff2d7822; color:#ff2d78; 
                     border:1px solid #ff2d78; border-radius:20px; padding:3px 12px;
                     font-size:0.75rem; margin:10px 0 4px;">
            {{ $prenda->categoria->nombre }}
        </span>

        <h3 style="color:#ff2d78; margin:6px 0;">{{ $prenda->nombre }}</h3>
        <p style="color:#aaa; font-size:0.85rem;">Talla: <strong>{{ $prenda->talla }}</strong></p>
        <p style="color:#ff2d78; font-size:1.2rem; font-weight:bold; margin:8px 0;">
            S/ {{ number_format($prenda->precio, 2) }}
        </p>
        <p style="color:#555; font-size:0.8rem; margin-bottom:12px;">
            Stock: {{ $prenda->stock }}
        </p>

        {{-- CANTIDAD + AGREGAR --}}
        <form action="/carrito/{{ $prenda->id }}" method="POST">
            @csrf
            <div style="display:flex; align-items:center; justify-content:center; 
                        gap:10px; margin-bottom:10px;">
                <label style="color:#aaa; font-size:0.85rem;">Cantidad:</label>
                <input type="number" name="cantidad" value="1" min="1" max="{{ $prenda->stock }}"
                       style="width:65px; padding:6px; text-align:center; background:#1a1a1a;
                              border:1px solid #ff2d78; border-radius:6px; color:#f0f0f0;">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">
                🛒 Agregar al carrito
            </button>
        </form>

    </div>
    @endforeach
</div>

{{-- MENSAJE SIN RESULTADOS --}}
<div id="sin-resultados" 
     style="display:none; text-align:center; color:#666; margin-top:50px;">
    <p style="font-size:2rem;">😕</p>
    <p style="font-size:1.1rem;">No se encontraron prendas con ese criterio.</p>
    <button onclick="limpiarFiltros()" class="btn btn-secondary" style="margin-top:15px;">
        Limpiar filtros
    </button>
</div>

<script>
function filtrar() {
    const texto     = document.getElementById('buscador').value.toLowerCase().trim();
    const categoria = document.getElementById('filtroCategoria').value.toLowerCase().trim();
    const cards     = document.querySelectorAll('.prenda-card');
    let encontrados = 0;

    cards.forEach(card => {
        const nombre    = card.dataset.nombre;
        const talla     = card.dataset.talla;
        const cat       = card.dataset.categoria;

        const coincideTexto     = !texto || nombre.includes(texto) || talla.includes(texto) || cat.includes(texto);
        const coincideCategoria = !categoria || cat === categoria;

        if (coincideTexto && coincideCategoria) {
            card.style.display = 'block';
            encontrados++;
        } else {
            card.style.display = 'none';
        }
    });

    document.getElementById('num-resultados').textContent = encontrados;
    document.getElementById('sin-resultados').style.display = encontrados === 0 ? 'block' : 'none';
}

function limpiarFiltros() {
    document.getElementById('buscador').value         = '';
    document.getElementById('filtroCategoria').value  = '';
    filtrar();
}
</script>
@endsection