<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\MedicoRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class MedicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
       $query = Medico::query();

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('nombre', 'like', "%{$search}%")
              ->orWhere('apellido', 'like', "%{$search}%")
              ->orWhere('cedula_profesional', 'like', "%{$search}%");
        });
    }

    $medicos = $query->paginate(10);

    return view('medico.index', compact('medicos'))
        ->with('i', (request()->input('page', 1) - 1) * 10);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $medico = new Medico();

        return view('medico.create', compact('medico'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MedicoRequest $request): RedirectResponse
    {
        Medico::create($request->validated());

        return Redirect::route('medicos.index')
            ->with('success', 'Medico created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $medico = Medico::find($id);

        return view('medico.show', compact('medico'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $medico = Medico::find($id);

        return view('medico.edit', compact('medico'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MedicoRequest $request, Medico $medico): RedirectResponse
    {
        $medico->update($request->validated());

        return Redirect::route('medicos.index')
            ->with('success', 'Psicologo updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Psicologo::find($id)->delete();

        return Redirect::route('medicos.index')
            ->with('success', 'Psicologo deleted successfully');
    }
}
