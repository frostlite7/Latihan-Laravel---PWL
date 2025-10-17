<x-layouts.app>
    <div class="m-5">
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-light mb-5"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#000000"><path d="m313-440 224 224-57 56-320-320 320-320 57 56-224 224h487v80H313Z"/></svg></a>
        <h1>Edit Data Mahasiswa</h1>
        <form method="POST" action="{{ route('mahasiswa.update', $mahasiswa->id) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nim" class="form-label">NIM</label>
                <input type="number" class="form-control" name="nim" value="{{ $mahasiswa->nim }}" disabled>
            </div>
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" name="nama" value="{{ $mahasiswa->nama }}">
        </div>
        <div class="mb-3">
            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
            <input type="text" class="form-control" name="tempat_lahir" value="{{ $mahasiswa->tempat_lahir }}">
        </div>
        <div class="mb-3">
            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
            <input type="date" class="form-control" name="tanggal_lahir" value="{{ $mahasiswa->tanggal_lahir }}">
        </div>
        <div class="mb-3">
        <label for="">Jurusan</label>
        @if ($mahasiswa->jurusan_id == 1)
        <div class="form-check">
        <input class="form-check-input" type="radio" name="jurusan_id" value="1" checked>
        <label class="form-check-label" for="bd">
            Bisnis Digital
        </label>
        </div>
        <div class="form-check">
        <input class="form-check-input" type="radio" name="jurusan_id" value="2">
        <label class="form-check-label" for="kwu">
            Kewirausahaan
        </label>
        </div>
        <div class="form-check">
        <input class="form-check-input" type="radio" name="jurusan_id" value="3">
        <label class="form-check-label" for="sti">
            Sistem dan Teknologi Informasi
        </label>
        </div>
        @elseif ($mahasiswa->jurusan_id == 2)
          <div class="form-check">
        <input class="form-check-input" type="radio" name="jurusan_id" value="1">
        <label class="form-check-label" for="bd">
            Bisnis Digital
        </label>
        </div>
        <div class="form-check">
        <input class="form-check-input" type="radio" name="jurusan_id" value="2" checked>
        <label class="form-check-label" for="kwu">
            Kewirausahaan
        </label>
        </div>
        <div class="form-check">
        <input class="form-check-input" type="radio" name="jurusan_id" value="3">
        <label class="form-check-label" for="sti">
            Sistem dan Teknologi Informasi
        </label>
        </div>
        @else
        <div class="form-check">
        <input class="form-check-input" type="radio" name="jurusan_id" value="1">
        <label class="form-check-label" for="bd">
            Bisnis Digital
        </label>
        </div>
        <div class="form-check">
        <input class="form-check-input" type="radio" name="jurusan_id" value="2">
        <label class="form-check-label" for="kwu">
            Kewirausahaan
        </label>
        </div>
        <div class="form-check">
        <input class="form-check-input" type="radio" name="jurusan_id" value="3" checked>
        <label class="form-check-label" for="sti">
            Sistem dan Teknologi Informasi
        </label>
        </div>
        @endif
        </div>
        <div class="mb-3">
            <label for="angkatan" class="form-label">Angkatan</label>
            <input type="number" class="form-control" name="angkatan" value="{{ $mahasiswa->angkatan }}">
        </div>
        <div class="mb-3">
            <label for="jlh_sks" class="form-label">Jumlah SKS</label>
            <input type="number" class="form-control" name="jlh_sks" value="{{ $mahasiswa->jlh_sks }}">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <button class="btn btn-secondary" type="reset">Clear</button>

        </form>
    </div>
</x-layouts.app>


