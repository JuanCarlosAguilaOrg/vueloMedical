<?php

namespace App\Http\Controllers;

use App\Models\HistorialClinico;
use App\Models\Paciente;
use App\Models\Cita;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\HistorialClinicoRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class HistorialClinicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = HistorialClinico::with(['paciente', 'cita']);

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {

            // Buscar por PACIENTE
            $q->whereHas('paciente', function ($qp) use ($search) {
                $qp->where('nombre', 'like', "%{$search}%")
                   ->orWhere('apellido', 'like', "%{$search}%");
            })

            // O buscar por CITA
            ->orWhereHas('cita', function ($qc) use ($search) {
                $qc->where('id', 'like', "%{$search}%")
                   ->orWhere('fecha', 'like', "%{$search}%");
            });
        });
    }

    $historialClinicos = $query->paginate(10);

    // Selects (NO se tocan)
    $pacientes = Paciente::all();
    $citas = Cita::all();

    return view('historial-clinico.index', compact('historialClinicos', 'pacientes', 'citas'))
        ->with('i', ($request->input('page', 1) - 1) * $historialClinicos->perPage());    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $historialClinico = new HistorialClinico();
        $pacientes = Paciente::all(); // Obtener todos los pacientes para el select
        $citas = Cita::all(); // Obtener todas las citas para el select
        return view('historial-clinico.create', compact('historialClinico', 'pacientes', 'citas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HistorialClinicoRequest $request): RedirectResponse
    {
        HistorialClinico::create($request->validated());

        return Redirect::route('historial-clinicos.index')
            ->with('success', 'HistorialClinico created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $historialClinico = HistorialClinico::find($id);

        return view('historial-clinico.show', compact('historialClinico'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $historialClinico = HistorialClinico::find($id);
        $pacientes = Paciente::all(); // Obtener todos los pacientes para el select
        $citas = Cita::all(); // Obtener todas las citas para el select
        return view('historial-clinico.edit', compact('historialClinico', 'pacientes', 'citas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HistorialClinicoRequest $request, HistorialClinico $historialClinico): RedirectResponse
    {
        $historialClinico->update($request->validated());

        return Redirect::route('historial-clinicos.index')
            ->with('success', 'HistorialClinico updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        HistorialClinico::find($id)->delete();

        return Redirect::route('historial-clinicos.index')
            ->with('success', 'HistorialClinico deleted successfully');
    }
}
