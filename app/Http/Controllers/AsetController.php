<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Departemen;
use Illuminate\Http\Request;

class AsetController extends Controller
{
    public function index()
    {
        $aset = Aset::with('departemen')->get();

        return view('aset.index', compact('aset'));
    }

    public function create()
    {
        $aset = new Aset();

        $daftarJenis = ['PC', 'Laptop'];
        $daftarDep = Departemen::all();
        $daftarStatus = ['Aktif', 'Rusak', 'Perbaikan'];

        return view('aset.form', compact(
            'aset',
            'daftarJenis',
            'daftarDep',
            'daftarStatus'
        ));
    }

    public function store(Request $request)
    {
        Aset::create($this->ambilDataAset($request));

        return redirect()->route('aset.index')
            ->with('sukses', 'Data aset berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $aset = Aset::findOrFail($id);

        $daftarJenis = ['PC', 'Laptop'];
        $daftarDep = Departemen::all();
        $daftarStatus = ['Aktif', 'Rusak', 'Perbaikan'];

        return view('aset.form', compact(
            'aset',
            'daftarJenis',
            'daftarDep',
            'daftarStatus'
        ));
    }

    public function update(Request $request, $id)
    {
        $aset = Aset::findOrFail($id);
        $aset->update($this->ambilDataAset($request));

        return redirect()->route('aset.index')
            ->with('sukses', 'Data aset berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $aset = Aset::findOrFail($id);
        $aset->delete();

        return redirect()->route('aset.index')
            ->with('sukses', 'Data aset berhasil dihapus!');
    }

    private function ambilDataAset(Request $request)
    {
        $request->validate([
            'nama_aset'       => 'required',
            'jenis'           => 'required',
            'merek'           => 'required',
            'nama_departemen' => 'required|exists:departemen,nama_departemen',
            'status'          => 'required',
        ], [
            'nama_departemen.exists' => 'Departemen tidak ditemukan, pilih dari daftar.',
        ]);

        $departemen = Departemen::where('nama_departemen', $request->nama_departemen)->first();

        return [
            'nama_aset'     => $request->nama_aset,
            'jenis'         => $request->jenis,
            'merek'         => $request->merek,
            'status'        => $request->status,
            'id_departemen' => $departemen->id,
        ];
    }
}
