<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;

class LapanganController extends Controller
{
    public function index()
    {
        $lapangans = Lapangan::all();

        return view('lapangan.index', compact('lapangans'));
    }
    public function create()
{
    return view('lapangan.create');
}

    public function store(Request $request)
{
    Lapangan::create([
        'nama_lapangan' => $request->nama_lapangan,
        'jenis' => $request->jenis,
        'harga' => $request->harga,
        'status' => $request->status
    ]);
    
    public function edit($id)
{
    $lapangan = Lapangan::findOrFail($id);
    return view('lapangan.edit', compact('lapangan'));
}

public function update(Request $request, $id)
{
    $lapangan = Lapangan::findOrFail($id);

    $lapangan->update([
        'nama_lapangan' => $request->nama_lapangan,
        'jenis' => $request->jenis,
        'harga' => $request->harga,
        'status' => $request->status
    ]);

}

    public function destroy($id)
{
    Lapangan::destroy($id);
    return redirect('/lapangan');
}
}
