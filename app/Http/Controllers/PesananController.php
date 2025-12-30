<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PesananController extends Controller
{
    public function index()
    {
        return response()->json(
            Pesanan::with(['proyek', 'supplier', 'materials'])->get()
        );
    }

    public function show($id)
    {
        $pesanan = Pesanan::with(['proyek', 'supplier', 'materials'])
            ->find($id);

        if (!$pesanan) {
            return response()->json([
                'status' => false,
                'message' => 'Pesanan not found'
            ], 404);
        }

        return response()->json($pesanan);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'proyek_id'   => 'required|exists:proyeks,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'total_harga' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
            ], 400);
        }

        $pesanan = Pesanan::create([
            'proyek_id'   => $request->proyek_id,
            'supplier_id' => $request->supplier_id,
            'total_harga' => $request->total_harga ?? 0,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'RAB / Pesanan berhasil dibuat',
            'data' => $pesanan,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $pesanan = Pesanan::find($id);

        if (!$pesanan) {
            return response()->json([
                'status' => false,
                'message' => 'Pesanan not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'proyek_id'   => 'sometimes|required|exists:proyeks,id',
            'supplier_id' => 'sometimes|required|exists:suppliers,id',
            'total_harga' => 'sometimes|required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
            ], 400);
        }

        $pesanan->update(
            $request->only(['proyek_id', 'supplier_id', 'total_harga'])
        );

        return response()->json([
            'status' => true,
            'message' => 'Pesanan berhasil diperbarui',
            'data' => $pesanan,
        ]);
    }

    public function destroy($id)
    {
        $pesanan = Pesanan::find($id);

        if (!$pesanan) {
            return response()->json([
                'status' => false,
                'message' => 'Pesanan not found'
            ], 404);
        }

        $pesanan->delete();

        return response()->json([
            'status' => true,
            'message' => 'Pesanan berhasil dihapus'
        ]);
    }
}
