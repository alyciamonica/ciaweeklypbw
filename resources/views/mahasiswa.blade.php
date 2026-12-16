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
            <?php $no = 1; ?>

            @foreach ($datas as $data)
            <tr>
                <th>{{ $no }}</th>
                <td>{{ $data->nama }}</td>
                <td>{{ $data->nim }}</td>
                <td>{{ $data->prodi }}</td>
                <td>{{ $data->email }}</td>
                <td>{{ $data->nohp }}</td>
                <td>{{ $data->foto }}</td>

                <td>
                    <a href="/tampildata/{{ $data->id }}" type="button" class="btn btn-primary">Edit</a>
                    <a href="/deletedata/{{ $data->id }}" type="button" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Delete</a>
                </td>
            </tr>

           <?php $no++; ?>
        @endforeach

        </tbody>
        </table>
        </div>

        @endsection

