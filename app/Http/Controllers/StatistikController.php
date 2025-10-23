<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MataKuliah;
use App\Models\Tugas;
use Illuminate\Support\Facades\Auth;

class StatistikController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        $tugasQuery = Tugas::whereHas('mataKuliah', fn($q) => $q->where('user_id', $userId));

        if ($request->filled('status')) {
            $tugasQuery->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $tugasQuery->whereDate('deadline', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $tugasQuery->whereDate('deadline', '<=', $request->date_to);
        }

        $totalTugas   = (clone $tugasQuery)->count();
        $tugasBelum   = (clone $tugasQuery)->where('status', 'belum')->count();
        $tugasSedang  = (clone $tugasQuery)->where('status', 'sedang')->count();
        $tugasSelesai = (clone $tugasQuery)->where('status', 'selesai')->count();

        $perMatkulData = MataKuliah::where('user_id', $userId)
            ->withCount(['tugas as tugas_count' => function ($q) use ($request, $userId) {
                $q->whereHas('mataKuliah', fn($q2) => $q2->where('user_id', $userId));

                if ($request->filled('status')) {
                    $q->where('status', $request->status);
                }
                if ($request->filled('date_from')) {
                    $q->whereDate('deadline', '>=', $request->date_from);
                }
                if ($request->filled('date_to')) {
                    $q->whereDate('deadline', '<=', $request->date_to);
                }
            }])
            ->orderBy('nama_matkul')
            ->get();

        return view('statistik.index', compact(
            'totalTugas',
            'tugasBelum',
            'tugasSedang',
            'tugasSelesai',
            'perMatkulData'
        ));
    }
}
