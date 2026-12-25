<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\File;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $datas = Mahasiswa::when($search, function ($query, $search)
        {
            return $query->where('nama', 'like', "%{$search}%")
                         ->orWhere('nim', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%")
                         ->orWhere('nohp', 'like', "%{$search}%");
        })->latest()->paginate(5)->withQueryString();
        return view('mahasiswa', compact('datas', 'search'));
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

        $input = $request->except('foto');

        if ($request->hasFile('foto'))
        {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $input['foto'] = $filename;
        }

        mahasiswa::create($input);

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

        $input = $request->except('foto');

        if ($request->hasFile('foto'))
        {
            if ($data->foto && File::exists(public_path('images/' . $data->foto)))
            {
                File::delete(public_path('images/' . $data->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $input['foto'] = $filename;
        }

        $data->update($input);

        return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Diupdate');
    }

    public function deletedata($id)
    {
        $data = Mahasiswa::findOrFail($id);

        $data->delete();

        return redirect()->route('mahasiswa')->with('success', 'Data Berhasil Dihapus');
    }

}
