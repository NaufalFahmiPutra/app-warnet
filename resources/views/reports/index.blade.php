@extends('layouts.app')

@section('title', 'Laporan Pendapatan')

@section('content')
{{-- Filter Rentang Tanggal --}}
<section class="bento-card rounded-3xl bg-surface p-5 sm:p-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h1 class="font-display text-xl font-bold tracking-tight text-ink sm:text-2xl">
                Laporan Pendapatan &amp; Top-Up
            </h1>
            <p class="mt-1 font-mono text-xs text-ink-muted">
                Periode: {{ \Carbon\Carbon::parse($dari)->format('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($sampai)->format('d M Y') }}
            </p>
        </div>

        <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="dari" class="mb-1 block text-[11px] font-bold text-ink-muted">Dari Tanggal</label>
                <input id="dari"
                       type="date"
                       name="dari"
                       value="{{ $dari }}"
                       class="bento-input h-11 rounded-xl px-3.5 font-mono text-xs font-bold text-ink">
            </div>

            <div>
                <label for="sampai" class="mb-1 block text-[11px] font-bold text-ink-muted">Sampai Tanggal</label>
                <input id="sampai"
                       type="date"
                       name="sampai"
                       value="{{ $sampai }}"
                       class="bento-input h-11 rounded-xl px-3.5 font-mono text-xs font-bold text-ink">
            </div>

            <button type="submit"
                    class="bento-btn inline-flex h-11 cursor-pointer items-center gap-1.5 rounded-xl bg-obsidian px-4 text-xs font-bold text-acid-lime hover:bg-obsidian-soft">
                <span>Terapkan Filter</span>
                <span>&rarr;</span>
            </button>

            <a href="{{ route('reports.index') }}"
               class="bento-btn inline-flex h-11 items-center rounded-xl bg-surface px-4 text-xs font-bold text-ink hover:bg-paper">
                Reset
            </a>
        </form>
    </div>
</section>

{{-- 3 Kartu Ringkasan --}}
<section class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-3">
    <div class="bento-card rounded-3xl bg-acid-lime p-6">
        <p class="text-xs font-semibold text-ink">Total Pendapatan Sewa</p>
        <p class="mt-3 font-display text-3xl font-bold text-ink">
            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
        </p>
    </div>

    <div class="bento-card rounded-3xl bg-surface p-6">
        <p class="text-xs font-semibold text-ink-muted">Total Sesi Selesai</p>
        <p class="mt-3 font-display text-3xl font-bold text-ink">
            {{ number_format($totalSesi, 0, ',', '.') }} Sesi
        </p>
    </div>

    <div class="bento-card rounded-3xl bg-obsidian p-6 text-surface">
        <p class="text-xs font-semibold text-surface/75">Total Top-Up Saldo</p>
        <p class="mt-3 font-display text-3xl font-bold text-acid-lime">
            Rp {{ number_format($totalTopup, 0, ',', '.') }}
        </p>
    </div>
</section>

{{-- 2 Tabel Riwayat --}}
<section class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-[1.25fr_1fr] xl:items-start">
    {{-- Kiri: Riwayat Sesi Selesai --}}
    <div class="bento-card rounded-3xl bg-surface p-6">
        <h2 class="font-display text-lg font-bold text-ink">Riwayat Sesi Selesai</h2>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-135 border-collapse text-left">
                <thead>
                    <tr class="bg-obsidian font-mono text-[11px] font-bold tracking-wide text-surface">
                        <th class="rounded-l-xl px-3.5 py-3">TANGGAL</th>
                        <th class="px-3.5 py-3">PC</th>
                        <th class="px-3.5 py-3">PELANGGAN</th>
                        <th class="px-3.5 py-3">DURASI</th>
                        <th class="rounded-r-xl px-3.5 py-3 text-right">BIAYA</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-paper-outer text-xs">
                    @forelse ($sessions as $sesi)
                        <tr class="odd:bg-surface even:bg-surface-alt">
                            <td class="px-3.5 py-3.5 font-mono text-ink-muted">
                                {{ $sesi->waktu_selesai?->format('d M') }}
                                <span class="block text-[10px]">{{ $sesi->waktu_selesai?->format('H:i') }} WIB</span>
                            </td>
                            <td class="px-3.5 py-3.5 font-mono font-bold text-ink">
                                {{ $sesi->computer->nama_pc ?? '-' }}
                            </td>
                            <td class="px-3.5 py-3.5 font-semibold">
                                @if ($sesi->member)
                                    <span class="text-ink">{{ $sesi->member->nama }}</span>
                                @else
                                    <span class="text-amber-ink">Pelanggan Umum (Tunai)</span>
                                @endif
                            </td>
                            <td class="px-3.5 py-3.5 font-mono text-ink-muted">
                                {{ $sesi->durasi_menit ?? 0 }} mnt
                            </td>
                            <td class="px-3.5 py-3.5 text-right font-mono font-bold text-mint-ink">
                                Rp {{ number_format($sesi->total_biaya ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-xs text-ink-muted">
                                Tidak ada sesi selesai pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $sessions->links('partials.pagination') }}
    </div>

    {{-- Kanan: Riwayat Top-Up Periode --}}
    <div class="bento-card rounded-3xl bg-surface p-6">
        <h2 class="font-display text-lg font-bold text-ink">Riwayat Top-Up Periode</h2>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-110 border-collapse text-left">
                <thead>
                    <tr class="bg-obsidian font-mono text-[11px] font-bold tracking-wide text-surface">
                        <th class="rounded-l-xl px-3.5 py-3">WAKTU</th>
                        <th class="px-3.5 py-3">MEMBER</th>
                        <th class="px-3.5 py-3">OPERATOR</th>
                        <th class="rounded-r-xl px-3.5 py-3 text-right">NOMINAL</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-paper-outer text-xs">
                    @forelse ($topups as $topup)
                        <tr class="odd:bg-surface even:bg-surface-alt">
                            <td class="px-3.5 py-3.5 font-mono text-ink-muted">
                                {{ $topup->created_at?->format('d M') }}
                                <span class="block text-[10px]">{{ $topup->created_at?->format('H:i') }}</span>
                            </td>
                            <td class="px-3.5 py-3.5 font-bold text-ink">
                                {{ $topup->member->nama ?? '-' }}
                            </td>
                            <td class="px-3.5 py-3.5 text-ink-muted">
                                {{ $topup->user->name ?? '-' }}
                            </td>
                            <td class="px-3.5 py-3.5 text-right font-mono font-bold text-mint-ink">
                                + Rp {{ number_format($topup->nominal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-10 text-center text-xs text-ink-muted">
                                Tidak ada transaksi top-up pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $topups->links('partials.pagination') }}
    </div>
</section>
@endsection