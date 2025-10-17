<x-layouts.app>
    <div class="m-5">
        <a href="{{ route('dosen.index') }}" class="btn btn-light mb-5"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#000000"><path d="m313-440 224 224-57 56-320-320 320-320 57 56-224 224h487v80H313Z"/></svg></a>
        <h1>Edit Data Dosen</h1>
        <form method="POST" action="{{ route('dosen.update', $dosen->id) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nidn" class="form-label">NIDN</label>
                <input type="number" class="form-control" name="nidn" value="{{ $dosen->nidn }}">
            </div>
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" name="nama" value="{{ $dosen->nama }}">
        </div>
                <div class="mb-3">
        <label for="">Jurusan</label>
        @if ($dosen->jurusan_id == 1)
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
        @elseif ($dosen->jurusan_id == 2)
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
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" name="email" value="{{ $dosen->email }}">
        </div>
        <div class="mb-3">
            <label for="no_hp" class="form-label">No HP</label>
            <input type="tel" class="form-control" name="no_hp" value="{{ $dosen->no_hp }}">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <button class="btn btn-secondary" type="reset">Clear</button>
        </div>
        </form>
    </div>
</x-layouts.app>


