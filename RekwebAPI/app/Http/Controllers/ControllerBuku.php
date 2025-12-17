<?php

namespace App\Http\Controllers;

use Laravel\Lumen\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\Models\Buku;

class ControllerBuku extends Controller
{

    public function create(Request $request)
    {
        $data = $request->all();
        $buku = Buku::create($data);

        return response()->json($buku);
    }
    public function index()
    {
        $buku = Buku::all();
        return response()->json($buku);
    }
    public function detail($id)
    {
        $buku = Buku::find($id);
        if (!$buku) {
            return response()->json(['message' => 'Buku not found'], 404);
        }
        return response()->json($buku);
    }
    public function update(Request $request, $id)
    {
        $buku = Buku::whereId($id)->update([
            'nama_buku' => $request->input('nama_buku'),
            'harga' => $request->input('harga'),
            'deskripsi' => $request->input('deskripsi'),
        ]);
        if ($buku) {
            return response()->json([
                'success' => true,
                'message' => 'Buku updated successfully',
                'data' => $buku
            ], 201);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Buku not found'
            ], 404);
        }
    }

    public function delete($id)
    {
        $buku = Buku::find($id);
        if (!$buku) {
            return response()->json([
                'success' => false,
                'message' => 'Buku not found'
            ], 404);
        }

        $buku->delete();

        return response()->json([
            'success' => true,
            'message' => 'Buku deleted successfully'
        ], 200);
    }
}
