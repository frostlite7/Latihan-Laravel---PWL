<x-layouts.app>
        <div class="m-5">
        <a href="{{ route('matakuliah.index') }}" class="btn btn-light mb-5"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#000000"><path d="m313-440 224 224-57 56-320-320 320-320 57 56-224 224h487v80H313Z"/></svg></a>
        <h1>Edit Matakuliah</h1>
        <form method="POST" action="{{ route('matakuliah.update', $mk->id) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="kode_mk" class="form-label">Kode Matakuliah</label>
                <input type="text" class="form-control" name="kode_mk" value="{{ $mk->kode_mk }}">
            </div>
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" name="nama" value="{{ $mk->nama }}">
            </div>
            <div class="mb-3">
                <label for="dosen_id" class="form-label">Dosen</label>
                <input type="number" class="form-control" name="dosen_id" value="{{ $mk->dosen_id }}">
            </div>
            <div class="mb-3">
                <label for="sks" class="form-label">SKS</label>
                <input type="number" class="form-control" name="sks" value="{{ $mk->sks }}">
            </div>
            <div class="mb-3">
                <label for="semester" class="form-label">Semester</label>
                <input type="number" class="form-control" name="semester" value="{{ $mk->semester }}">
            </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <button class="btn btn-secondary" type="reset">Clear</button>
        </form>
    </div>
</x-layouts.app>
