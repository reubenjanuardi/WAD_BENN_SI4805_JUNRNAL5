<?php

namespace App\Http\Controllers;

use App\Models\Cassette;
use App\Http\Resources\CassetteResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CassetteController extends Controller
{
    /**
     * ===========1================
     * Buat fungsi index yang mengembalikan semua data cassette
     */
    public function index()
    {
        // ambil semua data cassette
        // $cassettes = ....

        // return koleksi cassette
        // return ....
        $cassettes = cassette::all();
        return CassetteResource::collection($item);
    }

    /**
     * ===========2================
     * Buat fungsi store untuk menambahkan data cassette baru
     */
    public function store(Request $request)
    {
        // Request body berisi title, artist dan year
        $validator = Validator::make($request->all(), [
            'title'=> 'required|string|max:255',
            'artist'=> 'nullable|string',
            'year'=> 'required|integer|min :0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success'=>  'please check your request',
                'error'=>$validator->errors()
                // 'success' => false,
                // 'errors' => ....
            ], 422);
        }
$cassette = cassette::create($validator->validated());
return (new CassetteResource($cassette))
->additiona;(['message'=> 'item created successfully'])
->response()
->setStatusCode(201);
        // Buat data cassette
        // $cassette = ....

        // return cassette yang dibuat sebagai resource
        // return ....
    }

    /**
     * ===========3================
     * Buat fungsi show untuk menampilkan satu data cassette berdasarkan ID
     */
    public function show(string $id)
    {
        $cassette = Cassette::find($id);
        // Cari data cassette berdasarkan ID
        // $cassette = ....

        if (!$cassette) {
            return response()->json(['message' => 'item not found'
                // 'success' => false,
                // 'message' => ....
            ], 404);
            return new CassetteResource($cassette);
        }

        // return cassette sebagai resource
        // return ....
    }

    /**
     * ===========4================
     * Buat fungsi update untuk mengubah data cassette yang ada
     */
    public function update(Request $request, string $id)
    {
        // Request body berisi title, artist dan year
        $validator = Validator::make($request->all(), [
            'title'=> 'sometimes|required|string|max:255',
            'artist'=> 'sometimes|nullable|string',
            'year'=> 'sometimes|required|integer|min:0',
            
        ]);

        // Cari data cassette berdasarkan ID
        // $cassette = ....

        if (!$cassette) {
            return response()->json([ 'message'=> 'item not found'
                // 'success' => false,
                // 'message' => ....
            ], 404);
        }


        if ($validator->fails()) {
            return response()->json([
                'message'=> 'please check your request',
                'errors'=>$validator->errors()
                // 'success' => false,
                // 'errors' => ....
            ], 422);
        }
        $cassette -> update ($validator->validated());
        return (new CassetteResource($cassette))
        -> additional(['message'=>'item updated successfully'])
        -> response()
        -> setStatusCode(200);

        // Update data cassette
        // $cassette->....

        // return cassette yang diupdate sebagai resource
        // return ....
    }

    /**
     * ===========5================
     * Buat fungsi destroy untuk menghapus data cassette
     */
    public function destroy(string $id)
    {
        $cassette = cassette::find($id);
        // Cari data cassette berdasarkan ID
        // $cassette = ....

        if (!$cassette) {
            return response()->json([ 'message'=> 'item not found'
                // 'success' => false,
                // 'message' => ....
            ], 404);
        }
        $cassette->delete();
        return response()-> json(['message'=> 'item deleted  successfully'],200);

        // Hapus data cassette
        // $cassette->....

        // return message sukses
        // return ....
    }
}
