<?php

namespace App\Http\Controllers;

use App\Models\Penerbit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PenerbitController extends Controller
{
    private function rules(): array
    {
        return [
            'nama'    => 'required|string|max:255',
            'kontak'  => 'required|string|max:100',
            'alamat'  => 'required|string',
            'wilayah' => 'required|string|max:100',
        ];
    }

    // READ (daftar)
    public function index()
    {
        Gate::authorize('viewAny', Penerbit::class);

        $penerbit = Penerbit::all();
        return view('penerbit.index', compact('penerbit'));
    }

    // CREATE (tampilkan form)
    public function create()
    {
        Gate::authorize('create', Penerbit::class);

        return view('penerbit.create');
    }

    // CREATE (simpan ke database)
    public function store(Request $request)
    {
        Gate::authorize('create', Penerbit::class);

        Penerbit::create($request->validate($this->rules()));

        return redirect()->route('penerbit.index')
            ->with('success', 'Data penerbit berhasil ditambahkan.');
    }

    // READ (detail satu data)
    public function show(Penerbit $penerbit)
    {
        Gate::authorize('view', $penerbit);

        return view('penerbit.show', compact('penerbit'));
    }

    // UPDATE (tampilkan form edit)
    public function edit(Penerbit $penerbit)
    {
        Gate::authorize('update', $penerbit);

        return view('penerbit.edit', compact('penerbit'));
    }

    // UPDATE (simpan perubahan)
    public function update(Request $request, Penerbit $penerbit)
    {
        Gate::authorize('update', $penerbit);

        $penerbit->update($request->validate($this->rules()));

        return redirect()->route('penerbit.index')
            ->with('success', 'Data penerbit berhasil diubah.');
    }

    // DELETE (hanya admin, dicek di route DAN di policy)
    public function destroy(Penerbit $penerbit)
    {
        Gate::authorize('delete', $penerbit);

        $penerbit->delete();

        return redirect()->route('penerbit.index')
            ->with('success', 'Data penerbit berhasil dihapus.');
    }
}
