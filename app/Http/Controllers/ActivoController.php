<?php

namespace App\Http\Controllers;

use App\Models\Activo;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ActivoController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $estado = $request->get('estado');
        $categoriaId = $request->get('categoria_id');

        $query = Activo::with('categoria')->orderByDesc('id');

        if ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('numero_producto', 'like', "%{$q}%")
                    ->orWhere('numero_serie', 'like', "%{$q}%")
                    ->orWhere('ip_actual', 'like', "%{$q}%")
                    ->orWhere('asignado_a', 'like', "%{$q}%");
            });
        }

        if ($estado) {
            $query->where('estado', $estado);
        }

        if ($categoriaId) {
            $query->where('categoria_id', $categoriaId);
        }

        $activos = $query->paginate(10)->withQueryString();
        $categorias = Categoria::orderBy('nombre')->get();

        return view('activos.index', compact('activos', 'categorias', 'q', 'estado', 'categoriaId'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get();
        return view('activos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'numero_producto' => ['required','string','max:30','unique:activos,numero_producto'],
            'numero_serie' => ['required','string','max:80','unique:activos,numero_serie'],
            'ip_actual' => ['nullable','string','max:45'],
            'caracteristicas' => ['nullable','string'],
            'categoria_id' => ['required','exists:categorias,id'],
        ]);

        // Al crear, queda libre por defecto
        $data['estado'] = 'LIBRE';

        Activo::create($data);

        return redirect()->route('activos.index')->with('success', 'Activo registrado correctamente.');
    }

    public function show(Activo $activo)
    {
        $activo->load('categoria');
        return view('activos.show', compact('activo'));
    }

    public function edit(Activo $activo)
    {
        $categorias = Categoria::orderBy('nombre')->get();
        return view('activos.edit', compact('activo', 'categorias'));
    }

    public function update(Request $request, Activo $activo)
    {
        // IMPORTANTE: Folio y Serie NO se editan (regla de negocio)
        $data = $request->validate([
            'ip_actual' => ['nullable','string','max:45'],
            'caracteristicas' => ['nullable','string'],
            'categoria_id' => ['required','exists:categorias,id'],
            'estado' => ['required','in:LIBRE,ASIGNADO,REPARACION,BAJA'],

            // Asignación (editable)
            'tipo_asignacion' => ['nullable','in:PERSONA,DEPARTAMENTO'],
            'asignado_a' => ['nullable','string','max:150'],
        ]);

        // Si no hay asignado_a, forzamos estado LIBRE (evita inconsistencias)
        if (empty($data['asignado_a'])) {
            $data['tipo_asignacion'] = null;
            $data['estado'] = 'LIBRE';
        }

        // Si hay asignación, el estado debe ser ASIGNADO
        if (!empty($data['asignado_a'])) {
            $data['estado'] = 'ASIGNADO';
        }

        $activo->update($data);

        return redirect()->route('activos.show', $activo)->with('success', 'Activo actualizado correctamente.');
    }

    public function destroy(Activo $activo)
    {
        $activo->delete();
        return redirect()->route('activos.index')->with('success', 'Activo eliminado correctamente.');
    }
}

