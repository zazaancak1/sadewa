<?php

namespace App\Http\Controllers;

use App\Models\Sadewa;
use Illuminate\Http\Request;

class SadewaController extends Controller
{
    /* =======================
       HALAMAN EKSKUL
    ======================== */

    public function jepang()
    {
        $data = Sadewa::where('ekskul', 'jepang')->get();
        return view('ekskul.jepang', compact('data'));
    }

    public function drumband()
    {
        $data = Sadewa::where('ekskul', 'drumband')->get();
        return view('ekskul.drumband', compact('data'));
    }

    public function fornis()
    {
        $data = Sadewa::where('ekskul', 'fornis')->get();
        return view('ekskul.fornis', compact('data'));
    }

    public function pmr()
    {
        $data = Sadewa::where('ekskul', 'pmr')->get();
        return view('ekskul.pmr', compact('data'));
    }

    public function voli()
    {
        $data = Sadewa::where('ekskul', 'voli')->get();
        return view('ekskul.voli', compact('data'));
    }

    public function bola()
    {
        $data = Sadewa::where('ekskul', 'bola')->get();
        return view('ekskul.bola', compact('data'));
    }

    public function tahfidz()
    {
        $data = Sadewa::where('ekskul', 'tahfidz')->get();
        return view('ekskul.tahfidz', compact('data'));
    }

    public function tari()
    {
        $data = Sadewa::where('ekskul', 'tari')->get();
        return view('ekskul.tari', compact('data'));
    }

    public function pramuka()
    {
        $data = Sadewa::where('ekskul', 'pramuka')->get();
        return view('ekskul.pramuka', compact('data'));
    }

    /* =======================
       HOME
    ======================== */
    public function home()
    {
        return view('home');
    }

    /* =======================
       CRUD SADEWA
    ======================== */

    public function index()
    {
        $data = Sadewa::all();
        return view('sadewa.index', compact('data'));
    }

    public function create()
    {
        return view('sadewa.create');
    }

    public function store(Request $request)
    {
    // 🔥 pastikan ekskul lowercase & konsisten
    $ekskul = strtolower($request->ekskul);

    Sadewa::create([
        'nama'   => $request->nama,
        'kelas'  => $request->kelas,
        'ekskul' => $ekskul,
    ]);

    // 🔁 balik ke halaman ekskul yang sesuai
    return redirect()->route($ekskul);
    }

public function edit($id)
{
    $data = Sadewa::findOrFail($id);
    return view('editdata', compact('data'));
}

    public function update(Request $request, Sadewa $sadewa)
{
    $sadewa->update($request->all());

    return redirect()->route('home')
                     ->with('success', 'Data berhasil diupdate');
}


    public function destroy(Sadewa $sadewa)
    {
        $sadewa->delete();
        return back();
    }
}
