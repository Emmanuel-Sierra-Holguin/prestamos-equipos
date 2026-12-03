@if ($errors->any())
    <div style="background: #ffeaea; border: 1px solid #e09999; padding: 10px; margin-bottom: 12px;">
        <strong>Revisa los siguientes errores:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@csrf

<div style="margin-bottom: 12px;">
    <label for="codigo_equipo">Código de equipo / puesto:</label><br>
    <input
        id="codigo_equipo"
        type="text"
        name="codigo_equipo"
        value="{{ old('codigo_equipo', $prestamo->codigo_equipo) }}"
        maxlength="40"
        required
    >
</div>

<div style="margin-bottom: 12px;">
    <label for="equipo_o_sala">Equipo o sala de cómputo:</label><br>
    <input
        id="equipo_o_sala"
        type="text"
        name="equipo_o_sala"
        value="{{ old('equipo_o_sala', $prestamo->equipo_o_sala) }}"
        maxlength="120"
        required
    >
</div>

<div style="margin-bottom: 12px;">
    <label for="solicitante">Solicitante:</label><br>
    <input
        id="solicitante"
        type="text"
        name="solicitante"
        value="{{ old('solicitante', $prestamo->solicitante) }}"
        maxlength="120"
        required
    >
</div>

<div style="margin-bottom: 12px;">
    <label for="ficha_o_area">Ficha / Área (opcional):</label><br>
    <input
        id="ficha_o_area"
        type="text"
        name="ficha_o_area"
        value="{{ old('ficha_o_area', $prestamo->ficha_o_area) }}"
        maxlength="40"
    >
</div>

<button type="submit">{{ $buttonText ?? 'Guardar' }}</button>