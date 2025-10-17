<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Matakuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mks = Matakuliah::all();
        return view('matakuliah.index', [
            'mks' => $mks,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $dosens = Dosen::all();
        return view('matakuliah.create', [
            'dosens' => $dosens,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
        'kode_mk' => 'required|string|max:20|unique:matakuliahs,kode_mk',
        'nama' => 'required|string|max:100',
        'dosen_id' => 'required|exists:dosens,id',
        'sks' => 'required|integer|min:1|max:10',
        'semester' => 'required|integer|min:1|max:14',
        ], [
        'kode_mk.required' => 'Kode matakuliah wajib diisi.',
        'kode_mk.unique' => 'Kode matakuliah sudah ada.',
        'nama.required' => 'Nama matakuliah wajib diisi.',
        'dosen_id.required' => 'Dosen pengampu wajib dipilih.',
        'dosen_id.exists' => 'Dosen yang dipilih tidak valid.',
        'sks.required' => 'SKS wajib diisi.',
        'sks.min' => 'SKS minimal 1.',
        'sks.max' => 'SKS maksimal 10.',
        'semester.required' => 'Semester wajib diisi.',
        'semester.min' => 'Semester minimal 1.',
        'semester.max' => 'Semester maksimal 14.',
        ]);
        Matakuliah::create($validated);

        return redirect()->route('matakuliah.index');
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
        $mk = Matakuliah::find($id);
        return view('matakuliah.edit', [
            'mk' => $mk,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
        'kode_mk' => 'required|string|max:20|unique:matakuliahs,kode_mk,' . $id,
        'nama' => 'required|string|max:100',
        'dosen_id' => 'required|exists:dosens,id',
        'sks' => 'required|integer|min:1|max:10',
        'semester' => 'required|integer|min:1|max:14',
        ], [
        'kode_mk.required' => 'Kode matakuliah wajib diisi.',
        'kode_mk.unique' => 'Kode matakuliah sudah digunakan.',
        'nama.required' => 'Nama matakuliah wajib diisi.',
        'dosen_id.required' => 'Dosen pengampu wajib dipilih.',
        'dosen_id.exists' => 'Dosen yang dipilih tidak valid.',
        'sks.required' => 'SKS wajib diisi.',
        'sks.min' => 'SKS minimal 1.',
        'sks.max' => 'SKS maksimal 10.',
        'semester.required' => 'Semester wajib diisi.',
        'semester.min' => 'Semester minimal 1.',
        'semester.max' => 'Semester maksimal 14.',
        ]);
        Matakuliah::find($id)->update($validated);

        return redirect()->route('matakuliah.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Matakuliah::find($id)->delete();
        return redirect()->route('matakuliah.index');
    }
}
