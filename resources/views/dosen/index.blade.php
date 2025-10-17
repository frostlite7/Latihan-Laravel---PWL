<x-layouts.app>
    <div class="m-5">
        <div class="d-flex flex-row align-items-center justify-content-between">
        <h1>Data Dosen</h1>
        <a href="{{ route('dosen.create') }}" class="btn btn-dark">Tambah Dosen</a>
        </div>
        <br>
        <table class="table table-striped table-striped-columns">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NIDN</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dosens as $dosen)
                <tr>
                    <td scope="row">{{ $dosen['id'] }}</td>
                    <td>{{ $dosen['nidn'] }}</td>
                    <td><a class="link-dark link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" href="{{ route('dosen.show', $dosen->id) }}">{{ $dosen['nama'] }}</a></td>
                    <td>{{ $dosen->jurusan->nama }}</td>
                    <td>{{ $dosen['email'] }}</td> 
                    <td>{{ $dosen['no_hp'] }}</td>
                    <td>
                    <div class="d-flex justify-content-evenly">
                    <a href="{{ route('dosen.edit', $dosen->id) }}" class="btn btn-warning">Update</a>
                    <form method="POST" action="{{ route('dosen.destroy', $dosen->id) }}">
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


