<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KelasController extends Controller
{
    public function create()
    {
        return view('kelas.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:50',
            'jurusan' => 'required|string|max:50',
            'nama_wali_kelas' => 'required|string|min:3|max:100',
        ]);

        $input = $request->all();
        unset($input['_token']);

        $status = DB::table('t_kelas')->insert($input);

        if ($status) {
            return redirect('/kelas')->with('success', 'Data berhasil ditambahkan');
        } else {
            return redirect('/kelas/create')->with('error', 'Data gagal ditambahkan');
        }
    }

    public function index()
    {
        $data_kelas = DB::table('t_kelas')->get();
        return view('kelas.daftar_kelas', ['kelas' => $data_kelas]);
    }

    public function edit($id)
    {
        $kelas = DB::table('t_kelas')->find($id);
        return view('kelas.form', ['kelas' => $kelas]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:50',
            'jurusan' => 'required|string|max:50',
            'nama_wali_kelas' => 'required|string|min:3|max:100',
        ]);

        $input = $request->except(['_token', '_method']);

        $status = DB::table('t_kelas')->where('id', $id)->update($input);

        if ($status) {
            return redirect('/kelas')->with('success', 'Data berhasil diupdate');
        } else {
            return redirect("/kelas/{$id}/edit")->with('error', 'Data gagal diupdate');
        }
    }

    public function destroy($id)
    {
        $status = DB::table('t_kelas')->where('id', $id)->delete();

        if ($status) {
            return redirect('/kelas')->with('success', 'Data berhasil dihapus');
        } else {
            return redirect('/kelas')->with('error', 'Data gagal dihapus');
        }
    }
}
