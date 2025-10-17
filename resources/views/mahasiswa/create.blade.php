<x-layouts.app>
    <div class="alert alert-danger">{{ $message }}</div>
    @enderror
        <div class="m-5">
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-light mb-5"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#000000"><path d="m313-440 224 224-57 56-320-320 320-320 57 56-224 224h487v80H313Z"/></svg></a>
        <h1>Create Mahasiswa</h1>
        <form method="POST" action="{{ route('mahasiswa.store') }}">
            @csrf
        <div class="mb-3">
            <label for="nim" class="form-label">NIM</label>
            <input type="number" class="form-control" name="nim">
        </div>
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" name="nama">
        </div>
        <div class="mb-3">
            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
            <input type="text" class="form-control" name="tempat_lahir">
        </div>
        <div class="mb-3">
            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
            <input type="date" class="form-control" name="tanggal_lahir">
        </div>
        <div class="mb-3">
        <label for="">Jurusan</label>
        <div class="form-check">
        <input class="form-check-input" type="radio" name="jurusan_id" value=1>
        <label class="form-check-label" for="bd">
            Bisnis Digital
        </label>
        </div>
        <div class="form-check">
        <input class="form-check-input" type="radio" name="jurusan_id" value=2>
        <label class="form-check-label" for="kwu">
            Kewirausahaan
        </label>
        </div>
        <div class="form-check">
        <input class="form-check-input" type="radio" name="jurusan_id" value=3>
        <label class="form-check-label" for="sti">
            Sistem dan Teknologi Informasi
        </label>
        </div>
        </div>
        <div class="mb-3">
            <label for="angkatan" class="form-label">Angkatan</label>
            <input type="number" class="form-control" name="angkatan">
        </div>
        <div class="mb-3">
            <label for="jls_sks" class="form-label">Jumlah SKS</label>
            <input type="number" class="form-control" name="jlh_sks">
        </div>
        <button type="submit" class="btn btn-primary">Create</button>
        <button class="btn btn-secondary" type="reset">Batal</button>
        </form>
    </div>
</x-layouts.app>
