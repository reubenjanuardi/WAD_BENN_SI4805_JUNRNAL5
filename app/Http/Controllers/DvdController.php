<?php

namespace App\Http\Controllers;

use App\Models\Dvd;
use App\Http\Resources\DvdResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DvdController extends Controller
{
    /**
     * ===========1================
     * Buat fungsi index yang mengembalikan semua data dvd
     */
    public function index()
    {
        // ambil semua data dvd
        // $dvds = ....
        $dvds = Item::all();

        // return koleksi dvd
        // return ....
        return ItemResource::colletion($dvds);

    }

    /**
     * ===========2================
     * Buat fungsi store untuk menambahkan data dvd baru
     */
    public function store(Request $request)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'director' => 'required|string|max:255',
            'year' => 'required|integer',
            
        ]);

        if ($validator->fails()) {
            return response()->json([
                // 'success' => false,
                'message' => 'Please check your request',
                // 'errors' => ....
                'errors' => $validator->errors()
            ], 422);
        }

        // Buat data dvd
        // $dvd = ....
        $dvd = Dvd::create($validator->validated());

        // return dvd yang dibuat sebagai resource
        // return ....
        return (new DvdResource($dvd))
                    ->additional(['message' => 'Dvd created successfully'])
                    ->response()
                    ->setStatusCode(201);

    }

    /**
     * ===========3================
     * Buat fungsi show untuk menampilkan satu data dvd berdasarkan ID
     */
    public function show(string $id)
    {
        // Cari data dvd berdasarkan ID
        // $dvd = ....
        $dvd = Dvd::find($id);

        if (!$dvd) {
            return response()->json([ 'message' => 'Dvd not found'
                // 'success' => false,

                // 'message' => ....
            ], 404);
        }

        // return dvd sebagai resource
        // return ....
        return new DvdResource($dvd);
    }

    /**
     * ===========4================
     * Buat fungsi update untuk mengubah data dvd yang ada
     */
    public function update(Request $request, string $id)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'director' => 'sometimes|required|string|max:255',
            'year' => 'sometimes|required|integer',
            
        ]);

        // Cari data dvd berdasarkan ID
        // $dvd = ....
        $dvd = Dvd::find($id);

        if (!$dvd) {
            return response()->json([ 'message' => 'Item not found'
                // 'success' => false,
               
                // 'message' => ....
            ], 404);
        }


        if ($validator->fails()) {
            return response()->json([
                // 'success' => false,
                'message' => 'Please check your request',
                // 'errors' => ....
                'errors' => $validator->errors()
            ], 422);
        }

        // Update data dvd
        // $dvd->....
        $dvd->update($validator->validated());

        // return dvd yang diupdate sebagai resource
        // return ....
         return (new DvdResource($dvd))
                    ->additional(['message' => 'Dvd updated successfully'])
                    ->response()
                    ->setStatusCode(200);
    }

    /**
     * ===========5================
     * Buat fungsi destroy untuk menghapus data dvd
     */
    public function destroy(string $id)
    {
        // Cari data dvd berdasarkan ID
        // $dvd = ....
        $dvd = Dvd::find($id);

        if (!$dvd) {
            return response()->json([ 'message' => 'Item not found'
                // 'success' => false,
                // 'message' => ....
            ], 404);
        }
        $dvd->delete();

        // Hapus data dvd
        // $dvd->....
        return response()->json(['message' => 'Dvd deleted succsessfully'], 200);

        // return message sukses
        // return ....
    }
}
