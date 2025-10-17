<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Illuminate\Http\Request;

class MahasiswaMatakuliahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id)
    {
        $mahasiswa = Mahasiswa::find($id);
        $matakuliahs = Matakuliah::all();
        return view('matakuliah.assign.create', [
            'mahasiswa' => $mahasiswa,
            'matakuliahs' => $matakuliahs,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, string $id)
    {
    $validated = $request->validate([
        'mk_id' => 'required|array',
        'mk_id.*' => 'exists:matakuliahs,id',
    ], [
        'mk_id.required' => 'Silahkan pilih mata kuliah.',
        'mk_id.array' => 'Data mata kuliah tidak valid.',
        'mk_id.*.exists' => 'Salah satu mata kuliah yang dipilih tidak valid.',
    ]);

    $mahasiswa = Mahasiswa::find($id);
    $jumlahSksMahasiswa = $mahasiswa->jlh_sks;

    $totalSksBaru = Matakuliah::whereIn('id', $request->mk_id)->get()->sum('sks');

    if ($totalSksBaru > $jumlahSksMahasiswa) {
        return redirect()->back()
            ->withErrors(['mk_id' => 'Total SKS yang diambil melebihi batas SKS mahasiswa (' . $mahasiswa->jlh_sks . ' SKS).'])
            ->withInput();
    }

    $mahasiswa->matakuliahs()->sync($validated['mk_id']);

    return redirect()->route('mahasiswa.show', $id);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
