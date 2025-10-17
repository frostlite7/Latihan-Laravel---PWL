<x-layouts.app>
        <div class="m-5">
        <div class="d-flex flex-row align-items-center justify-content-between">
        <h1>Matakuliah</h1>
        <a href="{{ route('matakuliah.create') }}" class="btn btn-dark">Tambah Matakuliah</a>
        </div>
        <br>
        <table class="table table-striped table-striped-columns">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kode Matakuliah</th>
                    <th>Matakuliah</th>
                    <th>Dosen</th>
                    <th>SKS</th>
                    <th>Semester</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mks as $mk)
                <tr>
                    <td scope="row">{{ $mk['id'] }}</td>
                    <td>{{ $mk['kode_mk'] }}</td>
                    <td>{{ $mk['nama'] }}</td>
                    <td>{{ $mk['dosen_id'] }}</td>
                    <td>{{ $mk['sks'] }}</td>
                    <td>{{ $mk['semester'] }}</td>    
                    <td>
                    <div class="d-flex justify-content-evenly">
                    <a href="{{ route('matakuliah.edit', $mk->id) }}" class="btn btn-warning">Update</a>
                    <form method="POST" action="{{ route('matakuliah.destroy', $mk->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger" type="submit">Delete</button>
                    </form>
                    </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.app>