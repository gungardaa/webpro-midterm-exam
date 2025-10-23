<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MataKuliahController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $mataKuliah = MataKuliah::where('user_id', Auth::id())->get();
        return view('mata-kuliah.index', compact('mataKuliah'));
    }

    public function create()
    {
        return view('mata-kuliah.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_matkul' => 'required|string|max:20',
            'nama_matkul' => 'required|string|max:100',
        ]);

        MataKuliah::create([
            'user_id' => Auth::id(),
            'kode_matkul' => $request->kode_matkul,
            'nama_matkul' => $request->nama_matkul,
        ]);

        return redirect()->route('mata-kuliah.index');
    }

    public function show(MataKuliah $mataKuliah)
    {
        $this->authorize('view', $mataKuliah); 
        return view('mata-kuliah.show', compact('mataKuliah'));
    }

    public function edit(MataKuliah $mataKuliah)
    {
        $this->authorize('update', $mataKuliah);
        return view('mata-kuliah.edit', compact('mataKuliah'));
    }

    public function update(Request $request, MataKuliah $mataKuliah)
    {
        $this->authorize('update', $mataKuliah);
        $request->validate([
            'kode_matkul' => 'required|string|max:20',
            'nama_matkul' => 'required|string|max:100',
        ]);

        $mataKuliah->update($request->only(['kode_matkul', 'nama_matkul']));
        return redirect()->route('mata-kuliah.index');
    }

    public function destroy(MataKuliah $mataKuliah)
    {
        $this->authorize('delete', $mataKuliah);
        $mataKuliah->delete();
        return redirect()->route('mata-kuliah.index');
    }
}
