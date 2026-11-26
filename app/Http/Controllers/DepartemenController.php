<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use Illuminate\Http\Request;

class DepartemenController extends Controller
{
    public function index()
    {
        $departemen = Departemen::all();

        return view('departemen.index', compact('departemen'));
    }

    public function create()
    {
        $departemen = new Departemen();

        return view('departemen.form', compact('departemen'));
    }

    public function store(Request $request)
    {
        Departemen::create($this->validasi($request));

        return redirect()->route('departemen.index')
            ->with('sukses', 'Data departemen berhasil ditambahkan!');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $departemen = Departemen::findOrFail($id);

        return view('departemen.form', compact('departemen'));
    }

    public function update(Request $request, $id)
    {
        $departemen = Departemen::findOrFail($id);
        $departemen->update($this->validasi($request));

        return redirect()->route('departemen.index')
            ->with('sukses', 'Data departemen berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $departemen = Departemen::findOrFail($id);

        if ($departemen->aset()->exists()) {
            return redirect()->route('departemen.index')
            ->with('eror', 'Departemen tidak bisa di hapus karena masih memiliki aset');
        }

        return redirect()->route('departemen.index')
            ->with('sukses', 'Data departemen berhasil dihapus!');
    }

    private function validasi(Request $request)
    {
        return $request->validate([
            'nama_departemen'   => 'required',
            'lokasi'            => 'required',
            'penanggung_jawab'  => 'required',
        ]);
    }
}
