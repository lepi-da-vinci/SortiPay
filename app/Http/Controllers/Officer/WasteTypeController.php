<?php

namespace App\Http\Controllers\Officer;

use App\Enums\WasteCategory;
use App\Enums\WasteUnit;
use App\Http\Controllers\Controller;
use App\Models\WasteType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WasteTypeController extends Controller
{
    public function index(): View
    {
        $wasteTypes = WasteType::query()
            ->orderByDesc('is_active')
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return view('officer.waste-types.index', [
            'wasteTypes' => $wasteTypes,
            'categories' => WasteCategory::cases(),
            'units' => WasteUnit::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', Rule::enum(WasteCategory::class)],
            'name' => ['required', 'string', 'max:100'],
            'unit' => ['required', Rule::enum(WasteUnit::class)],
            'points_per_unit' => ['required', 'integer', 'min:1', 'max:100000'],
            'is_recyclable' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama jenis sampah wajib diisi.',
            'category.required' => 'Kategori sampah wajib dipilih.',
            'unit.required' => 'Satuan sampah wajib dipilih.',
            'points_per_unit.required' => 'Tarif poin per satuan wajib diisi.',
            'points_per_unit.min' => 'Tarif poin minimal 1.',
        ]);

        WasteType::query()->create([
            'category' => $validated['category'],
            'name' => $validated['name'],
            'unit' => $validated['unit'],
            'points_per_unit' => $validated['points_per_unit'],
            'is_recyclable' => $request->boolean('is_recyclable', true),
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        return back()->with('success', "Jenis sampah \"{$validated['name']}\" berhasil ditambahkan ke daftar POS.");
    }
}
