<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    public function index()
    {
        $prestamos = Prestamo::latest()->paginate(10);

        return view('prestamos.index', compact('prestamos'));
    }

    public function create()
    {
        return view('prestamos.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'codigo_equipo' => ['required', 'string', 'max:40', 'unique:prestamos,codigo_equipo'],
            'equipo_o_sala' => ['required', 'string', 'max:120'],
            'solicitante' => ['required', 'string', 'max:120'],
            'ficha_o_area' => ['nullable', 'string', 'max:40'],
        ]);

        Prestamo::create($data);

        return redirect()
            ->route('prestamos.index')
            ->with('ok', 'Préstamo registrado correctamente.');
    }

    public function show(Prestamo $prestamo)
    {
        abort(404);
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