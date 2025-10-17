<x-layouts.app>
        <div class="m-5">
        <div class="d-flex flex-row align-items-center justify-content-between">
        <h1>Data Mahasiswa</h1>
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-dark">Tambah Mahasiswa</a>
        </div>
        <br>
        <table class="table table-striped table-striped-columns">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Tempat Lahir</th>
                    <th>Tanggal Lahir</th>
                    <th>Jurusan</th>
                    <th>Angkatan</th>
                    <th>Jumlah SKS</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mahasiswas as $mahasiswa)
                <tr>
                    <td scope="row">{{ $mahasiswa['id'] }}</td>
                    <td>{{ $mahasiswa['nim'] }}</td>
                    <td><a class="link-dark link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" href="{{ route('mahasiswa.show', $mahasiswa->id) }}">{{ $mahasiswa['nama'] }}</a></td>
                    <td>{{ $mahasiswa['tempat_lahir'] }}</td>    
                    <td>{{ $mahasiswa['tanggal_lahir'] }}</td>
                    <td>{{ $mahasiswa->jurusan->nama }}</td>
                    <td>{{ $mahasiswa['angkatan'] }}</td>
                    <td>{{ $mahasiswa['jlh_sks'] }}</td>
                    <td>
                    <div class="d-flex justify-content-evenly">
                    <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="btn btn-warning">Update</a>
                    <form method="POST" action="{{ route('mahasiswa.destroy', $mahasiswa->id) }}">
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