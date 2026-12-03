<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUpdatePrestamoRequest;
use App\Models\Prestamo;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $prestamos = Prestamo::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($subquery) use ($q) {
                    $subquery
                        ->where('codigo_equipo', 'like', "%{$q}%")
                        ->orWhere('equipo_o_sala', 'like', "%{$q}%")
                        ->orWhere('solicitante', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('prestamos.index', compact('prestamos', 'q'));
    }

    public function create()
    {
        $prestamo = new Prestamo();

        return view('prestamos.create', compact('prestamo'));
    }

    public function store(StoreUpdatePrestamoRequest $request)
    {
        Prestamo::create($request->validated());

        return redirect()
            ->route('prestamos.index')
            ->with('ok', 'Préstamo creado correctamente.');
    }

    public function edit(Prestamo $prestamo)
    {
        return view('prestamos.edit', compact('prestamo'));
    }

    public function update(StoreUpdatePrestamoRequest $request, Prestamo $prestamo)
    {
        $prestamo->update($request->validated());

        return redirect()
            ->route('prestamos.index')
            ->with('ok', 'Préstamo actualizado correctamente.');
    }

    public function destroy(Prestamo $prestamo)
    {
        $prestamo->delete();

        return redirect()
            ->route('prestamos.index')
            ->with('ok', 'Préstamo eliminado correctamente.');
    }
}