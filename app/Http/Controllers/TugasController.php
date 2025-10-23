<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use App\Models\MataKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Tugas::whereHas('mataKuliah', function($q){
            $q->where('user_id', Auth::id());
        });

        if ($request->filled('mata_kuliah_id')) {
            $query->where('mata_kuliah_id', $request->mata_kuliah_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('deadline_before')) {
            $query->where('deadline', '<=', $request->deadline_before);
        }
        if ($request->filled('deadline_after')) {
            $query->where('deadline', '>=', $request->deadline_after);
        }

        $tugas = $query->get();
        $mataKuliah = Auth::user()->mataKuliah;

        return view('tugas.index', compact('tugas','mataKuliah'));
    }

    public function create()
    {
        $mataKuliah = MataKuliah::where('user_id', Auth::id())->get();
        return view('tugas.create', compact('mataKuliah'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'judul_tugas' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'deadline' => 'required|date',
            'status' => 'required|in:belum,sedang,selesai',
            'file' => 'nullable|file|max:10240'
        ]);

        $tugas = Tugas::create([
            'mata_kuliah_id' => $request->mata_kuliah_id,
            'judul_tugas' => $request->judul_tugas,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->deadline,
            'status' => $request->status,
        ]);

        if($request->hasFile('file')) {
            $filePath = $request->file('file')->store('tugas_files', 'public');
            $tugas->file_path = $filePath;
            $tugas->save();
        }        

        return redirect()->route('tugas.index');
    }

    public function show(Tugas $tugas)
    {
        $this->authorize('view', $tugas);
        return view('tugas.show', compact('tugas'));
    }

    public function edit(Tugas $tugas)
    {
        $this->authorize('update', $tugas);
        $mataKuliah = MataKuliah::where('user_id', Auth::id())->get();
        return view('tugas.edit', compact('tugas','mataKuliah'));
    }

    public function update(Request $request, Tugas $tugas)
    {
        $this->authorize('update', $tugas);
        $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'judul_tugas' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'deadline' => 'required|date',
            'status' => 'required|in:belum,sedang,selesai',
            'file' => 'nullable|file|max:10240'
        ]);

        $tugas->update($request->only(['mata_kuliah_id','judul_tugas','deskripsi','deadline','status']));
        if($request->hasFile('file')) {
            $filePath = $request->file('file')->store('tugas_files', 'public');
            $tugas->file_path = $filePath;
            $tugas->save();
        }
        
        return redirect()->route('tugas.index');
    }

    public function destroy(Tugas $tugas)
    {
        $this->authorize('delete', $tugas);
        $tugas->delete();
        return redirect()->route('tugas.index');
    }
}
