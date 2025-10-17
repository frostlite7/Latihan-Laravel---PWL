<x-layouts.app>
  <div class="m-5">
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-light mb-5"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#000000"><path d="m313-440 224 224-57 56-320-320 320-320 57 56-224 224h487v80H313Z"/></svg></a>
    <table class="table">
  <tbody>
    <tr>
      <th scope="row">Nama</th>
      <td>{{ $mahasiswa->nama }}</td>
    </tr>
    <tr>
      <th scope="row">NIM</th>
      <td>{{ $mahasiswa->nim }}</td>
    </tr>
    <tr>
      <th scope="row">Tempat Lahir</th>
      <td>{{ $mahasiswa->tempat_lahir }}</td>
    </tr>
    <tr>
      <th scope="row">Tanggal Lahir</th>
      <td>{{ $mahasiswa->tanggal_lahir }}</td>
    </tr>
    <tr>
      <th scope="row">Jurusan</th>
      <td>{{ $mahasiswa->jurusan->nama }}</td>
    </tr>
    <tr>
      <th scope="row" class="align-middle">Matakuliah</th>
      <td class="d-flex justify-content-between align-items-center">
        @foreach ($mahasiswa->matakuliahs as $items)
        {{ $items->nama }}({{ $items->sks  }} SKS); 
        @endforeach
        {{-- {{ $mahasiswa->matakuliahs->pluck('nama')->join('; ') }} --}}
        <a href="{{ route('mahasiswa.ambil-matakuliah.create', $mahasiswa->id) }}" class="btn btn-dark">Pilih Matakuliah</a>
      </td>
    </tr>
    <tr>
      <th scope="row">Angkatan</th>
      <td>{{ $mahasiswa->angkatan }}</td>
    </tr>
    <tr>
      <th scope="row">Jumlah SKS</th>
      <td>{{ $mahasiswa->jlh_sks }}</td>
    </tr>
  </tbody>
</table>
</div>
</x-layouts.app>