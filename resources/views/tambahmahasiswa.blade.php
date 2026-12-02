
@extends('layouts.backend')

@section('content')

    <div class="container">
        <div class="text-center mb-4">
            <h1>Tambah Mahasiswa</h1>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">

                        <form action="/insertmahasiswa" method="POST" enctype="multipart/form-data">
                            @csrf

    
                            <div class="mb-3">
                                <label for="nama" class="form-label">
                                    Nama
                                </label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="nama"
                                    name="nama"
                                >
                            </div>

                            
                            <div class="mb-3">
                                <label for="nim" class="form-label">
                                    NIM
                                </label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="nim"
                                    name="nim"
                                >
                            </div>

                            
                            <div class="mb-3">
                                <label for="prodi" class="form-label">
                                    Program Studi
                                </label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="prodi"
                                    name="prodi"
                                >
                            </div>


                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    Email
                                </label>
                                <input
                                    type="email"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                >
                            </div>

                   
                            <div class="mb-3">
                                <label for="nohp" class="form-label">
                                    No. HP
                                </label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="nohp"
                                    name="nohp"
                                >
                            </div>

                           
                            <div class="mb-3">
                                <label for="foto" class="form-label">
                                    Foto
                                </label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="foto"
                                    name="foto"
                                    accept="image/*"
                                >
                            </div>

                     
                            <button type="submit" class="btn btn-primary">
                                Submit
                            </button>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
