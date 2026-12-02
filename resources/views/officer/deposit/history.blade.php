@extends('layouts.app')

@section('title', 'Arsip Setoran & Cetak Struk — SortiPay')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Arsip Setoran &amp; Cetak Ulang Struk</h1>
            <p class="text-sm text-slate-600">Cari transaksi setoran berdasarkan tanggal, nomor struk, atau nama nasabah.</p>
        </div>
        <a href="{{ route('officer.deposit.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 transition w-fit">
            &larr; Kembali ke POS Setoran
        </a>
    </div>

    <form method="GET" action="{{ route('officer.deposits.history') }}" class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-xs grid sm:grid-cols-4 gap-3 items-end">
        <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Cari No. Struk / Nama / Member Code</label>
            <input name="q" type="text" value="{{ $search }}" placeholder="DEP-2026... atau nama nasabah"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Filter Tanggal</label>
            <input name="date" type="date" value="{{ $date }}"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 outline-none">
        </div>
        <div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-xs transition cursor-pointer">
                Filter Arsip
            </button>
        </div>
    </form>

    <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="py-2.5 pr-4">No. Struk</th>
                    <th class="py-2.5 pr-4">Nasabah</th>
                    <th class="py-2.5 pr-4">Petugas</th>
                    <th class="py-2.5 pr-4 text-right">Berat (kg)</th>
                    <th class="py-2.5 pr-4 text-right">Poin</th>
                    <th class="py-2.5 pr-4">Tanggal</th>
                    <th class="py-2.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($deposits as $dep)
                    <tr>
                        <td class="py-3 pr-4 font-mono text-xs font-bold text-slate-800">{{ $dep->receipt_number }}</td>
                        <td class="py-3 pr-4">
                            <p class="font-semibold text-slate-900">{{ $dep->user->name }}</p>
                            <p class="font-mono text-[11px] text-slate-500">{{ $dep->user->member_code }}</p>
                        </td>
                        <td class="py-3 pr-4 text-xs text-slate-600">{{ $dep->officer->name }}</td>
                        <td class="py-3 pr-4 text-right font-medium">{{ number_format((float) $dep->total_weight_kg, 2) }} kg</td>
                        <td class="py-3 pr-4 text-right font-extrabold text-emerald-700">+{{ number_format($dep->total_points) }}</td>
                        <td class="py-3 pr-4 text-xs text-slate-500">{{ $dep->created_at->format('d M Y H:i') }}</td>
                        <td class="py-3 text-right">
                            <a href="{{ route('officer.deposit.receipt', $dep) }}" class="px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-xs border border-emerald-200 transition">
                                Cetak Struk
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-500">Tidak ada data setoran untuk filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $deposits->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
