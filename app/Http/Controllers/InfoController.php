<?php

namespace App\Http\Controllers;

use App\Models\Info;
use App\Models\Cabang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InfoController extends Controller
{
    /**
     * Menampilkan daftar Info.
     */
    public function index()
    {
        if (Auth::user()->role == "headadmin") {

            $info = Info::with('cabang')->get(); // Mengambil data info dengan relasi cabang
        } else {
            $info = Info::with('cabang')->where('cabang_id', Auth::user()->cabang_id)->get(); // Mengambil data info dengan relasi cabang
        }
        return view('info', compact('info'));
    }

    /**
     * Menampilkan form tambah Info.
     */
    public function create()
    {
        if (Auth::user()->role == "headadmin") {
            $cabang = Cabang::all();
        } else {
            $cabang = Cabang::where('id', Auth::user()->cabang_id)->get();
        }
        return view('info-create', compact('cabang'));
    }

    /**
     * Menyimpan data Info ke database.
     */
    public function store(Request $request)
    {
        if ($request->name == 'video') {

            $request->validate([
                'name' => 'required|string|max:255',
                'video1' => 'required|file|mimes:mp4,mov,avi', // max 100MB
                'cabang_id' => 'required|exists:cabangs,id',
            ]);
            // dd($request->cabang_id);
            $videoPath = $request->file('video1')->store('video', 'public');
            $fileName = basename($videoPath);
            $request->file('video1')->move(public_path('video'), $fileName);
            Info::create([
                'name' => $request->name,
                'value1' => $fileName,
                'cabang_id'=> $request->cabang_id
            ]);
        } else {
            $request->validate([
                'name' => 'required|string|max:255',
                'value1' => 'required|string|max:255',
                'value2' => 'nullable|string|max:255',
                'cabang_id' => 'required|exists:cabangs,id',
            ]);
            Info::create($request->only(['name', 'value1', 'value2','cabang_id']));
        }


        return redirect()->route('info.index')->with('success', 'Info berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail Info (mencegah error 404).
     */
    public function show($id)
    {
        $info = Info::with('cabang')->find($id);

        if (!$info) {
            return redirect()->route('info.index')->with('error', 'Info tidak ditemukan.');
        }

        return view('info-show', compact('info'));
    }

    /**
     * Menampilkan form edit Info.
     */
    public function edit($id)
    {
        $info = Info::find($id);
        $cabang = Cabang::all();

        if (!$info) {
            return redirect()->route('info.index')->with('error', 'Info tidak ditemukan.');
        }

        return view('info-edit', compact('info', 'cabang'));
    }

    /**
     * Mengupdate data Info.
     */
    public function update(Request $request, $id)
    {
        $info = Info::find($id);

        if (!$info) {
            return redirect()->route('info.index')->with('error', 'Info tidak ditemukan.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'value1' => 'required|string',
            'value2' => 'required|string',
        ]);

        $info->fill($request->only(['name', 'value1', 'value2']))->save();

        return redirect()->route('info.index')->with('success', 'Info berhasil diperbarui.');
    }

    /**
     * Menghapus Info dari database.
     */
    public function destroy($id)
    {
        $info = Info::find($id);

        if (!$info) {
            return redirect()->route('info.index')->with('error', 'Info tidak ditemukan.');
        }

        $info->delete();

        return redirect()->route('info.index')->with('success', 'Info berhasil dihapus.');
    }
}
