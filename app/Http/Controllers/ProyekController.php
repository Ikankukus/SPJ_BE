<?php

namespace App\Http\Controllers;

use App\Models\proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProyekController extends Controller
{
    public function index()
    {
        $proyek = Proyek::all();
        return response()->json($proyek);
    }

    public function show($id)
    {
        $proyek = Proyek::find($id);
        return response()->json($proyek);
    }

    public function store(Request $request)
    {
        $rules = [
            'jenis_proyek' => 'required',
            'nama_proyek' => 'required',
            'lokasi_proyek' => 'required',
            'pelaksana_proyek' => 'required',
            'anggaran_proyek' => 'required|numeric',
            'tgl_mulai_proyek' => 'required|date',
            'tgl_selesai_proyek' => 'required|date',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
            ], 400);
        }
        $proyek = Proyek::create([
            'jenis_proyek' => $request->jenis_proyek,
            'nama_proyek' => $request->nama_proyek,
            'lokasi_proyek' => $request->lokasi_proyek,
            'pelaksana_proyek' => $request->pelaksana_proyek,
            'anggaran_proyek' => $request->anggaran_proyek,
            'tgl_mulai_proyek' => $request->tgl_mulai_proyek,
            'tgl_selesai_proyek' => $request->tgl_selesai_proyek,
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Proyek created successfully',
            'data' => $proyek,
        ], 201);

    }

    public function update(Request $request, $id)
    {
        $proyek = Proyek::find($id);
        if (!$proyek) {
            return response()->json([
                'status' => false,
                'message' => 'Proyek not found',
            ], 404);
        }
        $rules = [
            'jenis_proyek' => 'sometimes|required',
            'nama_proyek' => 'sometimes|required',
            'lokasi_proyek' => 'sometimes|required',
            'pelaksana_proyek' => 'sometimes|required',
            'anggaran_proyek' => 'sometimes|required|numeric',
            'tgl_mulai_proyek' => 'sometimes|required|date',
            'tgl_selesai_proyek' => 'sometimes|required|date',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
            ], 400);
        }
        $proyek->update($request->all());
        return response()->json([
            'status' => true,
            'message' => 'Proyek updated successfully',
            'data' => $proyek,
        ], 200);
    }

    public function destroy($id)
    {
        $proyek = Proyek::find($id);
        if (!$proyek) {
            return response()->json([
                'status' => false,
                'message' => 'Proyek not found',
            ], 404);
        }
        $proyek->delete();
        return response()->json([
            'status' => true,
            'message' => 'Proyek deleted successfully',
        ], 200);
    }
}
