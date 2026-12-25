@extends('layouts.backend')

@section('content')
<div class="container">
    <h3>Data Mahasiswa</h3>
    <a href="/tambahmahasiswa" type="button" class="btn btn-success mt-4"> Tambah Data + </a>
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('mahasiswa') }}" method="GET" class="mt-3 mb-3">
        <div class="input-group mt-4">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari mahasiswa...">
        <button type="submit" class="btn btn-primary">Cari</button>
        @if(request('search'))
            <a href="{{ route('mahasiswa') }}" class="btn btn-secondary">Reset</a>
        @endif
        </div>
    </form>


    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Prodi</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
         

            @foreach ($datas as $data)
            <tr>
                <th scope="row">{{ $datas->firstItem() + $loop->index }}</th>
                <td>{{ $data->nama }}</td>
                <td>{{ $data->nim }}</td>
                <td>{{ $data->prodi }}</td>
                <td>{{ $data->email }}</td>
                <td>{{ $data->nohp }}</td>
                <td><img src="images/{{ $data->foto }}"width="100"></td>

                <td>
                    <a href="/tampildata/{{ $data->id }}" type="button" class="btn btn-primary">Edit</a>
                    <a href="/deletedata/{{ $data->id }}" type="button" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Delete</a>
                </td>
            </tr>

         
        @endforeach

        </tbody>
        </table>
        {{ $datas->links()}}
        </div>

        @endsection

