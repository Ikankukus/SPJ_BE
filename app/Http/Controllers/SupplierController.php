<?php

namespace App\Http\Controllers;

use App\Models\supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SupplierController extends Controller
{
    public function index()
    {
        $supplier = Supplier::all();
        return response()->json($supplier);
    }

    public function show($id)
    {
        $supplier = Supplier::find($id);
        return response()->json($supplier);
    }

    public function store(Request $request)
    {
        $rules = [
            'nama_supplier' => 'required',
            'nama_pemilik' => 'required',
            'email_supplier' => 'required|email',
            'no_hp_supplier' => 'required',
            'alamat_supplier' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
            ], 400);
        }

        $supplier = Supplier::create([
            'nama_supplier' => $request->nama_supplier,
            'nama_pemilik' => $request->nama_pemilik,
            'email_supplier' => $request->email_supplier,
            'no_hp_supplier' => $request->no_hp_supplier,
            'alamat_supplier' => $request->alamat_supplier,
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Supplier created successfully',
            'data' => $supplier,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $supplier = Supplier::find($id);

        if (!$supplier) {
            return response()->json([
                'status' => false,
                'message' => 'Supplier not found',
            ], 404);
        }

        $rules = [
            'nama_supplier' => 'sometimes|required',
            'nama_pemilik' => 'sometimes|required',
            'email_supplier' => 'sometimes|required|email',
            'no_hp_supplier' => 'sometimes|required',
            'alamat_supplier' => 'sometimes|required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
            ], 400);
        }

        $supplier->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Supplier updated successfully',
            'data' => $supplier,
        ], 200);
    }

    public function destroy($id)
    {
        $supplier = Supplier::find($id);

        if (!$supplier) {
            return response()->json([
                'status' => false,
                'message' => 'Supplier not found',
            ], 404);
        }

        $supplier->delete();

        return response()->json([
            'status' => true,
            'message' => 'Supplier deleted successfully',
        ], 200);
    }
}
