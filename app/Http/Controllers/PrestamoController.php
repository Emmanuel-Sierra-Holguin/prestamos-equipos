<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    public function index()
    {
        return view('prestamos.index');
    }

    public function create()
    {
        return view('prestamos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo_equipo' => ['required', 'string', 'max:40'],
            'equipo_o_sala' => ['required', 'string', 'max:120'],
            'solicitante' => ['required', 'string', 'max:120'],
        ]);

        return redirect()
            ->route('prestamos.index')
            ->with('ok', 'Préstamo recibido (simulado en Semana 2)');
    }

    public function edit(Prestamo $prestamo)
    {
        abort(404);
    }

    public function update(Request $request, Prestamo $prestamo)
    {
        abort(404);
    }

    public function destroy(Prestamo $prestamo)
    {
        abort(404);
    }
}