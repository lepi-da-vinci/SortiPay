<?php

namespace App\Http\Controllers\Officer;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $customers = User::query()
            ->where('role', UserRole::User)
            ->withCount('deposits')
            ->withSum('deposits', 'total_weight_kg')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('member_code', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12);

        return view('officer.customers.index', [
            'customers' => $customers,
            'search' => $search,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['nullable', 'string', 'min:8'],
        ], [
            'name.required' => 'Nama lengkap nasabah wajib diisi.',
            'email.required' => 'Email nasabah wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'Nomor HP nasabah wajib diisi.',
            'phone.unique' => 'Nomor HP sudah terdaftar.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $plainPassword = ! empty($validated['password']) ? $validated['password'] : 'password';

        $customer = User::query()->create([
            'member_code' => User::generateMemberCode(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
            'role' => UserRole::User,
            'points_balance' => 0,
            'password' => Hash::make($plainPassword),
            'email_verified_at' => now(),
        ]);

        return back()->with('success', "Nasabah {$customer->name} berhasil didaftarkan! Kode Member: {$customer->member_code} (Sandi awal: {$plainPassword}).");
    }
}
