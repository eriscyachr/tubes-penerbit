<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PenerbitResource;
use App\Models\Penerbit;
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    // GET /api/penerbit -> 200
    public function index()
    {
        return PenerbitResource::collection(Penerbit::all());
    }

    // POST /api/penerbit -> 201 (422 kalau validasi gagal)
    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        return new PenerbitResource(Penerbit::create($data));
    }

    // GET /api/penerbit/{penerbit} -> 200 (404 kalau tidak ada)
    public function show(Penerbit $penerbit)
    {
        return new PenerbitResource($penerbit);
    }

    // PUT /api/penerbit/{penerbit} -> 200
    public function update(Request $request, Penerbit $penerbit)
    {
        $penerbit->update($request->validate($this->aturan()));

        return new PenerbitResource($penerbit);
    }

    // DELETE /api/penerbit/{penerbit} -> 204
    public function destroy(Penerbit $penerbit)
    {
        $penerbit->delete();

        return response()->noContent();
    }

    private function aturan(): array
    {
        return [
            'nama'    => 'required|max:255',
            'kontak'  => 'required|max:100',
            'alamat'  => 'required',
            'wilayah' => 'required|max:100',
        ];
    }
}
