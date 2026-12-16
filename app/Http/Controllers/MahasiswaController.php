<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index()
    {
        $datas = Mahasiswa::all();

        return view('mahasiswa', compact('datas'));
    }

    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }

    public function insertmahasiswa(Request $request)
    {

        // $validatedData = $request->validate([
        //     [
        //         'nim' => ['required', 'nim', Rule::unique('mahasiswas', 'nim')],
        //         'email' => ['required', 'email', Rule::unique('mahasiswas', 'email')],
        //         'nohp' => ['required', 'numeric', Rule::unique('mahasiswas', 'nohp')],
        //     ]
        // ]);

        mahasiswa::create($request->all());

        return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Ditambahkan');

    }


    public function getMahasiswa($id)
    {
        $data = Mahasiswa::findOrFail($id);


        return view('tampilmahasiswa', compact('data'));

    }

    public function editmahasiswa(Request $request, $id)
    {
        $data = Mahasiswa::findOrFail($id);

        $data->update($request->all());

        return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Diupdate');
    }

    public function deletedata($id)
    {
        $data = Mahasiswa::findOrFail($id);

        $data->delete();

        return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Dihapus');
    }

}
