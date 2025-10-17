<x-layouts.app>
        <div class="m-5">
        <a href="{{ route('matakuliah.index') }}" class="btn btn-light mb-5"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#000000"><path d="m313-440 224 224-57 56-320-320 320-320 57 56-224 224h487v80H313Z"/></svg></a>
        <h1>Create Matakuliah</h1>
        <form method="POST" action="{{ route('matakuliah.store') }}">
        @csrf
        <div class="mb-3">
            <label for="kode_mk" class="form-label">Kode Matakuliah</label>
            <input type="text" class="form-control" name="kode_mk">
        </div>
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Matakuliah</label>
            <input type="text" class="form-control" name="nama">
        </div>
        <div class="mb-3">
        <label for="dosen_id" class="form-label">Pilih Dosen</label>
        <select class="form-select" aria-label="Default select example" name="dosen_id">
            <option selected>Dosen</option>
            @foreach ($dosens as $dosen)
            <option value="{{ $dosen->id  }}">{{ $dosen->nama }}</option>
            @endforeach
        </select>
        </div>
        <div class="mb-3">
            <label for="sks" class="form-label">SKS</label>
            <input type="number" class="form-control" name="sks">
        </div>
        <div class="mb-3">
            <label for="semester" class="form-label">Semester</label>
            <input type="number" class="form-control" name="semester">
        </div>
        <button type="submit" class="btn btn-primary">Create</button>
        <button class="btn btn-secondary" type="reset">Batal</button>
        </form>
    </div>
</x-layouts.app>
