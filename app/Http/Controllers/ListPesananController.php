<?php

namespace App\Http\Controllers;

use App\Models\list_pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ListPesananController extends Controller
{
    public function index()
    {
        $list_pesanan = list_pesanan::with('pesanan', 'material')->get();
        return response()->json($list_pesanan);
    }

    public function show($id)
    {
        $list_pesanan = list_pesanan::find($id)
            ->with('pesanan', 'material')
            ->first();
        return response()->json($list_pesanan);
    }

    public function store(Request $request)
    {
        $rules = [
            'pesanan_id' => 'required|exists:pesanans,id',
            'material_id' => 'required|exists:materials,id',
            'jumlah_material' => 'required|numeric',
            'total_harga_material' => 'required|numeric',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
            ], 400);
        }
        $list_pesanan = list_pesanan::create([
            'pesanan_id' => $request->pesanan_id,
            'material_id' => $request->material_id,
            'jumlah_material' => $request->jumlah_material,
            'total_harga_material' => $request->total_harga_material,
        ]);
        return response()->json([
            'status' => true,
            'message' => 'List Pesanan created successfully',
            'data' => $list_pesanan,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $list_pesanan = list_pesanan::find($id);

        if (!$list_pesanan) {
            return response()->json([
                'status' => false,
                'message' => 'List Pesanan not found',
            ], 404);
        }

        $rules = [
            'pesanan_id' => 'exists:pesanans,id',
            'material_id' => 'exists:materials,id',
            'jumlah_material' => 'numeric',
            'total_harga_material' => 'numeric',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
            ], 400);
        }

        $list_pesanan->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'List Pesanan updated successfully',
            'data' => $list_pesanan,
        ], 200);
    }

    public function destroy($id)
    {
        $list_pesanan = list_pesanan::find($id);

        if (!$list_pesanan) {
            return response()->json([
                'status' => false,
                'message' => 'List Pesanan not found',
            ], 404);
        }

        $list_pesanan->delete();

        return response()->json([
            'status' => true,
            'message' => 'List Pesanan deleted successfully',
        ], 200);
    }
}
