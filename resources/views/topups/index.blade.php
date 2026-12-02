@extends('layouts.app')

@section('title', 'Riwayat Top-Up Saldo')

@section('content')
{{-- 3 Kartu KPI --}}
<section class="grid grid-cols-1 gap-5 md:grid-cols-3">
    <div class="bento-card rounded-3xl bg-acid-lime p-6">
        <p class="text-xs font-semibold text-ink">Total Top-Up Hari Ini</p>
        <p class="mt-3 font-display text-3xl font-bold text-ink">
            Rp {{ number_format($totalHariIni, 0, ',', '.') }}
        </p>
    </div>

    <div class="bento-card rounded-3xl bg-surface p-6">
        <p class="text-xs font-semibold text-ink-muted">Jumlah Transaksi Top-Up</p>
        <p class="mt-3 font-display text-3xl font-bold text-ink">
            {{ number_format($jumlahTransaksi, 0, ',', '.') }} Transaksi
        </p>
    </div>

    <div class="bento-card rounded-3xl bg-obsidian p-6 text-surface">
        <p class="text-xs font-semibold text-surface/75">Rata-rata Nominal Top-Up</p>
        <p class="mt-3 font-display text-3xl font-bold text-acid-lime">
            Rp {{ number_format($rataRataNominal, 0, ',', '.') }}
        </p>
    </div>
</section>

{{-- Header & CTA --}}
<div class="mt-7 mb-5 flex flex-wrap items-center justify-between gap-4">
    <h1 class="font-display text-2xl font-bold tracking-tight text-ink">
        Riwayat Top-Up Saldo Member
    </h1>

    <a href="{{ route('topups.create') }}"
       class="bento-btn inline-flex items-center gap-1.5 rounded-xl bg-acid-lime px-4 py-2.5 text-xs font-bold text-ink">
        <span>+ Top-Up Saldo</span>
    </a>
</div>

{{-- Tabel Riwayat --}}
<section class="bento-card rounded-3xl bg-surface p-6">
    <div class="overflow-x-auto">
        <table class="w-full min-w-190 border-collapse text-left">
            <thead>
                <tr class="bg-obsidian font-mono text-[11px] font-bold tracking-wide text-surface">
                    <th class="rounded-l-xl px-4 py-3.5">ID</th>
                    <th class="px-4 py-3.5">WAKTU TRANSAKSI</th>
                    <th class="px-4 py-3.5">NAMA MEMBER</th>
                    <th class="px-4 py-3.5">NO. HP</th>
                    <th class="px-4 py-3.5">OPERATOR PENCATAT</th>
                    <th class="rounded-r-xl px-4 py-3.5 text-right">NOMINAL TOP-UP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-paper-outer text-sm">
                @forelse ($topups as $topup)
                    <tr class="odd:bg-surface even:bg-surface-alt">
                        <td class="px-4 py-4 font-mono text-xs font-bold text-ink-muted">
                            #T-{{ $topup->id }}
                        </td>
                        <td class="px-4 py-4 font-mono text-xs text-ink">
                            {{ $topup->created_at?->format('d M Y • H:i') }} WIB
                        </td>
                        <td class="px-4 py-4 font-bold text-ink">
                            {{ $topup->member->nama ?? '-' }}
                        </td>
                        <td class="px-4 py-4 font-mono text-xs text-ink-muted">
                            {{ $topup->member->no_hp ?? '-' }}
                        </td>
                        <td class="px-4 py-4 text-xs font-medium text-ink">
                            {{ $topup->user->name ?? '-' }}
                            @if ($topup->user)
                                <span class="text-ink-muted">({{ ucfirst($topup->user->role) }})</span>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-right font-mono text-sm font-bold text-mint-ink">
                            + Rp {{ number_format($topup->nominal, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center">
                            <p class="text-sm font-bold text-ink">Belum ada transaksi top-up saldo.</p>
                            <p class="mt-1 text-xs text-ink-muted">
                                Klik <strong>+ Top-Up Saldo</strong> untuk mengisi saldo member.
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $topups->links('partials.pagination') }}
</section>
@endsection