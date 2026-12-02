@extends('layouts.app')

@section('title', 'POS Setor Sampah — SortiPay')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">POS Setor Sampah</h1>
            <p class="text-sm text-slate-600">Pilih nasabah, timbang multi-jenis sampah, dan konfirmasi setoran poin secara real-time.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" id="open-add-waste-modal"
                class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-xs font-bold text-emerald-700 transition cursor-pointer">
                + Jenis Sampah Baru
            </button>
            <a href="{{ route('officer.redemptions.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                Verifikasi Klaim Barang &rarr;
            </a>
        </div>
    </div>

    {{-- Ringkasan Shift Hari Ini --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
            <p class="text-[11px] font-semibold text-slate-500">Setoran Hari Ini</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $todayStats['deposits_count'] }} <span class="text-xs font-semibold text-slate-500">transaksi</span></p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
            <p class="text-[11px] font-semibold text-slate-500">Sampah Masuk Hari Ini</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-0.5">{{ number_format($todayStats['total_weight_kg'], 2) }} <span class="text-xs font-semibold text-slate-500">kg</span></p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
            <p class="text-[11px] font-semibold text-slate-500">Poin Diterbitkan Hari Ini</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-0.5">+{{ number_format($todayStats['total_points']) }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
            <p class="text-[11px] font-semibold text-slate-500">Klaim Diserahkan Hari Ini</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-0.5">{{ $todayStats['completed_redemptions'] }} <span class="text-xs font-semibold text-slate-500">tiket</span></p>
        </div>
    </div>

    <form id="pos-form" method="POST" action="{{ route('officer.deposit.store') }}" class="grid lg:grid-cols-3 gap-6 items-start">
        @csrf

        {{-- Left & Center Column: Customer Selection + Multi-item Waste Entry --}}
        <div class="lg:col-span-2 flex flex-col gap-6">
            {{-- Step 1: Select Customer --}}
            <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-emerald-600 text-white text-xs font-bold flex items-center justify-center">1</span>
                        Identifikasi Nasabah
                    </h2>
                    <span class="text-xs text-slate-500">Cari nama, No HP, atau scan/ketik Member Code</span>
                </div>

                <div class="relative mb-3">
                    <input id="customer-search" type="text" autocomplete="off"
                        placeholder="Ketik SRT-2026-0003, nama nasabah, atau nomor HP..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
                </div>

                <input type="hidden" name="user_id" id="selected-user-id" value="{{ old('user_id') }}" required>

                <div id="selected-customer-card" class="hidden mb-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold text-emerald-700 uppercase tracking-wider">Nasabah Terpilih</p>
                        <p id="selected-customer-name" class="text-base font-extrabold text-slate-900 mt-0.5"></p>
                        <p id="selected-customer-meta" class="text-xs text-slate-600 font-mono"></p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-slate-500">Saldo Saat Ini</p>
                        <p id="selected-customer-points" class="text-lg font-extrabold text-amber-600"></p>
                    </div>
                </div>

                <div id="customer-results" class="grid sm:grid-cols-2 gap-2 max-h-48 overflow-y-auto">
                    @foreach ($customers as $c)
                        <button type="button"
                            data-select-customer
                            data-id="{{ $c->id }}"
                            data-name="{{ $c->name }}"
                            data-code="{{ $c->member_code }}"
                            data-phone="{{ $c->phone }}"
                            data-points="{{ $c->points_balance }}"
                            class="text-left p-3 rounded-xl border border-slate-200 hover:border-emerald-500 hover:bg-emerald-50/50 transition cursor-pointer flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-slate-900 truncate">{{ $c->name }}</p>
                                <p class="text-xs text-slate-500 font-mono">{{ $c->member_code }} &bull; {{ $c->phone }}</p>
                            </div>
                            <span class="text-xs font-bold text-amber-600 shrink-0">{{ number_format($c->points_balance) }} pts</span>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Step 2: Multi-Item Waste Rows --}}
            <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-emerald-600 text-white text-xs font-bold flex items-center justify-center">2</span>
                        Input Item Sampah (Multi-Item)
                    </h2>
                    <button type="button" id="add-item-btn"
                        class="px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-xs border border-emerald-200 transition cursor-pointer">
                        + Tambah Baris Sampah
                    </button>
                </div>

                <div id="items-container" class="flex flex-col gap-3.5"></div>

                <div class="mt-4 pt-4 border-t border-slate-100">
                    <label for="notes" class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan Petugas (Opsional)</label>
                    <input id="notes" name="notes" type="text" value="{{ old('notes') }}"
                        placeholder="Misal: Sampah sudah terpilah rapi dalam 2 karung..."
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
                </div>
            </div>
        </div>

        {{-- Right Column: Live Summary & Submit --}}
        <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs lg:sticky lg:top-6 flex flex-col gap-5">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Ringkasan Setoran</p>
                <h3 class="text-lg font-extrabold text-slate-900">Kalkulasi Poin Real-Time</h3>
            </div>

            <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4 flex flex-col gap-2.5 text-sm">
                <div class="flex justify-between text-slate-600">
                    <span>Jumlah Item</span>
                    <span id="summary-count" class="font-bold text-slate-900">1 item</span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Total Berat (kg)</span>
                    <span id="summary-weight" class="font-bold text-slate-900">0.00 kg</span>
                </div>
                <div class="pt-2.5 border-t border-slate-200 flex justify-between items-baseline">
                    <span class="font-bold text-slate-900">Total Poin Masuk</span>
                    <span id="summary-points" class="text-2xl font-extrabold text-amber-600">0 Poin</span>
                </div>
            </div>

            <p class="text-[11px] text-slate-500 leading-relaxed">
                Formula: <code class="px-1 py-0.5 rounded bg-slate-100 text-slate-800">floor(qty × tarif × kondisi)</code>. Tarif disimpan sebagai <em>snapshot</em> dan poin langsung dicatat ke buku besar (Point Ledger).
            </p>

            <button type="submit" id="submit-deposit-btn"
                class="w-full py-4 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-base shadow-sm transition cursor-pointer">
                Konfirmasi &amp; Simpan Setoran
            </button>
        </div>
    </form>

    {{-- Recent Deposits Table --}}
    <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-xs">
        <h2 class="text-base font-bold text-slate-900 mb-4">Setoran Terbaru di Posko</h2>
        @if ($recentDeposits->isEmpty())
            <p class="text-sm text-slate-500">Belum ada transaksi setoran.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-2.5 pr-4">No. Struk</th>
                            <th class="py-2.5 pr-4">Nasabah</th>
                            <th class="py-2.5 pr-4">Berat (kg)</th>
                            <th class="py-2.5 pr-4">Total Poin</th>
                            <th class="py-2.5 pr-4">Waktu</th>
                            <th class="py-2.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($recentDeposits as $dep)
                            <tr>
                                <td class="py-3 pr-4 font-mono text-xs font-bold text-slate-800">{{ $dep->receipt_number }}</td>
                                <td class="py-3 pr-4">
                                    <p class="font-semibold text-slate-900">{{ $dep->user->name }}</p>
                                    <p class="text-xs text-slate-500 font-mono">{{ $dep->user->member_code }}</p>
                                </td>
                                <td class="py-3 pr-4 font-medium">{{ number_format((float) $dep->total_weight_kg, 2) }} kg</td>
                                <td class="py-3 pr-4 font-bold text-emerald-700">+{{ number_format($dep->total_points) }}</td>
                                <td class="py-3 pr-4 text-xs text-slate-500">{{ $dep->created_at->format('d M Y H:i') }}</td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('officer.deposit.receipt', $dep) }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">Lihat Struk</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

{{-- Quick Add Waste Type Modal --}}
<div id="add-waste-modal" class="no-print hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
    <div class="w-full max-w-lg rounded-3xl bg-white border border-slate-200 shadow-2xl p-6 flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-slate-900">Tambah Jenis Sampah Baru</h3>
                <p class="text-xs text-slate-500">Data baru akan langsung muncul di dropdown POS Setor Sampah.</p>
            </div>
            <button type="button" data-close-add-waste class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-sm cursor-pointer">&times;</button>
        </div>

        <form method="POST" action="{{ route('officer.waste-types.store') }}" class="flex flex-col gap-3.5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Jenis Sampah</label>
                <input name="name" type="text" required placeholder="Misal: Besi Tua / Seng"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                    <select name="category" data-custom-select required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white focus:border-emerald-500 outline-none">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->value }}">{{ $cat->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Satuan</label>
                    <select name="unit" data-custom-select required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm bg-white focus:border-emerald-500 outline-none">
                        @foreach ($units as $unit)
                            <option value="{{ $unit->value }}">{{ $unit->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Poin / Satuan</label>
                    <input name="points_per_unit" type="number" min="1" required placeholder="250"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-emerald-500 outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi (Opsional)</label>
                <input name="description" type="text" placeholder="Panduan pemilahan singkat..."
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-500 outline-none">
            </div>

            <label class="flex items-center gap-2 text-xs text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_recyclable" value="1" checked class="rounded text-emerald-600">
                Termasuk sampah daur ulang
            </label>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" data-close-add-waste class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs cursor-pointer">
                    Simpan Jenis Sampah
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const wasteTypes = @json($wasteTypesJson);

    // Quick Add Waste Modal
    const addWasteModal = document.getElementById('add-waste-modal');
    const openAddWasteBtn = document.getElementById('open-add-waste-modal');
    if (addWasteModal && openAddWasteBtn) {
        openAddWasteBtn.addEventListener('click', () => addWasteModal.classList.remove('hidden'));
        addWasteModal.querySelectorAll('[data-close-add-waste]').forEach((btn) => {
            btn.addEventListener('click', () => addWasteModal.classList.add('hidden'));
        });
        addWasteModal.addEventListener('click', (e) => {
            if (e.target === addWasteModal) addWasteModal.classList.add('hidden');
        });
    }

    // Customer Search & Selection
    const searchInput = document.getElementById('customer-search');
    const resultsContainer = document.getElementById('customer-results');
    const selectedUserIdInput = document.getElementById('selected-user-id');
    const selectedCard = document.getElementById('selected-customer-card');
    const selectedName = document.getElementById('selected-customer-name');
    const selectedMeta = document.getElementById('selected-customer-meta');
    const selectedPoints = document.getElementById('selected-customer-points');

    function selectCustomer(c) {
        selectedUserIdInput.value = c.id;
        selectedName.textContent = c.name;
        selectedMeta.textContent = `${c.member_code} • ${c.phone || '-'}`;
        selectedPoints.textContent = `${Number(c.points_balance).toLocaleString('id-ID')} Poin`;
        selectedCard.classList.remove('hidden');
    }

    function bindCustomerButtons() {
        resultsContainer.querySelectorAll('[data-select-customer]').forEach((btn) => {
            btn.addEventListener('click', () => {
                selectCustomer({
                    id: btn.dataset.id,
                    name: btn.dataset.name,
                    member_code: btn.dataset.code,
                    phone: btn.dataset.phone,
                    points_balance: btn.dataset.points,
                });
            });
        });
    }
    bindCustomerButtons();

    let searchTimer = null;
    searchInput.addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(async () => {
            const q = encodeURIComponent(searchInput.value.trim());
            const res = await fetch(`{{ route('officer.customers.search') }}?q=${q}`);
            const json = await res.json();
            const list = json.data || [];

            if (list.length === 0) {
                resultsContainer.innerHTML = '<p class="text-xs text-slate-500 col-span-2 py-2">Nasabah tidak ditemukan.</p>';
                return;
            }

            resultsContainer.innerHTML = list.map((c) => `
                <button type="button" data-select-customer
                    data-id="${c.id}" data-name="${c.name}" data-code="${c.member_code}"
                    data-phone="${c.phone || ''}" data-points="${c.points_balance}"
                    class="text-left p-3 rounded-xl border border-slate-200 hover:border-emerald-500 hover:bg-emerald-50/50 transition cursor-pointer flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-slate-900 truncate">${c.name}</p>
                        <p class="text-xs text-slate-500 font-mono">${c.member_code} &bull; ${c.phone || '-'}</p>
                    </div>
                    <span class="text-xs font-bold text-amber-600 shrink-0">${Number(c.points_balance).toLocaleString('id-ID')} pts</span>
                </button>
            `).join('');

            bindCustomerButtons();

            const exact = list.find((c) => c.member_code.toLowerCase() === searchInput.value.trim().toLowerCase());
            if (exact) {
                selectCustomer(exact);
            }
        }, 200);
    });

    // Dynamic Multi-Item Rows with Custom Searchable Dropdown
    const itemsContainer = document.getElementById('items-container');
    const addItemBtn = document.getElementById('add-item-btn');
    const summaryCount = document.getElementById('summary-count');
    const summaryWeight = document.getElementById('summary-weight');
    const summaryPoints = document.getElementById('summary-points');
    let rowIndex = 0;

    function closeAllDropdowns(exceptPanel = null) {
        document.querySelectorAll('[data-dropdown-panel]').forEach((panel) => {
            if (panel !== exceptPanel) {
                panel.classList.add('hidden');
            }
        });
    }

    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-custom-dropdown]')) {
            closeAllDropdowns();
        }
    });

    function recalculateTotals() {
        const rows = itemsContainer.querySelectorAll('[data-item-row]');
        let totalWeight = 0;
        let totalPoints = 0;

        rows.forEach((row) => {
            const hiddenInput = row.querySelector('[data-waste-id-input]');
            const qtyInput = row.querySelector('[data-qty-input]');
            const condInput = row.querySelector('[data-cond-input]');
            const unitLabel = row.querySelector('[data-unit-label]');
            const subtotalEl = row.querySelector('[data-subtotal-label]');

            const selectedWaste = wasteTypes.find((w) => String(w.id) === String(hiddenInput.value)) || wasteTypes[0];
            if (!selectedWaste) return;

            const rate = parseFloat(selectedWaste.points_per_unit || 0);
            const unit = selectedWaste.unit || 'kg';
            const qty = Math.max(0, parseFloat(qtyInput.value || '0'));
            const mult = parseFloat(condInput.value || '1');

            const subtotal = Math.floor(qty * rate * mult);

            unitLabel.textContent = unit;
            subtotalEl.textContent = `+${subtotal.toLocaleString('id-ID')} Poin`;

            if (unit === 'kg') {
                totalWeight += qty;
            }
            totalPoints += subtotal;
        });

        summaryCount.textContent = `${rows.length} item`;
        summaryWeight.textContent = `${totalWeight.toFixed(2)} kg`;
        summaryPoints.textContent = `${totalPoints.toLocaleString('id-ID')} Poin`;
    }

    function addRow() {
        if (wasteTypes.length === 0) {
            itemsContainer.innerHTML = '<p class="text-xs text-rose-600">Belum ada jenis sampah aktif. Klik "+ Jenis Sampah Baru" di atas.</p>';
            return;
        }

        const idx = rowIndex++;
        const defaultWaste = wasteTypes[0];
        let activeCategory = 'ALL';

        const row = document.createElement('div');
        row.setAttribute('data-item-row', 'true');
        row.className = 'p-4 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col gap-3';
        row.innerHTML = `
            <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
                {{-- Custom Waste Picker --}}
                <div class="flex-1 relative" data-custom-dropdown>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jenis Sampah</label>
                    <input type="hidden" name="items[${idx}][waste_type_id]" data-waste-id-input value="${defaultWaste.id}">
                    <button type="button" data-dropdown-trigger
                        class="w-full text-left rounded-xl border border-slate-300 bg-white hover:border-emerald-500 px-3.5 py-2.5 flex items-center justify-between gap-2 shadow-2xs transition cursor-pointer">
                        <div class="flex items-center gap-2 min-w-0">
                            <span data-selected-badge class="px-2 py-0.5 rounded-full text-[10px] font-bold border shrink-0 ${defaultWaste.badge_classes}">${defaultWaste.category}</span>
                            <span data-selected-name class="text-sm font-bold text-slate-900 truncate">${defaultWaste.name}</span>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span data-selected-rate class="text-xs font-extrabold text-amber-600">${Number(defaultWaste.points_per_unit).toLocaleString('id-ID')} pts/${defaultWaste.unit}</span>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </button>

                    {{-- Custom Dropdown Panel --}}
                    <div data-dropdown-panel class="hidden absolute left-0 right-0 mt-2 z-40 rounded-2xl bg-white border border-slate-200 shadow-xl p-3 flex flex-col gap-2.5">
                        <input type="text" data-dropdown-search placeholder="Cari jenis sampah (plastik, kardus, jelantah)..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs focus:bg-white focus:border-emerald-500 outline-none">
                        <div data-category-tabs class="flex flex-wrap gap-1.5">
                            <button type="button" data-cat-tab="ALL" class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-600 text-white cursor-pointer">Semua</button>
                            <button type="button" data-cat-tab="ORGANIK" class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 cursor-pointer">Organik</button>
                            <button type="button" data-cat-tab="ANORGANIK" class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 cursor-pointer">Anorganik</button>
                            <button type="button" data-cat-tab="DAUR_ULANG" class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 cursor-pointer">Daur Ulang</button>
                            <button type="button" data-cat-tab="KHUSUS_B3" class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 cursor-pointer">Khusus / B3</button>
                        </div>
                        <div data-dropdown-list class="max-h-56 overflow-y-auto flex flex-col gap-1 pr-0.5"></div>
                    </div>
                </div>

                {{-- Quantity Input --}}
                <div class="w-full sm:w-32">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Jumlah (<span data-unit-label>${defaultWaste.unit}</span>)</label>
                    <input name="items[${idx}][quantity]" data-qty-input type="number"
                        step="${defaultWaste.unit === 'pcs' ? '1' : '0.01'}"
                        min="${defaultWaste.unit === 'pcs' ? '1' : '0.01'}"
                        value="${defaultWaste.unit === 'pcs' ? '1' : '1.00'}"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm font-bold text-slate-900 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none">
                </div>
            </div>

            {{-- Bottom Row: Flexible Quality Percentage (Presets + Custom %) + Subtotal + Remove --}}
            <div class="flex flex-wrap items-center justify-between gap-3 pt-2.5 border-t border-slate-200/70">
                <div class="flex flex-wrap items-center gap-1.5">
                    <input type="hidden" name="items[${idx}][quality_multiplier]" data-cond-input value="1.00">
                    <span class="text-[11px] font-semibold text-slate-500 mr-1">Kualitas:</span>
                    <button type="button" data-cond-btn="100"
                        class="px-2.5 py-1.5 rounded-xl text-xs font-bold border bg-emerald-600 text-white border-emerald-600 transition cursor-pointer">
                        100% Bersih
                    </button>
                    <button type="button" data-cond-btn="75"
                        class="px-2.5 py-1.5 rounded-xl text-xs font-bold border bg-white text-slate-600 border-slate-200 hover:bg-slate-100 transition cursor-pointer">
                        75% Cukup
                    </button>
                    <button type="button" data-cond-btn="50"
                        class="px-2.5 py-1.5 rounded-xl text-xs font-bold border bg-white text-slate-600 border-slate-200 hover:bg-slate-100 transition cursor-pointer">
                        50% Kotor
                    </button>
                    <button type="button" data-cond-btn="25"
                        class="px-2.5 py-1.5 rounded-xl text-xs font-bold border bg-white text-slate-600 border-slate-200 hover:bg-slate-100 transition cursor-pointer">
                        25% Rusak
                    </button>
                    <div class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-2 py-1 focus-within:border-emerald-500 focus-within:ring-2 focus-within:ring-emerald-500/20">
                        <input type="number" data-cond-custom min="1" max="100" step="1" value="100"
                            aria-label="Persentase kualitas custom"
                            class="w-12 text-xs font-bold text-slate-900 text-right outline-none">
                        <span class="text-xs font-bold text-slate-500 pl-0.5">%</span>
                    </div>
                </div>

                <div class="flex items-center gap-3 ml-auto">
                    <span data-subtotal-label class="text-sm font-extrabold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-xl">+0 Poin</span>
                    <button type="button" data-remove-row class="text-xs font-bold text-rose-600 hover:text-rose-700 px-2 py-1 rounded-lg hover:bg-rose-50 transition cursor-pointer">
                        Hapus
                    </button>
                </div>
            </div>
        `;

        const hiddenWasteInput = row.querySelector('[data-waste-id-input]');
        const triggerBtn = row.querySelector('[data-dropdown-trigger]');
        const panel = row.querySelector('[data-dropdown-panel]');
        const searchBox = row.querySelector('[data-dropdown-search]');
        const listEl = row.querySelector('[data-dropdown-list]');
        const selectedBadge = row.querySelector('[data-selected-badge]');
        const selectedNameEl = row.querySelector('[data-selected-name]');
        const selectedRateEl = row.querySelector('[data-selected-rate]');

        function renderOptions() {
            const term = searchBox.value.trim().toLowerCase();
            const currentId = String(hiddenWasteInput.value);

            const filtered = wasteTypes.filter((w) => {
                const matchCat = activeCategory === 'ALL' || w.category_value === activeCategory;
                const matchText = term === '' || w.name.toLowerCase().includes(term) || w.category.toLowerCase().includes(term);
                return matchCat && matchText;
            });

            if (filtered.length === 0) {
                listEl.innerHTML = '<p class="text-xs text-slate-500 text-center py-4">Jenis sampah tidak ditemukan.</p>';
                return;
            }

            listEl.innerHTML = filtered.map((w) => {
                const isSelected = String(w.id) === currentId;
                return `
                    <button type="button" data-option-id="${w.id}"
                        class="w-full text-left px-3 py-2.5 rounded-xl flex items-center justify-between gap-2 transition cursor-pointer ${isSelected ? 'bg-emerald-50 border border-emerald-300' : 'hover:bg-slate-50 border border-transparent'}">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border shrink-0 ${w.badge_classes}">${w.category}</span>
                            <span class="text-xs font-bold text-slate-900 truncate">${w.name}</span>
                        </div>
                        <span class="text-xs font-extrabold text-amber-600 shrink-0">${Number(w.points_per_unit).toLocaleString('id-ID')} pts/${w.unit}</span>
                    </button>
                `;
            }).join('');

            listEl.querySelectorAll('[data-option-id]').forEach((optBtn) => {
                optBtn.addEventListener('click', () => {
                    const chosen = wasteTypes.find((w) => String(w.id) === String(optBtn.dataset.optionId));
                    if (!chosen) return;
                    hiddenWasteInput.value = chosen.id;
                    selectedBadge.className = `px-2 py-0.5 rounded-full text-[10px] font-bold border shrink-0 ${chosen.badge_classes}`;
                    selectedBadge.textContent = chosen.category;
                    selectedNameEl.textContent = chosen.name;
                    selectedRateEl.textContent = `${Number(chosen.points_per_unit).toLocaleString('id-ID')} pts/${chosen.unit}`;

                    // Sesuaikan input angka: pcs = bilangan bulat (step 1), kg/liter = desimal (step 0.01)
                    const qtyEl = row.querySelector('[data-qty-input]');
                    if (chosen.unit === 'pcs') {
                        qtyEl.step = '1';
                        qtyEl.min = '1';
                        qtyEl.value = String(Math.max(1, Math.round(parseFloat(qtyEl.value) || 1)));
                    } else {
                        qtyEl.step = '0.01';
                        qtyEl.min = '0.01';
                    }

                    panel.classList.add('hidden');
                    recalculateTotals();
                });
            });
        }

        triggerBtn.addEventListener('click', () => {
            const wasHidden = panel.classList.contains('hidden');
            closeAllDropdowns(panel);
            if (wasHidden) {
                panel.classList.remove('hidden');
                renderOptions();
                searchBox.focus();
            } else {
                panel.classList.add('hidden');
            }
        });

        searchBox.addEventListener('input', renderOptions);

        row.querySelectorAll('[data-cat-tab]').forEach((tabBtn) => {
            tabBtn.addEventListener('click', () => {
                activeCategory = tabBtn.dataset.catTab;
                row.querySelectorAll('[data-cat-tab]').forEach((t) => {
                    const active = t.dataset.catTab === activeCategory;
                    t.className = active
                        ? 'px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-600 text-white cursor-pointer'
                        : 'px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 cursor-pointer';
                });
                renderOptions();
            });
        });

        // Condition presets + custom percentage (1% - 100%)
        const condInput = row.querySelector('[data-cond-input]');
        const condCustomInput = row.querySelector('[data-cond-custom]');
        const condButtons = row.querySelectorAll('[data-cond-btn]');

        function setQualityPercent(percentValue) {
            const clamped = Math.min(100, Math.max(1, Math.round(Number(percentValue) || 100)));
            condInput.value = (clamped / 100).toFixed(2);
            condCustomInput.value = clamped;

            condButtons.forEach((b) => {
                const active = Number(b.dataset.condBtn) === clamped;
                b.className = active
                    ? 'px-2.5 py-1.5 rounded-xl text-xs font-bold border bg-emerald-600 text-white border-emerald-600 transition cursor-pointer'
                    : 'px-2.5 py-1.5 rounded-xl text-xs font-bold border bg-white text-slate-600 border-slate-200 hover:bg-slate-100 transition cursor-pointer';
            });

            recalculateTotals();
        }

        condButtons.forEach((condBtn) => {
            condBtn.addEventListener('click', () => setQualityPercent(condBtn.dataset.condBtn));
        });

        condCustomInput.addEventListener('input', () => {
            const raw = Number(condCustomInput.value);
            if (!Number.isNaN(raw) && raw >= 1 && raw <= 100) {
                condInput.value = (raw / 100).toFixed(2);
                condButtons.forEach((b) => {
                    const active = Number(b.dataset.condBtn) === raw;
                    b.className = active
                        ? 'px-2.5 py-1.5 rounded-xl text-xs font-bold border bg-emerald-600 text-white border-emerald-600 transition cursor-pointer'
                        : 'px-2.5 py-1.5 rounded-xl text-xs font-bold border bg-white text-slate-600 border-slate-200 hover:bg-slate-100 transition cursor-pointer';
                });
                recalculateTotals();
            }
        });

        condCustomInput.addEventListener('blur', () => {
            setQualityPercent(condCustomInput.value);
        });

        const qtyInputEl = row.querySelector('[data-qty-input]');
        qtyInputEl.addEventListener('input', recalculateTotals);
        qtyInputEl.addEventListener('blur', () => {
            const currentWaste = wasteTypes.find((w) => String(w.id) === String(hiddenWasteInput.value));
            if (currentWaste && currentWaste.unit === 'pcs') {
                qtyInputEl.value = String(Math.max(1, Math.round(parseFloat(qtyInputEl.value) || 1)));
                recalculateTotals();
            }
        });
        row.querySelector('[data-remove-row]').addEventListener('click', () => {
            if (itemsContainer.querySelectorAll('[data-item-row]').length > 1) {
                row.remove();
                recalculateTotals();
            }
        });

        itemsContainer.appendChild(row);
        recalculateTotals();
    }

    addItemBtn.addEventListener('click', addRow);
    addRow();

    document.getElementById('pos-form').addEventListener('submit', (e) => {
        if (!selectedUserIdInput.value) {
            e.preventDefault();
            alert('Silakan pilih nasabah terlebih dahulu sebelum menyimpan setoran.');
            searchInput.focus();
        }
    });
});
</script>
@endpush
