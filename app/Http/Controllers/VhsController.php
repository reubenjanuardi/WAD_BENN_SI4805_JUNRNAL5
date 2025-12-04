<?php

namespace App\Http\Controllers;

use App\Models\Vhs;
use App\Http\Resources\VhsResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VhsController extends Controller
{
    /**
     * ===========1================
     * Buat fungsi index yang mengembalikan semua data vhs
     */
    public function index()
    {
        // ambil semua data vhs
        // $vhss = ....

        // return koleksi vhs
        // return ....

        $vhss = Vhs::all();

        return VhsResource::collection($vhss);
    }

    /**
     * ===========2================
     * Buat fungsi store untuk menambahkan data vhs baru
     */
    public function store(Request $request)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'director' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . date('Y')
        ]);

        if ($validator->fails()) {
            return response()->json([
                // 'success' => false,
                // 'errors' => ....
                'success' => false,
                'errors' => $validator->errors(),
                'message' => 'Vhs Store Failed'
            ], 422);
        }

        // Buat data vhs
        // $vhs = ....

        $vhs = Vhs::create($validator->validated());

        // return vhs yang dibuat sebagai resource
        // return ....

        return new VhsResource($vhs)
            ->additional(['message' => 'Vhs Store Success', 'success' => true])
            ->response()
            ->setStatusCode(201);

    }

    /**
     * ===========3================
     * Buat fungsi show untuk menampilkan satu data vhs berdasarkan ID
     */
    public function show(string $id)
    {
        // Cari data vhs berdasarkan ID
        // $vhs = ....

        $vhs = Vhs::find($id);

        if (!$vhs) {
            return response()->json([
                // 'success' => false,
                // 'message' => ....
                'success' => false,
                'message' => 'Vhs Not Found'
            ], 404);
        }

        // return vhs sebagai resource
        // return ....
        
        return new VhsResource($vhs)
            ->additional(['message' => 'Vhs Show Success', 'success' => true])
            ->response()
            ->setStatusCode(200);
    }

    /**
     * ===========4================
     * Buat fungsi update untuk mengubah data vhs yang ada
     */
    public function update(Request $request, string $id)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'string|max:255',
            'director' => 'string|max:255',
            'year' => 'integer|min:1900|max:' . date('Y')
        ]);

        // Cari data vhs berdasarkan ID
        // $vhs = ....

        $vhs = Vhs::find($id);

        if (!$vhs) {
            return response()->json([
                // 'success' => false,
                // 'message' => ....
                'success' => false,
                'message' => 'Vhs Not Found'
            ], 404);
        }


        if ($validator->fails()) {
            return response()->json([
                // 'success' => false,
                // 'errors' => ....
                'success' => false,
                'errors' => $validator->errors(),
                'message' => 'Vhs Update Failed'
            ], 422);
        }

        // Update data vhs
        // $vhs->....

        $vhs->update($validator->validated());

        // return vhs yang diupdate sebagai resource
        // return ....

        return new VhsResource($vhs)
            ->additional(['message' => 'Vhs Update Success', 'success' => true])
            ->response()
            ->setStatusCode(200);
    }

    /**
     * ===========5================
     * Buat fungsi destroy untuk menghapus data vhs
     */
    public function destroy(string $id)
    {
        // Cari data vhs berdasarkan ID
        // $vhs = ....

        $vhs = Vhs::find($id);

        if (!$vhs) {
            return response()->json([
                // 'success' => false,
                // 'message' => ....
                'success' => false,
                'message' => 'Vhs Not Found'
            ], 404);
        }

        // Hapus data vhs
        // $vhs->....

        $vhs->delete();

        // return message sukses
        // return ....

        return response()->json([
            'success' => true,
            'message' => 'Vhs Delete Success'
        ]);
    }
}
