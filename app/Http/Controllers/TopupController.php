<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreTopupRequest;
use App\Models\Topup;
use App\Models\Member;
use Illuminate\Support\Facades\DB;

class TopupController extends Controller
{
    public function index()
    {
        $topups = Topup::with(['member', 'user'])->latest()->paginate(15);

        $totalHariIni = Topup::whereDate('created_at', today())->sum('nominal');
        $jumlahTransaksi = Topup::count();
        $rataRataNominal = (int) round(Topup::avg('nominal') ?? 0);

        return view('topups.index', compact('topups', 'totalHariIni', 'jumlahTransaksi', 'rataRataNominal'));
    }

    public function create(Request $request)
    {
        $members = Member::orderBy('nama')->get();
        $selectedMemberId = $request->query('member_id');

        return view('topups.create', compact('members', 'selectedMemberId'));
    }

    public function store(StoreTopupRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $member = Member::lockForUpdate()->findOrFail($request->validated('member_id'));
            $nominal = (int) $request->validated('nominal');

            Topup::create(['member_id' => $member->id, 'user_id' => auth()->id(), 'nominal' => $nominal]);
            $member->increment('saldo', $nominal);
            
            $nominalRp = number_format($nominal, 0, ',', '.');
            $saldoBaruRp = number_format($member->fresh()->saldo, 0, ',', '.');

            return redirect()->route('topups.index')->with('success', "Top-up Rp {$nominalRp} untuk {$member->nama} berhasil. Saldo sekarang: Rp {$saldoBaruRp}.");
        });
    }
}
