<x-layouts.app>
<div class="m-5">
  <a href="{{ route('dosen.index') }}" class="btn btn-light mb-5"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#000000"><path d="m313-440 224 224-57 56-320-320 320-320 57 56-224 224h487v80H313Z"/></svg></a>
    <table class="table">
  <tbody>
    <tr>
      <th scope="row">Nama</th>
      <td>{{ $dosen->nama }}</td>
    </tr>
    <tr>
      <th scope="row">NIDN</th>
      <td>{{ $dosen->nidn }}</td>
    </tr>
    <tr>
      <th scope="row">Email</th>
      <td>{{ $dosen->email }}</td>
    </tr>
    <tr>
      <th scope="row">No HP</th>
      <td>{{ $dosen->no_hp }}</td>
    </tr>
    <tr>
      <th scope="row">Jurusan</th>
      <td>{{ $dosen->jurusan->nama }}</td>
    </tr>
  </tbody>
</table>
</div>
</x-layouts.app>


