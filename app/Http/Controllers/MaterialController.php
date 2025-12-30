<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MaterialController extends Controller
{
    public function index()
    {
        return response()->json(
            Material::with('pesanan')->get()
        );
    }

    public function show($id)
    {
        $material = Material::with('pesanan')->find($id);

        if (!$material) {
            return response()->json([
                'status' => false,
                'message' => 'Material not found'
            ], 404);
        }

        return response()->json($material);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pesanan_id'     => 'required|exists:pesanans,id',
            'nama_material'  => 'required|string',
            'harga_material' => 'required|numeric|min:0',
            'satuan_material'=> 'required|string',
            'total_material' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
            ], 400);
        }

        $material = Material::create([
            'pesanan_id'      => $request->pesanan_id,
            'nama_material'   => $request->nama_material,
            'harga_material'  => $request->harga_material,
            'satuan_material' => $request->satuan_material,
            'total_material'  => $request->total_material,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Material berhasil ditambahkan',
            'data' => $material,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $material = Material::find($id);

        if (!$material) {
            return response()->json([
                'status' => false,
                'message' => 'Material not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_material'   => 'sometimes|required|string',
            'harga_material'  => 'sometimes|required|numeric|min:0',
            'satuan_material' => 'sometimes|required|string',
            'total_material'  => 'sometimes|required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
            ], 400);
        }

        $material->update(
            $request->only([
                'nama_material',
                'harga_material',
                'satuan_material',
                'total_material'
            ])
        );

        return response()->json([
            'status' => true,
            'message' => 'Material berhasil diperbarui',
            'data' => $material,
        ]);
    }

    public function destroy($id)
    {
        $material = Material::find($id);

        if (!$material) {
            return response()->json([
                'status' => false,
                'message' => 'Material not found'
            ], 404);
        }

        $material->delete();

        return response()->json([
            'status' => true,
            'message' => 'Material berhasil dihapus'
        ]);
    }
}