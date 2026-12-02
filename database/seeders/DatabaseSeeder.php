<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\WasteCategory;
use App\Enums\WasteUnit;
use App\Models\DepositTransaction;
use App\Models\PointLedger;
use App\Models\Redemption;
use App\Models\Reward;
use App\Models\User;
use App\Models\WasteType;
use App\Services\DepositService;
use App\Services\RedemptionService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $admin = User::query()->create([
            'member_code' => 'SRT-2026-0001',
            'name' => 'Angga Saputra',
            'email' => 'admin@sortipay.id',
            'phone' => '081100000001',
            'address' => 'Kantor Pusat Bank Sampah SortiPay, Jl. Hijau Lestari No. 1',
            'role' => UserRole::Admin,
            'points_balance' => 0,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $officer = User::query()->create([
            'member_code' => 'SRT-2026-0002',
            'name' => 'Zharazelsia Elsandy',
            'email' => 'petugas@sortipay.id',
            'phone' => '081200000002',
            'address' => 'Posko SortiPay RW 05, Kelurahan Sukamaju',
            'role' => UserRole::Officer,
            'points_balance' => 0,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $nasabah1 = User::query()->create([
            'member_code' => 'SRT-2026-0003',
            'name' => 'Muhamad Reza Fahlei',
            'email' => 'reza@sortipay.id',
            'phone' => '081311112222',
            'address' => 'Jl. Melati No. 14, RT 02 / RW 05',
            'role' => UserRole::User,
            'points_balance' => 0,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $nasabah2 = User::query()->create([
            'member_code' => 'SRT-2026-0004',
            'name' => 'Dwi Cahaya Medika',
            'email' => 'dwi@sortipay.id',
            'phone' => '081333334444',
            'address' => 'Jl. Kenanga No. 8, RT 04 / RW 05',
            'role' => UserRole::User,
            'points_balance' => 0,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $nasabah3 = User::query()->create([
            'member_code' => 'SRT-2026-0005',
            'name' => 'Reva Divayandri',
            'email' => 'reva@sortipay.id',
            'phone' => '081355556666',
            'address' => 'Jl. Flamboyan No. 21, RT 01 / RW 03',
            'role' => UserRole::User,
            'points_balance' => 0,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        // 16 Jenis Sampah Seimbang (Patokan 1 Poin ≈ Rp 10)
        $wasteTypesData = [
            [
                'category' => WasteCategory::DaurUlang,
                'name' => 'Botol PET Bening (Bersih)',
                'unit' => WasteUnit::Kg,
                'points_per_unit' => 350,
                'is_recyclable' => true,
                'description' => 'Botol minuman plastik bening tanpa isi, tutup dan label sebaiknya dipisah.',
            ],
            [
                'category' => WasteCategory::DaurUlang,
                'name' => 'Botol PET Warna (Hijau / Biru)',
                'unit' => WasteUnit::Kg,
                'points_per_unit' => 280,
                'is_recyclable' => true,
                'description' => 'Botol minuman plastik berwarna dalam kondisi kosong dan bersih.',
            ],
            [
                'category' => WasteCategory::DaurUlang,
                'name' => 'Kardus Kering / Karton',
                'unit' => WasteUnit::Kg,
                'points_per_unit' => 180,
                'is_recyclable' => true,
                'description' => 'Kardus kemasan dilipat rapi dalam kondisi kering tidak berminyak.',
            ],
            [
                'category' => WasteCategory::DaurUlang,
                'name' => 'Kertas HVS / Buku Bekas',
                'unit' => WasteUnit::Kg,
                'points_per_unit' => 250,
                'is_recyclable' => true,
                'description' => 'Kertas putih bekas cetak, buku tulis, atau arsip kantor.',
            ],
            [
                'category' => WasteCategory::DaurUlang,
                'name' => 'Koran / Majalah Bekas',
                'unit' => WasteUnit::Kg,
                'points_per_unit' => 200,
                'is_recyclable' => true,
                'description' => 'Tumpukan koran, tabloid, atau majalah bekas dalam kondisi kering.',
            ],
            [
                'category' => WasteCategory::DaurUlang,
                'name' => 'Plastik Kresek / Kemasan Bersih',
                'unit' => WasteUnit::Kg,
                'points_per_unit' => 100,
                'is_recyclable' => true,
                'description' => 'Kantong kresek bersih, plastik bening pembungkus, bebas sisa makanan.',
            ],
            [
                'category' => WasteCategory::Anorganik,
                'name' => 'Gelas Plastik PP / Emberan',
                'unit' => WasteUnit::Kg,
                'points_per_unit' => 200,
                'is_recyclable' => true,
                'description' => 'Gelas air mineral, wadah plastik rumah tangga, ember plastik bersih.',
            ],
            [
                'category' => WasteCategory::Anorganik,
                'name' => 'Kaleng Aluminium',
                'unit' => WasteUnit::Kg,
                'points_per_unit' => 1000,
                'is_recyclable' => true,
                'description' => 'Kaleng minuman bersoda/susu berbahan aluminium yang sudah dibilas.',
            ],
            [
                'category' => WasteCategory::Anorganik,
                'name' => 'Besi Tua / Logam Campur',
                'unit' => WasteUnit::Kg,
                'points_per_unit' => 400,
                'is_recyclable' => true,
                'description' => 'Paku, seng bekas, rangka besi ringan, dan logam rumah tangga.',
            ],
            [
                'category' => WasteCategory::Anorganik,
                'name' => 'Tembaga / Kabel Kupas',
                'unit' => WasteUnit::Kg,
                'points_per_unit' => 2500,
                'is_recyclable' => true,
                'description' => 'Serabut tembaga bersih dari kabel listrik bekas yang sudah dikupas.',
            ],
            [
                'category' => WasteCategory::Anorganik,
                'name' => 'Botol Kaca Utuh',
                'unit' => WasteUnit::Pcs,
                'points_per_unit' => 50,
                'is_recyclable' => true,
                'description' => 'Botol kecap, sirup, atau minuman kaca dalam kondisi utuh tidak pecah.',
            ],
            [
                'category' => WasteCategory::Anorganik,
                'name' => 'Galon Air Bekas (Utuh)',
                'unit' => WasteUnit::Pcs,
                'points_per_unit' => 300,
                'is_recyclable' => true,
                'description' => 'Galon air mineral sekali pakai / rusak dalam kondisi utuh.',
            ],
            [
                'category' => WasteCategory::Organik,
                'name' => 'Sampah Dapur / Sisa Sayur (Kompos)',
                'unit' => WasteUnit::Kg,
                'points_per_unit' => 40,
                'is_recyclable' => true,
                'description' => 'Sisa potongan sayur, kulit buah, dan bahan organik untuk pengomposan.',
            ],
            [
                'category' => WasteCategory::Organik,
                'name' => 'Daun Kering / Ranting Terpilah',
                'unit' => WasteUnit::Kg,
                'points_per_unit' => 30,
                'is_recyclable' => true,
                'description' => 'Dedaunan kering halaman dan ranting kecil bebas plastik.',
            ],
            [
                'category' => WasteCategory::KhususB3,
                'name' => 'Minyak Jelantah',
                'unit' => WasteUnit::Liter,
                'points_per_unit' => 500,
                'is_recyclable' => true,
                'description' => 'Minyak goreng bekas pakai yang disaring dan dikemas dalam botol tertutup.',
            ],
            [
                'category' => WasteCategory::KhususB3,
                'name' => 'E-Waste (Baterai / Kabel / Elektronik Kecil)',
                'unit' => WasteUnit::Kg,
                'points_per_unit' => 600,
                'is_recyclable' => true,
                'description' => 'Kabel bekas, charger rusak, baterai bekas, dan perangkat elektronik kecil.',
            ],
        ];

        $wasteTypes = collect($wasteTypesData)->map(
            fn (array $data): WasteType => WasteType::query()->create($data)
        );

        // 12 Barang Hadiah Bertingkat & Seimbang (Patokan 1 Poin ≈ Rp 10)
        $rewardsData = [
            [
                'name' => 'Sabun Mandi Batang Herbal',
                'category' => 'Kebutuhan Rumah',
                'points_required' => 500,
                'stock' => 40,
                'description' => 'Sabun mandi batang alami lembut untuk penggunaan harian (Tier Hemat).',
            ],
            [
                'name' => 'Mie Instan (Paket 2 pcs)',
                'category' => 'Sembako',
                'points_required' => 650,
                'stock' => 50,
                'description' => 'Paket 2 bungkus mie instan aneka rasa (Tier Hemat).',
            ],
            [
                'name' => 'Kecap Manis Pouch 220ml',
                'category' => 'Sembako',
                'points_required' => 900,
                'stock' => 35,
                'description' => 'Kecap manis kedelai pilihan kemasan refill 220ml.',
            ],
            [
                'name' => 'Tas Belanja Lipat Kanvas Eco',
                'category' => 'Produk Ramah Lingkungan',
                'points_required' => 1000,
                'stock' => 40,
                'description' => 'Tote bag kanvas tebal yang kuat dan dapat dicuci ulang.',
            ],
            [
                'name' => 'Sabun Cuci Piring Ramah Lingkungan 750ml',
                'category' => 'Kebutuhan Rumah',
                'points_required' => 1400,
                'stock' => 25,
                'description' => 'Cairan pencuci piring berbasis bahan nabati biodegradable.',
            ],
            [
                'name' => 'Telur Ayam Negeri 1/2 kg',
                'category' => 'Sembako',
                'points_required' => 1600,
                'stock' => 20,
                'description' => 'Telur ayam segar pilihan berat 500 gram (kemasan tray).',
            ],
            [
                'name' => 'Voucher Pulsa / Paket Data Rp 15.000',
                'category' => 'Voucher',
                'points_required' => 1600,
                'stock' => 30,
                'description' => 'Voucher isi ulang pulsa atau paket data semua operator.',
            ],
            [
                'name' => 'Gula Pasir Kristal 1 kg',
                'category' => 'Sembako',
                'points_required' => 1750,
                'stock' => 30,
                'description' => 'Gula pasir putih bersih kemasan 1 kg.',
            ],
            [
                'name' => 'Minyak Goreng Kemasan 1 Liter',
                'category' => 'Sembako',
                'points_required' => 1900,
                'stock' => 25,
                'description' => 'Minyak goreng sawit berkualitas kemasan pouch 1 liter.',
            ],
            [
                'name' => 'Voucher Token Listrik Rp 20.000',
                'category' => 'Voucher',
                'points_required' => 2200,
                'stock' => 20,
                'description' => 'Voucher token listrik prabayar senilai Rp 20.000.',
            ],
            [
                'name' => 'Beras Premium 2.5 kg',
                'category' => 'Sembako',
                'points_required' => 3800,
                'stock' => 18,
                'description' => 'Beras pulen pilihan kemasan 2.5 kg untuk kebutuhan keluarga.',
            ],
            [
                'name' => 'Paket Sembako Lengkap (Beras 2.5kg + Minyak 1L + Gula 1kg)',
                'category' => 'Sembako',
                'points_required' => 7000,
                'stock' => 10,
                'description' => 'Paket hemat kebutuhan pokok bulanan untuk keluarga.',
            ],
        ];

        $rewards = collect($rewardsData)->map(
            fn (array $data): Reward => Reward::query()->create($data)
        );

        $depositService = app(DepositService::class);
        $redemptionService = app(RedemptionService::class);

        // Helper untuk memundurkan timestamp agar grafik laporan bulanan 6 bulan terisi realistis
        $backdateDeposit = function (DepositTransaction $dep, Carbon $date): void {
            $dep->forceFill(['created_at' => $date, 'updated_at' => $date])->saveQuietly();
            $dep->items()->update(['created_at' => $date, 'updated_at' => $date]);
            PointLedger::query()
                ->where('reference_type', 'deposit_transaction')
                ->where('reference_id', $dep->id)
                ->update(['created_at' => $date]);
        };

        $backdateRedemption = function (Redemption $red, Carbon $date): void {
            $red->forceFill([
                'created_at' => $date,
                'updated_at' => $date,
                'verified_at' => $red->verified_at ? $date->copy()->addHours(2) : null,
                'expires_at' => $date->copy()->addDays(7),
            ])->saveQuietly();
            PointLedger::query()
                ->where('reference_type', 'redemption')
                ->where('reference_id', $red->id)
                ->update(['created_at' => $date]);
        };

        // 5 bulan lalu
        $m5 = now()->subMonths(5)->startOfMonth()->addDays(10);
        $d = $depositService->recordDeposit($nasabah1, $officer, [
            ['waste_type_id' => $wasteTypes[0]->id, 'quantity' => 4.0, 'quality_multiplier' => 1.00],
            ['waste_type_id' => $wasteTypes[2]->id, 'quantity' => 5.5, 'quality_multiplier' => 1.00],
        ], 'Setoran awal program bank sampah.');
        $backdateDeposit($d, $m5);

        // 4 bulan lalu
        $m4 = now()->subMonths(4)->startOfMonth()->addDays(12);
        $d = $depositService->recordDeposit($nasabah2, $officer, [
            ['waste_type_id' => $wasteTypes[7]->id, 'quantity' => 1.5, 'quality_multiplier' => 1.00],
            ['waste_type_id' => $wasteTypes[14]->id, 'quantity' => 2.5, 'quality_multiplier' => 1.00],
        ], 'Setoran kaleng aluminium dan minyak jelantah.');
        $backdateDeposit($d, $m4);

        $r = $redemptionService->createRedemption($nasabah1->fresh(), $rewards[3], 1);
        $redemptionService->completeRedemption($r, $officer);
        $backdateRedemption($r->fresh(), $m4->copy()->addDays(3));

        // 3 bulan lalu
        $m3 = now()->subMonths(3)->startOfMonth()->addDays(8);
        $d = $depositService->recordDeposit($nasabah3, $officer, [
            ['waste_type_id' => $wasteTypes[3]->id, 'quantity' => 6.0, 'quality_multiplier' => 0.85],
            ['waste_type_id' => $wasteTypes[12]->id, 'quantity' => 4.5, 'quality_multiplier' => 1.00],
            ['waste_type_id' => $wasteTypes[10]->id, 'quantity' => 8, 'quality_multiplier' => 1.00],
        ], 'Setoran buku bekas, organik dapur, dan botol kaca.');
        $backdateDeposit($d, $m3);

        // 2 bulan lalu
        $m2 = now()->subMonths(2)->startOfMonth()->addDays(15);
        $d = $depositService->recordDeposit($nasabah1, $officer, [
            ['waste_type_id' => $wasteTypes[0]->id, 'quantity' => 6.0, 'quality_multiplier' => 1.00],
            ['waste_type_id' => $wasteTypes[8]->id, 'quantity' => 3.5, 'quality_multiplier' => 1.00],
        ], 'Setoran botol PET dan besi tua rumah tangga.');
        $backdateDeposit($d, $m2);

        $r = $redemptionService->createRedemption($nasabah2->fresh(), $rewards[8], 1);
        $redemptionService->completeRedemption($r, $officer);
        $backdateRedemption($r->fresh(), $m2->copy()->addDays(2));

        // 1 bulan lalu
        $m1 = now()->subMonth()->startOfMonth()->addDays(14);
        $d = $depositService->recordDeposit($nasabah2, $officer, [
            ['waste_type_id' => $wasteTypes[15]->id, 'quantity' => 2.5, 'quality_multiplier' => 1.00],
            ['waste_type_id' => $wasteTypes[6]->id, 'quantity' => 4.0, 'quality_multiplier' => 1.00],
            ['waste_type_id' => $wasteTypes[13]->id, 'quantity' => 5.0, 'quality_multiplier' => 1.00],
        ], 'Setoran e-waste, emberan plastik, dan daun kering.');
        $backdateDeposit($d, $m1);

        $r = $redemptionService->createRedemption($nasabah3->fresh(), $rewards[1], 1);
        $redemptionService->completeRedemption($r, $officer);
        $backdateRedemption($r->fresh(), $m1->copy()->addDays(4));

        // Bulan ini (hari ini)
        $depositService->recordDeposit($nasabah1, $officer, [
            ['waste_type_id' => $wasteTypes[0]->id, 'quantity' => 3.5, 'quality_multiplier' => 1.00],
            ['waste_type_id' => $wasteTypes[14]->id, 'quantity' => 2.0, 'quality_multiplier' => 1.00],
            ['waste_type_id' => $wasteTypes[10]->id, 'quantity' => 6, 'quality_multiplier' => 1.00],
        ], 'Setoran rutin mingguan kondisi bersih dan terpilah.');

        $depositService->recordDeposit($nasabah3, $officer, [
            ['waste_type_id' => $wasteTypes[7]->id, 'quantity' => 1.4, 'quality_multiplier' => 1.00],
            ['waste_type_id' => $wasteTypes[2]->id, 'quantity' => 4.0, 'quality_multiplier' => 0.75],
        ], 'Setoran kaleng aluminium dan kardus agak lembab.');

        // Tiket PENDING aktif bulan ini untuk pengujian verifikasi petugas
        $redemptionService->createRedemption($nasabah1->fresh(), $rewards[8], 1);

        unset($admin);
    }
}
