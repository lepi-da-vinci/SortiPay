@extends('layouts.app')

@section('title', 'Nasabah Posko — SortiPay')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Daftar &amp; Pendaftaran Nasabah Posko</h1>
            <p class="text-sm text-slate-600">Daftarkan warga baru langsung di loket posko agar otomatis mendapatkan QR Member Code.</p>
        </div>
        <a href="{{ route('officer.deposit.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 transition w-fit">
            &larr; Kembali ke POS Setoran
        </a>
    </div>

    {{-- Quick Walk-in Registration --}}
    <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs">
        <h2 class="text-base font-bold text-slate-900 mb-1">Daftarkan Nasabah Baru di Loket</h2>
        <p class="text-xs text-slate-500 mb-4">Jika kata sandi dikosongkan, sandi awal otomatis disetel ke <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800">password</code>.</p>
        <form method="POST" action="{{ route('officer.customers.store') }}" class="grid sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
                <input name="name" type="text" value="{{ old('name') }}" required placeholder="Nama warga"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
                <input name="email" type="email" value="{{ old('email') }}" required placeholder="warga@email.com"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">No HP / WA</label>
                <input name="phone" type="text" value="{{ old('phone') }}" required placeholder="0812..."
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Alamat (Opsional)</label>
                <input name="address" type="text" value="{{ old('address') }}" placeholder="RT / RW"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Sandi Awal (Opsional)</label>
                <input name="password" type="password" minlength="8" placeholder="Default: password"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 outline-none">
            </div>
            <div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-xs transition cursor-pointer">
                    + Daftarkan
                </button>
            </div>
        </form>
    </div>

    {{-- Customer Directory --}}
    <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs flex flex-col gap-4">
        <form method="GET" action="{{ route('officer.customers.index') }}" class="flex gap-2">
            <input name="q" type="text" value="{{ $search }}" placeholder="Cari nama, Member Code, atau nomor HP..."
                class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 outline-none">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-emerald-700 text-white font-bold text-xs transition cursor-pointer">
                Cari
            </button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="py-2.5 pr-4">Member Code</th>
                        <th class="py-2.5 pr-4">Nasabah</th>
                        <th class="py-2.5 pr-4">Kontak</th>
                        <th class="py-2.5 pr-4 text-right">Total Setor</th>
                        <th class="py-2.5 text-right">Saldo Poin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($customers as $c)
                        <tr>
                            <td class="py-3 pr-4 font-mono text-xs font-bold text-emerald-700">{{ $c->member_code }}</td>
                            <td class="py-3 pr-4">
                                <p class="font-bold text-slate-900">{{ $c->name }}</p>
                                <p class="text-xs text-slate-500">{{ $c->address ?? '-' }}</p>
                            </td>
                            <td class="py-3 pr-4 text-xs text-slate-600">{{ $c->phone ?? '-' }}<br>{{ $c->email }}</td>
                            <td class="py-3 pr-4 text-right text-xs text-slate-600">
                                <strong>{{ $c->deposits_count }}x</strong> ({{ number_format((float) ($c->deposits_sum_total_weight_kg ?? 0), 2) }} kg)
                            </td>
                            <td class="py-3 text-right font-extrabold text-amber-600">{{ number_format($c->points_balance) }} pts</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-500">Nasabah tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $customers->withQueryString()->links() }}
    </div>
</div>
@endsection
