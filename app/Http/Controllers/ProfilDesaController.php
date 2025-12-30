<?php

namespace App\Http\Controllers;

use App\Models\profil_desa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProfilDesaController extends Controller
{
    public function index()
    {
        $profil_desa = profil_desa::all();
        return response()->json($profil_desa);
    }

    public function show($id)
    {
        $profil_desa = profil_desa::find($id);
        return response()->json($profil_desa);
    }

    public function store(Request $request)
    {
        $rules = [
            'nama_desa' => 'required',
            'alamat_desa' => 'required',
            'nama_kepala_desa' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
            ], 400);
        }
        $profil_desa = profil_desa::create([
            'nama_desa' => $request->nama_desa,
            'alamat_desa' => $request->alamat_desa,
            'nama_kepala_desa' => $request->nama_kepala_desa,
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Profil Desa created successfully',
            'data' => $profil_desa,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $profil_desa = profil_desa::find($id);

        if (!$profil_desa) {
            return response()->json([
                'status' => false,
                'message' => 'Profil Desa not found',
            ], 404);
        }

        $rules = [
            'nama_desa' => 'sometimes|required',
            'alamat_desa' => 'sometimes|required',
            'nama_kepala_desa' => 'sometimes|required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
            ], 400);
        }

        $profil_desa->update($request->only([
            'nama_desa',
            'alamat_desa',
            'nama_kepala_desa',
        ]));

        return response()->json([
            'status' => true,
            'message' => 'Profil Desa updated successfully',
            'data' => $profil_desa,
        ], 200);
    }

    public function destroy($id)
    {
        $profil_desa = profil_desa::find($id);

        if (!$profil_desa) {
            return response()->json([
                'status' => false,
                'message' => 'Profil Desa not found',
            ], 404);
        }

        $profil_desa->delete();

        return response()->json([
            'status' => true,
            'message' => 'Profil Desa deleted successfully',
        ], 200);
    }

}
