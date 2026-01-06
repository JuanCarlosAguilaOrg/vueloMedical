<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Response;

class ClienteController extends Controller
{
    /**
     * Listar todos los clientes paginados.
     */
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 20);
        $clientes = Cliente::paginate($perPage);

        return response()->json($clientes);
    }

    /**
     * Mostrar un cliente específico por ID.
     */
    public function show($id)
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            return response()->json([
                'error' => 'Cliente no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json($cliente);
    }

    /**
     * Crear un nuevo cliente.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'correo_contacto' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'plan' => 'nullable|in:basico,pro,enterprise',
            'estado' => 'nullable|in:activo,suspendido,deuda,cancelado',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $cliente = Cliente::create($validator->validated());

        return response()->json($cliente, Response::HTTP_CREATED);
    }

    /**
     * Actualizar un cliente existente.
     */
    public function update(Request $request, $id)
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            return response()->json([
                'error' => 'Cliente no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        $validator = Validator::make($request->all(), [
            'nombre' => 'sometimes|required|string|max:255',
            'correo_contacto' => 'nullable|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'plan' => 'nullable|in:basico,pro,enterprise',
            'estado' => 'nullable|in:activo,suspendido,deuda,cancelado',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $cliente->update($validator->validated());

        return response()->json($cliente);
    }

    /**
     * Eliminar un cliente.
     */
    public function destroy($id)
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            return response()->json([
                'error' => 'Cliente no encontrado'
            ], Response::HTTP_NOT_FOUND);
        }

        $cliente->delete();

        return response()->json([
            'message' => 'Cliente eliminado correctamente'
        ]);
    }
}
