<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dosens = Dosen::all();
        return view('dosen.index', [
            'dosens' => $dosens,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dosen.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nidn' => 'required|string|max:15|unique:dosens,nidn,',
            'nama' => 'required|string|max:100',
            'jurusan_id' => 'required|exists:jurusans,id',
            'email' => 'required|email|max:100|unique:dosens,email,',
            'no_hp' => 'required|string|max:15',
            ], [
            'nidn.required' => 'NIDN wajib diisi.',
            'nidn.unique' => 'NIDN sudah terdaftar.',
            'nama.required' => 'Nama wajib diisi.',
            'jurusan_id.required' => 'Jurusan wajib dipilih.',
            'jurusan_id.exists' => 'Jurusan tidak ditemukan.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'no_hp.required' => 'No. HP wajib diisi.',
        ]);
        Dosen::create($validated);

        return redirect()->route('dosen.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $dosen = Dosen::find($id);
        return view('dosen.show', [
            'dosen' => $dosen
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $dosen = Dosen::find($id);
        return view('dosen.edit', [
            'dosen' => $dosen
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    $validated = $request->validate([
        'nidn' => 'required|string|max:15|unique:dosens,nidn,' . $id,
        'nama' => 'required|string|max:100',
        'jurusan_id' => 'required|exists:jurusans,id',
        'email' => 'required|email|max:100|unique:dosens,email,' . $id,
        'no_hp' => 'required|string|max:15',
        ], [
        'nidn.required' => 'NIDN wajib diisi.',
        'nidn.unique' => 'NIDN sudah terdaftar.',
        'nama.required' => 'Nama wajib diisi.',
        'jurusan_id.required' => 'Jurusan wajib dipilih.',
        'jurusan_id.exists' => 'Jurusan tidak ditemukan.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email sudah digunakan.',
        'no_hp.required' => 'No. HP wajib diisi.',
    ]);

    $dosen = Dosen::findOrFail($id)->update($validated);

    return redirect()->route('dosen.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Dosen::find($id)->delete();
        return redirect()->route('dosen.index');
    }
}
