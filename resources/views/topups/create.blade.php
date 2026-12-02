@extends('layouts.app')

@section('title', 'Top-Up Saldo Member')

@section('content')
@php
    $hasMembers = $members->isNotEmpty();
    $currentMemberId = (string) old('member_id', $selectedMemberId ?? '');
    $initialNominal = old('nominal', '');
@endphp

<nav class="mb-5 flex items-center gap-2 font-mono text-xs font-semibold text-ink-muted" aria-label="Breadcrumb">
    <a href="{{ route('topups.index') }}" class="text-ink underline-offset-4 hover:underline">Top-Up</a>
    <span>/</span>
    <span>Tambah Saldo Member</span>
</nav>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-[1fr_460px] lg:items-stretch">
    {{-- Kiri: Form Top-Up --}}
    <section class="bento-card flex flex-col rounded-3xl bg-surface p-6 sm:p-9">
        <form method="POST"
              action="{{ route('topups.store') }}"
              class="flex flex-1 flex-col justify-between gap-8"
              id="topupForm">
            @csrf

            <div class="space-y-6">
                <div>
                    <h1 class="font-display text-2xl font-bold tracking-tight text-ink sm:text-[26px]">
                        Top-Up Saldo Member
                    </h1>
                    <p class="mt-1.5 text-[13px] text-ink-muted">
                        Pilih member dan masukkan nominal top-up (minimal Rp 1.000).
                    </p>
                </div>

                @if (! $hasMembers)
                    <div class="rounded-2xl border-[1.5px] border-amber-ink bg-amber-soft px-5 py-4 text-amber-ink">
                        <p class="text-xs font-bold">Belum Ada Member Terdaftar</p>
                        <p class="mt-1 text-xs">Tambahkan member terlebih dahulu sebelum melakukan top-up saldo.</p>
                        <a href="{{ route('members.index') }}" class="mt-2 inline-flex text-xs font-bold underline">
                            Buka Menu Member &rarr;
                        </a>
                    </div>
                @endif

                <div>
                    <label for="member_id" class="mb-2 block text-[13px] font-bold text-ink">
                        Pilih Member
                    </label>
                    <select id="member_id"
                            name="member_id"
                            required
                            {{ ! $hasMembers ? 'disabled' : '' }}
                            class="{{ $errors->has('member_id') ? 'bento-input-error' : 'bento-input' }} h-13.5 w-full rounded-2xl px-4 text-sm font-semibold text-ink disabled:cursor-not-allowed disabled:bg-surface-alt">
                        <option value="">-- Pilih Member --</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->id }}"
                                    data-nama="{{ $member->nama }}"
                                    data-hp="{{ $member->no_hp }}"
                                    data-saldo="{{ $member->saldo }}"
                                    @selected($currentMemberId === (string) $member->id)>
                                {{ $member->nama }} &mdash; {{ $member->no_hp }} (Saldo Sekarang: Rp {{ number_format($member->saldo, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    @error('member_id')
                        <p class="mt-1.5 text-xs font-semibold text-coral-ink">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nominal" class="mb-2 block text-[13px] font-bold text-ink">
                        Nominal Top-Up (Rp)
                    </label>
                    <input id="nominal"
                           type="number"
                           name="nominal"
                           min="1000"
                           step="1000"
                           required
                           value="{{ $initialNominal }}"
                           placeholder="20000"
                           {{ ! $hasMembers ? 'disabled' : '' }}
                           class="{{ $errors->has('nominal') ? 'bento-input-error' : 'bento-input' }} h-13.5 w-full rounded-2xl px-4 font-mono text-base font-bold text-ink placeholder:font-normal placeholder:text-ink-muted/70 disabled:cursor-not-allowed disabled:bg-surface-alt">
                    @error('nominal')
                        <p class="mt-1.5 text-xs font-semibold text-coral-ink">{{ $message }}</p>
                    @enderror

                    <p class="mt-4 mb-2 text-[11px] font-semibold text-ink-muted">Pilihan Nominal Cepat:</p>
                    <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                        @foreach ([10000, 20000, 50000, 100000] as $preset)
                            <button type="button"
                                    data-quick-nominal="{{ $preset }}"
                                    {{ ! $hasMembers ? 'disabled' : '' }}
                                    class="h-11 cursor-pointer rounded-xl border-[1.5px] border-obsidian bg-surface font-mono text-xs font-bold text-ink transition hover:bg-paper disabled:cursor-not-allowed disabled:opacity-50">
                                + Rp {{ number_format($preset, 0, ',', '.') }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
                <a href="{{ route('topups.index') }}"
                   class="bento-btn inline-flex h-13.5 items-center justify-center gap-2 rounded-2xl bg-surface px-6 text-sm font-bold text-ink hover:bg-paper">
                    <span>&larr; Kembali</span>
                </a>

                <button type="submit"
                        id="topupSubmitBtn"
                        {{ ! $hasMembers ? 'disabled' : '' }}
                        class="bento-btn flex h-13.5 flex-1 cursor-pointer items-center justify-center gap-2 rounded-2xl bg-obsidian px-6 font-display text-sm font-bold text-acid-lime hover:bg-obsidian-soft sm:text-[15px]">
                    <span id="topupSubmitText">Simpan Transaksi Top-Up</span>
                    <span>&rarr;</span>
                </button>
            </div>
        </form>
    </section>

    {{-- Kanan: Kartu Pratinjau Saldo --}}
    <aside class="bento-card rounded-3xl bg-acid-lime p-7 text-ink sm:p-8">
        <span class="inline-flex rounded-full bg-obsidian px-4 py-1.5 font-mono text-[11px] font-bold tracking-wide text-acid-lime">
            PRATINJAU SALDO MEMBER
        </span>

        <h2 id="prevName" class="mt-5 font-display text-2xl font-bold text-ink">Belum Dipilih</h2>
        <p id="prevMeta" class="mt-1 font-mono text-xs text-ink/75">Pilih member terlebih dahulu</p>

        <div class="mt-6 rounded-2xl border-[1.5px] border-obsidian bg-surface p-6">
            <div class="space-y-3 text-sm">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-ink-muted">Saldo Sebelumnya</span>
                    <span id="prevSaldoLama" class="font-mono font-bold text-ink">Rp 0</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-ink-muted">Nominal Top-Up</span>
                    <span id="prevNominal" class="font-mono font-bold text-mint-ink">+ Rp 0</span>
                </div>
            </div>

            <hr class="my-5 border-t-[1.5px] border-obsidian">

            <div class="flex items-baseline justify-between gap-2">
                <span class="font-display text-base font-bold text-ink">Saldo Setelah Top-Up</span>
                <span id="prevSaldoBaru" class="font-display text-2xl font-bold text-ink">Rp 0</span>
            </div>

            <p class="mt-4 font-mono text-[11px] text-ink-muted">
                Saldo member langsung diperbarui setelah transaksi disimpan.
            </p>
        </div>
    </aside>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const memberSel = document.getElementById('member_id');
    const nominalIn = document.getElementById('nominal');
    const quickBtns = document.querySelectorAll('[data-quick-nominal]');
    const prevName = document.getElementById('prevName');
    const prevMeta = document.getElementById('prevMeta');
    const prevSaldoLama = document.getElementById('prevSaldoLama');
    const prevNominal = document.getElementById('prevNominal');
    const prevSaldoBaru = document.getElementById('prevSaldoBaru');
    const form = document.getElementById('topupForm');
    const submitBtn = document.getElementById('topupSubmitBtn');
    const submitText = document.getElementById('topupSubmitText');

    const rp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');

    const sync = () => {
        const opt = memberSel?.selectedOptions?.[0];
        const hasMem = Boolean(opt && opt.value);
        const saldo = hasMem ? Number(opt.dataset.saldo || 0) : 0;
        const nom = Math.max(0, parseInt(nominalIn?.value || '0', 10) || 0);

        prevName.textContent = hasMem ? opt.dataset.nama : 'Belum Dipilih';
        prevMeta.textContent = hasMem
            ? `${opt.dataset.hp}  •  ID Member #${String(opt.value).padStart(2, '0')}`
            : 'Pilih member terlebih dahulu';
        prevSaldoLama.textContent = rp(saldo);
        prevNominal.textContent = `+ ${rp(nom)}`;
        prevSaldoBaru.textContent = rp(saldo + nom);

        quickBtns.forEach((btn) => {
            const active = Number(btn.dataset.quickNominal) === nom;
            btn.classList.toggle('bg-acid-lime', active);
            btn.classList.toggle('bg-surface', !active);
        });
    };

    memberSel?.addEventListener('change', sync);
    nominalIn?.addEventListener('input', sync);
    quickBtns.forEach((btn) => btn.addEventListener('click', () => {
        nominalIn.value = btn.dataset.quickNominal;
        sync();
    }));

    sync();

    form?.addEventListener('submit', () => {
        if (submitBtn) submitBtn.disabled = true;
        if (submitText) submitText.textContent = 'Memproses...';
    });
    window.addEventListener('pageshow', () => {
        if (submitBtn && memberSel && !memberSel.disabled) submitBtn.disabled = false;
        if (submitText) submitText.textContent = 'Simpan Transaksi Top-Up';
    });
});
</script>
@endpush