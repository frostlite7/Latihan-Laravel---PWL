<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mahasiswa = Mahasiswa::all();
        return view('mahasiswa.index', [
            'mahasiswas' => $mahasiswa,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mahasiswa.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $validated = $request->validate([
        'nim' => 'required|string|max:20|unique:mahasiswas,nim',
        'nama' => 'required|string|max:100',
        'tempat_lahir' => 'required|string|max:100',
        'tanggal_lahir' => 'required|date|before_or_equal:today',
        'jurusan_id' => 'required|exists:jurusans,id',
        'angkatan' => 'required|integer|min:2000|max:' . date('Y'),
        'jlh_sks' => 'required|integer|min:0|max:200',
        ], [
        'nim.required' => 'NIM wajib diisi.',
        'nim.unique' => 'NIM sudah terdaftar.',
        'nim.max' => 'NIM maksimal 20 karakter.',
        'nama.required' => 'Nama wajib diisi.',
        'nama.max' => 'Nama maksimal 100 karakter.',
        'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
        'tempat_lahir.max' => 'Tempat lahir maksimal 100 karakter.',
        'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
        'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
        'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh di masa depan.',
        'jurusan_id.required' => 'Jurusan wajib dipilih.',
        'jurusan_id.exists' => 'Jurusan yang dipilih tidak valid.',
        'angkatan.required' => 'Angkatan wajib diisi.',
        'angkatan.integer' => 'Angkatan harus berupa angka.',
        'angkatan.min' => 'Angkatan minimal tahun 2000.',
        'angkatan.max' => 'Angkatan tidak boleh melebihi tahun sekarang.',
        'jlh_sks.required' => 'Jumlah SKS wajib diisi.',
        'jlh_sks.integer' => 'Jumlah SKS harus berupa angka.',
        'jlh_sks.min' => 'Jumlah SKS minimal 0.',
        'jlh_sks.max' => 'Jumlah SKS maksimal 200.',
    ]);

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswa.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $mahasiswa = Mahasiswa::find($id);
        return view('mahasiswa.show', [
            'mahasiswa' => $mahasiswa
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mahasiswa = Mahasiswa::find($id);
        return view('mahasiswa.edit', [
            'mahasiswa' => $mahasiswa
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    $validated = $request->validate([
        'nama' => 'required|string|max:100',
        'tempat_lahir' => 'required|string|max:100',
        'tanggal_lahir' => 'required|date|before_or_equal:today',
        'jurusan_id' => 'required|exists:jurusans,id',
        'angkatan' => 'required|integer|min:2000|max:' . date('Y'),
        'jlh_sks' => 'required|integer|min:0|max:200',
        ], [
        'nama.required' => 'Nama wajib diisi.',
        'nama.max' => 'Nama maksimal 100 karakter.',
        'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
        'tempat_lahir.max' => 'Tempat lahir maksimal 100 karakter.',
        'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
        'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
        'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh di masa depan.',
        'jurusan_id.required' => 'Jurusan wajib dipilih.',
        'jurusan_id.exists' => 'Jurusan yang dipilih tidak valid.',
        'angkatan.required' => 'Angkatan wajib diisi.',
        'angkatan.integer' => 'Angkatan harus berupa angka.',
        'angkatan.min' => 'Angkatan minimal tahun 2000.',
        'angkatan.max' => 'Angkatan tidak boleh melebihi tahun sekarang.',
        'jlh_sks.required' => 'Jumlah SKS wajib diisi.',
        'jlh_sks.integer' => 'Jumlah SKS harus berupa angka.',
        'jlh_sks.min' => 'Jumlah SKS minimal 0.',
        'jlh_sks.max' => 'Jumlah SKS maksimal 200.',
    ]);

    Mahasiswa::find($id)->update($validated);

    return redirect()->route('mahasiswa.index');
    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Mahasiswa::find($id)->delete();
        return redirect()->route('mahasiswa.index');
    }
}
