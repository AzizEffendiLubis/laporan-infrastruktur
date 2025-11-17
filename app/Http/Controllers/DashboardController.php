<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Redirect berdasarkan role
        if ($user->isWarga()) {
            return $this->dashboardWarga();
        } elseif ($user->isRT()) {
            return $this->dashboardRT();
        } else {
            return $this->dashboardKelurahan();
        }
    }

    private function dashboardWarga()
    {
        $user = auth()->user();
        
        $stats = [
            'total' => Laporan::where('user_id', $user->id)->count(),
            'pending' => Laporan::where('user_id', $user->id)->where('status', 'pending')->count(),
            'diproses' => Laporan::where('user_id', $user->id)->whereIn('status', ['diproses_rt', 'diteruskan_kelurahan', 'sedang_dikerjakan'])->count(),
            'selesai' => Laporan::where('user_id', $user->id)->where('status', 'selesai')->count(),
        ];
        
        $recentLaporans = Laporan::where('user_id', $user->id)
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        $chartData = collect();

        return view('dashboard.warga', compact('stats', 'recentLaporans', 'chartData'));
    }

    private function dashboardRT()
    {
        $user = auth()->user();
        
        // Ambil semua laporan dari RT ini (tidak peduli status)
        $allLaporans = Laporan::where('rt', $user->rt)
            ->where('rw', $user->rw)
            ->get();
        
        $stats = [
            'total' => $allLaporans->count(),
            'pending' => $allLaporans->where('status', 'pending')->count(),
            'diproses' => $allLaporans->where('status', 'diproses_rt')->count(),
            'diteruskan' => $allLaporans->where('status', 'diteruskan_kelurahan')->count(),
            'selesai' => $allLaporans->where('status', 'selesai')->count(),
        ];
        
        $recentLaporans = Laporan::where('rt', $user->rt)
            ->where('rw', $user->rw)
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        // Data untuk chart berdasarkan kategori
        $chartData = Laporan::where('rt', $user->rt)
            ->where('rw', $user->rw)
            ->select('kategori', DB::raw('count(*) as total'))
            ->groupBy('kategori')
            ->get();

        return view('dashboard.rt', compact('stats', 'recentLaporans', 'chartData'));
    }

    private function dashboardKelurahan()
    {
        $user = auth()->user();
        
        $stats = [
            'total' => Laporan::where('kelurahan', $user->kelurahan)
                ->whereIn('status', ['diteruskan_kelurahan', 'sedang_dikerjakan', 'selesai'])
                ->count(),
            'masuk' => Laporan::where('kelurahan', $user->kelurahan)
                ->where('status', 'diteruskan_kelurahan')
                ->count(),
            'dikerjakan' => Laporan::where('kelurahan', $user->kelurahan)
                ->where('status', 'sedang_dikerjakan')
                ->count(),
            'selesai' => Laporan::where('kelurahan', $user->kelurahan)
                ->where('status', 'selesai')
                ->count(),
        ];
        
        $recentLaporans = Laporan::where('kelurahan', $user->kelurahan)
            ->whereIn('status', ['diteruskan_kelurahan', 'sedang_dikerjakan', 'selesai'])
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        // Data untuk chart berdasarkan RT
        $chartData = Laporan::where('kelurahan', $user->kelurahan)
            ->whereIn('status', ['diteruskan_kelurahan', 'sedang_dikerjakan', 'selesai'])
            ->select('rt', 'rw', DB::raw('count(*) as total'))
            ->groupBy('rt', 'rw')
            ->get();

        return view('dashboard.kelurahan', compact('stats', 'recentLaporans', 'chartData'));
    }
}