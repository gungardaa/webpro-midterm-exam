<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Tugas;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $userId = Auth::id();

        $total = Tugas::whereHas('mataKuliah', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })->count();

        $selesai = Tugas::whereHas('mataKuliah', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })->where('status', 'selesai')->count();

        $belum = $total - $selesai;

        return view('dashboard', compact('total', 'selesai', 'belum'));
    }
}
