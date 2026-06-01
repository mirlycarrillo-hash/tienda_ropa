@extends('layouts.app')
@section('content')
<h1>🛒 Mi Carrito</h1>

@if(empty($carrito))
    <div class="card" style="text-align:center; padding:40px;">
        <p style="color:#666; font-size:1.1rem;">Tu carrito está vacío.</p>
        <a href="/catalogo" class="btn btn-primary" style="margin-top:15px;">Ver Catálogo</a>
    </div>
@else

<div class="card">
<table>
    <tr>
        <th>Foto</th>
        <th>Prenda</th>
        <th>Precio Unit.</th>
        <th>Cantidad</th>
        <th>Subtotal</th>
        <th>Acción</th>
    </tr>
    @foreach($carrito as $id => $item)
    <tr>
        <td>
            @if($item['foto'])
                <img src="{{ asset('storage/'.$item['foto']) }}"
                     width="55" style="border-radius:6px; border:1px solid #ff2d78;">
            @else
                <span style="font-size:1.5rem;">👕</span>
            @endif
        </td>
        <td style="font-weight:bold;">{{ $item['nombre'] }}</td>
        <td>S/ {{ number_format($item['precio'], 2) }}</td>

        {{-- EDITAR CANTIDAD DIRECTAMENTE EN EL CARRITO --}}
        <td>
            <form action="/carrito/actualizar/{{ $id }}" method="POST"
                  style="display:flex; align-items:center; gap:6px;">
                @csrf
                <input type="number" name="cantidad" value="{{ $item['cantidad'] }}"
                       min="1" style="width:60px; padding:5px; text-align:center;
                                      background:#1a1a1a; border:1px solid #ff2d78;
                                      border-radius:5px; color:#f0f0f0;">
                <button type="submit" class="btn btn-secondary" style="padding:5px 10px; font-size:0.8rem;">
                    ✔
                </button>
            </form>
        </td>

        <td style="color:#ff2d78; font-weight:bold;">
            S/ {{ number_format($item['precio'] * $item['cantidad'], 2) }}
        </td>
        <td>
            <form action="/carrito/{{ $id }}" method="POST">
                @csrf @method('DELETE')
                <button class="btn btn-danger" style="padding:6px 12px;">🗑 Quitar</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

{{-- TOTAL --}}
<div style="text-align:right; margin-top:20px; padding-top:15px; border-top:1px solid #ff2d7855;">
    <span style="font-size:1.4rem; color:#ff2d78; font-weight:bold;">
        Total: S/ {{ number_format($total, 2) }}
    </span>
</div>

{{-- ACCIONES --}}
<div style="display:flex; justify-content:space-between; margin-top:20px;">
    <form action="/carrito/vaciar" method="POST"
          onsubmit="return confirm('¿Seguro que deseas vaciar el carrito?')">
        @csrf
        <button class="btn btn-danger">🗑 Vaciar Carrito</button>
    </form>

    <button onclick="document.getElementById('modal-compra').style.display='flex'"
            class="btn btn-primary" style="font-size:1rem; padding:10px 30px;">
        💳 Simular Compra
    </button>
</div>
</div>

{{-- MODAL SIMULACIÓN DE COMPRA --}}
<div id="modal-compra"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:#000000cc; z-index:1000; align-items:center; justify-content:center;">
    <div style="background:#111; border:2px solid #ff2d78; border-radius:14px;
                padding:35px; max-width:450px; width:90%; text-align:center;
                box-shadow: 0 0 30px #ff2d7888;">

        <h2 style="color:#ff2d78; margin-bottom:20px;">💳 Datos de Pago</h2>

        <div class="form-group" style="text-align:left;">
            <label>Nombre en la tarjeta</label>
            <input type="text" id="titular" placeholder="Juan Pérez">
        </div>
        <div class="form-group" style="text-align:left;">
            <label>Número de tarjeta</label>
            <input type="text" id="numero" placeholder="1234 5678 9012 3456" maxlength="19"
                   oninput="formatarTarjeta(this)">
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
            <div class="form-group" style="text-align:left;">
                <label>Vencimiento</label>
                <input type="text" id="vencimiento" placeholder="MM/AA" maxlength="5"
                       oninput="formatarFecha(this)">
            </div>
            <div class="form-group" style="text-align:left;">
                <label>CVV</label>
                <input type="text" id="cvv" placeholder="123" maxlength="3">
            </div>
        </div>

        <p style="color:#aaa; font-size:0.9rem; margin:15px 0;">
            Total a pagar:
            <strong style="color:#ff2d78; font-size:1.1rem;">S/ {{ number_format($total, 2) }}</strong>
        </p>

        <div style="display:flex; gap:12px; justify-content:center; margin-top:10px;">
            <button onclick="cerrarModal()" class="btn btn-secondary">Cancelar</button>
            <button onclick="procesarCompra()" class="btn btn-primary" style="padding:10px 25px;">
                ✔ Confirmar Compra
            </button>
        </div>
    </div>
</div>

{{-- MODAL ÉXITO --}}
<div id="modal-exito"
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:#000000cc; z-index:1000; align-items:center; justify-content:center;">
    <div style="background:#111; border:2px solid #ff2d78; border-radius:14px;
                padding:40px; max-width:400px; width:90%; text-align:center;
                box-shadow: 0 0 30px #ff2d7888;">
        <div style="font-size:4rem; margin-bottom:15px;">✅</div>
        <h2 style="color:#ff2d78; margin-bottom:10px;">¡Compra Exitosa!</h2>
        <p style="color:#aaa; margin-bottom:8px;">Gracias por tu compra.</p>
        <p style="color:#aaa; font-size:0.9rem; margin-bottom:25px;">
            Total pagado: <strong style="color:#ff2d78;">S/ {{ number_format($total, 2) }}</strong>
        </p>
        <form action="/carrito/vaciar" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary" style="width:100%; padding:12px;">
                🏠 Volver al catálogo
            </button>
        </form>
    </div>
</div>

<script>
function cerrarModal() {
    document.getElementById('modal-compra').style.display = 'none';
}

function formatarTarjeta(input) {
    let val = input.value.replace(/\D/g, '').substring(0, 16);
    input.value = val.replace(/(.{4})/g, '$1 ').trim();
}

function formatarFecha(input) {
    let val = input.value.replace(/\D/g, '').substring(0, 4);
    if (val.length >= 2) val = val.substring(0,2) + '/' + val.substring(2);
    input.value = val;
}

function procesarCompra() {
    const titular    = document.getElementById('titular').value.trim();
    const numero     = document.getElementById('numero').value.replace(/\s/g,'');
    const vencimiento= document.getElementById('vencimiento').value.trim();
    const cvv        = document.getElementById('cvv').value.trim();

    if (!titular || numero.length < 16 || vencimiento.length < 5 || cvv.length < 3) {
        alert('⚠️ Por favor completa todos los campos correctamente.');
        return;
    }

    document.getElementById('modal-compra').style.display = 'none';
    document.getElementById('modal-exito').style.display  = 'flex';
}
</script>

@endif
@endsection