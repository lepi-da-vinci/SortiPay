@extends('layouts.app')

@section('title', 'Laporan Bulanan & Grafik — SortiPay')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Laporan {{ $isDaily ? 'Harian' : 'Bulanan' }} Bank Sampah</h1>
            <p class="text-sm text-slate-600">Periode aktif: <strong>{{ $periodLabel }}</strong> &mdash; pilih jenis grafik yang ingin ditampilkan.</p>
        </div>
        <div class="no-print flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.reports.export-csv', array_filter(['year' => $year, 'month' => $monthFilter])) }}"
                class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition">
                Export CSV ({{ $periodLabel }})
            </a>
            <button type="button" onclick="window.print()"
                class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                Cetak Laporan
            </button>
            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 transition">
                &larr; Dashboard
            </a>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.reports.index') }}" class="no-print bg-white rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-xs grid sm:grid-cols-3 gap-3 items-end">
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Tahun Laporan</label>
            <select name="year" data-custom-select class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                @foreach ($availableYears as $y)
                    <option value="{{ $y }}" @selected($year === $y)>Tahun {{ $y }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Filter Bulan (Otomatis Jadi Harian)</label>
            <select name="month" data-custom-select class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">Semua Bulan (Tampilan Per Bulan)</option>
                @foreach ($months as $num => $name)
                    <option value="{{ $num }}" @selected($monthFilter === $num)>{{ $name }} (Per Hari)</option>
                @endforeach
            </select>
        </div>
        <div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-xs transition cursor-pointer">
                Terapkan Filter
            </button>
        </div>
    </form>

    {{-- Period Summary KPI Cards --}}
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold text-slate-500">Sampah Masuk ({{ $periodLabel }})</p>
            <p class="text-3xl font-extrabold text-emerald-700 mt-1">{{ number_format($summary['total_weight_kg'], 2) }} <span class="text-sm font-bold text-slate-500">kg</span></p>
            <p class="text-[11px] text-slate-400 mt-1">{{ $summary['deposits_count'] }} transaksi setoran</p>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold text-slate-500">Poin Diterbitkan (Kredit)</p>
            <p class="text-3xl font-extrabold text-amber-600 mt-1">+{{ number_format($summary['points_in']) }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Est. nilai Rp {{ number_format($summary['points_in'] * 10) }}</p>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold text-slate-500">Poin Ditukar Barang (Debit)</p>
            <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ number_format($summary['points_out']) }}</p>
            <p class="text-[11px] text-slate-400 mt-1">{{ $summary['redemptions_count'] }} tiket penukaran</p>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs">
            <p class="text-xs font-semibold text-slate-500">Rasio Penukaran Poin</p>
            @php
                $ratio = $summary['points_in'] > 0 ? round(($summary['points_out'] / $summary['points_in']) * 100, 1) : 0;
            @endphp
            <p class="text-3xl font-extrabold text-emerald-700 mt-1">{{ $ratio }}%</p>
            <p class="text-[11px] text-slate-400 mt-1">Poin ditukar dibanding diterbitkan</p>
        </div>
    </div>

    {{-- Single Switchable Chart Card --}}
    <div id="report-charts-root" data-chart-payload='@json($chartPayload)' class="bg-white rounded-3xl border border-slate-200 p-6 shadow-xs flex flex-col gap-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-4 border-b border-slate-100">
            <div>
                <h2 id="active-chart-title" class="text-base font-extrabold text-slate-900">Grafik Garis &mdash; Tren Berat Sampah ({{ $periodLabel }})</h2>
                <p id="active-chart-subtitle" class="text-xs text-slate-500 mt-0.5">
                    Total berat sampah masuk (kg) {{ $isDaily ? 'per hari dalam bulan terpilih' : 'per bulan sepanjang tahun' }}.
                </p>
            </div>

            {{-- Chart Type Selector --}}
            <div class="no-print inline-flex flex-wrap rounded-2xl border border-slate-200 bg-slate-50 p-1 gap-1 w-fit">
                <button type="button" data-select-chart="line"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold bg-emerald-600 text-white shadow-2xs cursor-pointer transition">
                    Grafik Garis (Berat kg)
                </button>
                <button type="button" data-select-chart="bar"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-white cursor-pointer transition">
                    Grafik Balok (Poin)
                </button>
                <button type="button" data-select-chart="doughnut"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-white cursor-pointer transition">
                    Grafik Lingkaran (Kategori)
                </button>
            </div>
        </div>

        <div class="relative h-80 w-full flex items-center justify-center">
            <canvas id="report-main-chart"></canvas>
        </div>
    </div>

    {{-- Bottom Row: Recap Table + Top 5 Customers --}}
    <div class="grid lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200 p-6 shadow-xs overflow-x-auto">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-slate-900">Rekapitulasi {{ $isDaily ? 'Harian' : 'Bulanan' }} &mdash; {{ $periodLabel }}</h2>
                <span class="text-xs text-slate-500">{{ $isDaily ? 'Per tanggal (1–'.$breakdownRows->count().')' : 'Januari – Desember' }}</span>
            </div>
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="py-2.5 pr-4">{{ $isDaily ? 'Tanggal' : 'Bulan' }}</th>
                        <th class="py-2.5 pr-4 text-right">Setoran</th>
                        <th class="py-2.5 pr-4 text-right">Berat (kg)</th>
                        <th class="py-2.5 pr-4 text-right">Poin Masuk</th>
                        <th class="py-2.5 text-right">Poin Ditukar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($breakdownRows as $row)
                        @php
                            $hasActivity = $row['deposits_count'] > 0 || $row['redemptions_count'] > 0;
                        @endphp
                        <tr class="{{ $hasActivity ? 'bg-emerald-50/40' : '' }}">
                            <td class="py-2.5 pr-4 font-semibold text-slate-900">{{ $row['label'] }}</td>
                            <td class="py-2.5 pr-4 text-right text-slate-600">{{ $row['deposits_count'] }}</td>
                            <td class="py-2.5 pr-4 text-right font-medium">{{ number_format($row['total_weight_kg'], 2) }}</td>
                            <td class="py-2.5 pr-4 text-right font-bold text-emerald-700">+{{ number_format($row['points_in']) }}</td>
                            <td class="py-2.5 text-right font-bold text-amber-700">{{ number_format($row['points_out']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="lg:col-span-4 bg-white rounded-3xl border border-slate-200 p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900 mb-4">Top 5 Nasabah Teraktif</h2>
            @if ($topCustomers->isEmpty())
                <p class="text-sm text-slate-500">Belum ada setoran pada periode ini.</p>
            @else
                <div class="flex flex-col gap-3">
                    @foreach ($topCustomers as $index => $cust)
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-7 h-7 rounded-xl {{ $index === 0 ? 'bg-amber-400 text-slate-950' : 'bg-emerald-100 text-emerald-700' }} font-extrabold text-xs flex items-center justify-center shrink-0">
                                    #{{ $index + 1 }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-900 truncate">{{ $cust['name'] }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $cust['deposits_count'] }}x setor &bull; {{ number_format($cust['total_weight_kg'], 2) }} kg</p>
                                </div>
                            </div>
                            <span class="text-xs font-extrabold text-emerald-700 shrink-0">+{{ number_format($cust['total_points']) }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
