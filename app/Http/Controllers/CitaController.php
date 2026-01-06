<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Paciente;
use App\Models\Medico;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\CitaRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Carbon\Carbon;

class CitaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {

        $query = Cita::with(['paciente', 'medico']);

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {

            // Buscar en PACIENTE
            $q->whereHas('paciente', function ($qp) use ($search) {
                $qp->where('nombre', 'like', "%{$search}%")
                   ->orWhere('apellido', 'like', "%{$search}%");
            })

            // O buscar en Medico
            ->orWhereHas('medico', function ($qs) use ($search) {
                $qs->where('nombre', 'like', "%{$search}%")
                   ->orWhere('apellido', 'like', "%{$search}%")
                   ->orWhere('cedula_profesional', 'like', "%{$search}%");
            });
        });
    }

    $citas = $query->paginate(10);

    return view('cita.index', compact('citas'))
        ->with('i', ($request->input('page', 1) - 1) * $citas->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $cita = new Cita();
        $cita->fecha = $request->get('fecha'); // 👈 viene del calendario

        $pacientes = Paciente::all(); // Obtener todos los pacientes para el select
        $medico = Medico::all(); // Obtener todos los medicos para el select
        return view('cita.create', compact('cita','pacientes', 'medicos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CitaRequest $request): RedirectResponse
    {
          // 1️⃣ Validar los datos
          $request->validate([
            'fecha' => 'required|date',                  // YYYY-MM-DD
            'hora' => 'required|date_format:H:i',        // HH:MM
            'paciente_id' => 'required|exists:pacientes,id',
            'psicologo_id' => 'required|exists:psicologos,id',
            'motivo_consulta' => 'required|string|max:255',
            'estado' => 'required|string|max:255',
        ]);

        // 2️⃣ Preparar los datos para guardar
        $data = $request->all();
        $data['hora'] = Carbon::createFromFormat('H:i', $data['hora'])->format('H:i:s');

        // 3️⃣ Crear la cita
        $cita = Cita::create($data);

        // 4️⃣ Redirigir con mensaje de éxito
        return redirect()->route('citas.index')->with('success', 'Cita creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $cita = Cita::find($id);

        return view('cita.show', compact('cita'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $cita = Cita::find($id);
        $pacientes = Paciente::all(); // Obtener todos los pacientes para el select
        $medicos = Medico::all(); // Obtener todos los medicos para el select
        return view('cita.edit',compact('cita','pacientes', 'medicos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CitaRequest $request, Cita $cita): RedirectResponse
    {
        $cita->update($request->validated());

        return Redirect::route('citas.index')
            ->with('success', 'Cita updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Cita::find($id)->delete();

        return Redirect::route('citas.index')
            ->with('success', 'Cita deleted successfully');
    }

    ## calendario

    
 public function calendarView(): View
{
    return view('cita.calendar');
}

public function calendarEvents()
{
    $citas = Cita::with(['paciente', 'medico'])->get();

    return response()->json(
        $citas->map(function ($cita) {
            return [
                'id'    => $cita->id,
                'title' => $cita->paciente->nombre . ' - ' . $cita->medico->nombre,
                'start' => $cita->fecha . 'T' . $cita->hora,
                'url'   => route('citas.show', $cita->id),
            ];
        })
    );
}
}
