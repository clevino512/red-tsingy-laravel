<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
{
    public function index()
    {
        return response()->json(Role::all());
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'       => 'required|string|unique:roles,name',
            'guard_name' => 'nullable|string|in:web,api',
        ], [
            'name.required' => 'Le nom du rôle est obligatoire.',
            'name.unique'   => 'Ce rôle existe déjà.',
            'guard_name.in' => 'Le guard doit être soit web, soit api.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $data['guard_name'] = $data['guard_name'] ?? 'web';

        $role = Role::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Rôle créé avec succès',
            'data'    => $role,
        ]);
    }

    public function destroy($id)
    {
        $role = Role::find($id);

        if (!$role) {
            return response()->json([
                'success' => false,
                'message' => 'Rôle introuvable',
            ], 404);
        }

        $role->delete();

        return response()->json([
            'success' => true,
            'message' => 'Rôle supprimé avec succès',
        ]);
    }
}
