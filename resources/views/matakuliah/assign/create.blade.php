<x-layouts.app>
        <div class="m-5">
        <a href="{{ route('mahasiswa.show', $mahasiswa->id) }}" class="btn btn-light mb-5"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#000000"><path d="m313-440 224 224-57 56-320-320 320-320 57 56-224 224h487v80H313Z"/></svg></a>
        <h1>Tambah Matakuliah: {{ $mahasiswa->name  }}</h1>
        <form method="POST" action="{{ route('mahasiswa.ambil-matakuliah.store', $mahasiswa->id) }}">
        @csrf
        @foreach ($matakuliahs as $matakuliah)
        <div class="input-group mb-5">
            <div class="input-group-text">
                <input 
                    class="form-check-input mt-0" 
                    type="checkbox" 
                    value="{{ $matakuliah->id }}" 
                    name="mk_id[]" 
                    aria-label="Checkbox for {{ $matakuliah->nama }}"
                    @if($mahasiswa->matakuliahs->contains('id', $matakuliah->id)) checked @endif
                >
            </div>
            <input 
                type="text" 
                class="form-control" 
                aria-label="Text input with checkbox" 
                disabled 
                value="{{ $matakuliah->nama }} ({{ $matakuliah->sks }} SKS)"
            >
        </div>
        @endforeach
        <button type="submit" class="btn btn-primary">Ubah</button>
        <button class="btn btn-secondary" type="reset">Batal</button>
        </form>
    </div>
</x-layouts.app>
