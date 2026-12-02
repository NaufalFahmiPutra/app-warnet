<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\RentalSession;
use App\Models\Topup;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', now()->toDateString());

        if ($dari > $sampai){
            $temp = $dari;
            $dari = $sampai;
            $sampai = $temp;
        }

        $mulai = Carbon::parse($dari)->startOfDay();
        $akhir = Carbon::parse($sampai)->endOfDay();

        $totalPendapatan = RentalSession::where('status', 'selesai')->whereBetween('waktu_selesai', [$mulai, $akhir])->sum('total_biaya');
        
        $totalSesi = RentalSession::where('status', 'selesai')->whereBetween('waktu_selesai', [$mulai, $akhir])->count();
        $totalTopup = Topup::whereBetween('created_at', [$mulai, $akhir])->sum('nominal');

        $sessions = RentalSession::with(['computer.computerType', 'member', 'user'])->where('status', 'selesai')->whereBetween('waktu_selesai', [$mulai, $akhir])->latest('waktu_selesai')->paginate(10, ['*'], 'sessions_page')->withQueryString();

  
        $topups = Topup::with(['member', 'user'])->whereBetween('created_at', [$mulai, $akhir])->latest()->paginate(10, ['*'], 'topups_page')->withQueryString();

        return view('reports.index', compact('dari', 'sampai', 'totalPendapatan', 'totalSesi', 'totalTopup', 'sessions', 'topups'));
    }
}
