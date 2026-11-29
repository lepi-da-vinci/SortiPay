@extends('layouts.app')

@section('title', 'Data Jenis Sampah — SortiPay')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Data Jenis Sampah Posko</h1>
            <p class="text-sm text-slate-600">Tambahkan jenis sampah baru agar langsung tersedia di dropdown POS Setor Sampah.</p>
        </div>
        <a href="{{ route('officer.deposit.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 shadow-2xs transition w-fit">
            &larr; Kembali ke POS Setoran
        </a>
    </div>

    {{-- Add New Waste Type Form --}}
    <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs">
        <h2 class="text-base font-bold text-slate-900 mb-4">Tambah Jenis Sampah Baru</h2>
        <form method="POST" action="{{ route('officer.waste-types.store') }}" class="grid sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
            @csrf
            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Jenis Sampah</label>
                <input name="name" type="text" value="{{ old('name') }}" required placeholder="Misal: Besi Tua / Seng"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
                <select name="category" data-custom-select required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white focus:border-emerald-500 outline-none">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->value }}" @selected(old('category') === $cat->value)>{{ $cat->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Satuan</label>
                <select name="unit" data-custom-select required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white focus:border-emerald-500 outline-none">
                    @foreach ($units as $unit)
                        <option value="{{ $unit->value }}" @selected(old('unit') === $unit->value)>{{ $unit->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Poin / Satuan</label>
                <input name="points_per_unit" type="number" min="1" value="{{ old('points_per_unit') }}" required placeholder="250"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>
            <div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-xs transition cursor-pointer">
                    + Tambah
                </button>
            </div>
            <div class="sm:col-span-2 lg:col-span-5">
                <input name="description" type="text" value="{{ old('description') }}" placeholder="Deskripsi singkat / panduan pemilahan (opsional)"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-emerald-500 outline-none">
            </div>
            <label class="flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_recyclable" value="1" checked class="rounded text-emerald-600">
                Daur Ulang
            </label>
        </form>
    </div>

    {{-- Waste Types List --}}
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach ($wasteTypes as $waste)
            <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between gap-3 {{ ! $waste->is_active ? 'opacity-60' : '' }}">
                <div class="flex items-start justify-between gap-3">
                    <x-waste-icon :category="$waste->category" />
                    <div class="flex flex-col items-end gap-1">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $waste->category->badgeClasses() }}">
                            {{ $waste->category->label() }}
                        </span>
                        @if (! $waste->is_active)
                            <span class="text-[11px] font-bold text-rose-600">Nonaktif</span>
                        @endif
                    </div>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-sm">{{ $waste->name }}</h3>
                    @if ($waste->description)
                        <p class="text-xs text-slate-500 mt-1">{{ $waste->description }}</p>
                    @endif
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-baseline justify-between">
                    <span class="text-xs text-slate-500">Tarif</span>
                    <span class="text-base font-extrabold text-amber-600">{{ number_format($waste->points_per_unit) }} <span class="text-xs font-semibold text-slate-600">pts / {{ $waste->unit->label() }}</span></span>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
