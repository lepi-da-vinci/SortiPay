<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RedemptionStatus;
use App\Enums\WasteCategory;
use App\Http\Controllers\Controller;
use App\Models\DepositItem;
use App\Models\DepositTransaction;
use App\Models\Redemption;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * @var array<int, string>
     */
    private const MONTH_NAMES = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public function index(Request $request): View
    {
        $year = (int) $request->query('year', now()->year);
        $selectedMonth = $request->query('month');
        $monthFilter = is_numeric($selectedMonth) && (int) $selectedMonth >= 1 && (int) $selectedMonth <= 12
            ? (int) $selectedMonth
            : null;

        $availableYears = DepositTransaction::query()
            ->get(['created_at'])
            ->toBase()
            ->map(fn (DepositTransaction $d): int => (int) $d->created_at->year)
            ->push((int) now()->year)
            ->unique()
            ->sortDesc()
            ->values();

        $isDaily = $monthFilter !== null;
        $breakdownRows = $isDaily
            ? $this->buildDailyBreakdown($year, $monthFilter)
            : $this->buildMonthlyBreakdown($year);

        $periodStart = $isDaily
            ? Carbon::create($year, $monthFilter, 1)->startOfMonth()
            : Carbon::create($year, 1, 1)->startOfYear();
        $periodEnd = $isDaily
            ? Carbon::create($year, $monthFilter, 1)->endOfMonth()
            : Carbon::create($year, 12, 31)->endOfYear();

        $periodLabel = $isDaily
            ? self::MONTH_NAMES[$monthFilter].' '.$year
            : 'Tahun '.$year;

        $periodDeposits = DepositTransaction::query()
            ->with('user:id,name,member_code')
            ->whereBetween('created_at', [$periodStart, $periodEnd])
            ->get();

        $periodRedemptions = Redemption::query()
            ->whereBetween('created_at', [$periodStart, $periodEnd])
            ->whereIn('status', [RedemptionStatus::Pending, RedemptionStatus::Completed])
            ->get();

        $categoryRaw = DepositItem::query()
            ->join('waste_types', 'deposit_items.waste_type_id', '=', 'waste_types.id')
            ->whereBetween('deposit_items.created_at', [$periodStart, $periodEnd])
            ->selectRaw('waste_types.category as category, SUM(deposit_items.quantity) as total_qty, SUM(deposit_items.subtotal_points) as total_points')
            ->groupBy('waste_types.category')
            ->get()
            ->keyBy('category');

        $categoryChart = collect(WasteCategory::cases())->map(function (WasteCategory $cat) use ($categoryRaw): array {
            $row = $categoryRaw->get($cat->value);

            return [
                'label' => $cat->label(),
                'code' => $cat->value,
                'points' => (int) ($row->total_points ?? 0),
                'qty' => round((float) ($row->total_qty ?? 0), 2),
            ];
        })->values();

        $topCustomers = $periodDeposits
            ->groupBy('user_id')
            ->map(function (Collection $group): array {
                /** @var DepositTransaction $first */
                $first = $group->first();

                return [
                    'name' => $first->user->name,
                    'member_code' => $first->user->member_code,
                    'deposits_count' => $group->count(),
                    'total_weight_kg' => round((float) $group->sum('total_weight_kg'), 2),
                    'total_points' => (int) $group->sum('total_points'),
                ];
            })
            ->sortByDesc('total_points')
            ->take(5)
            ->values();

        $chartPayload = [
            'periodLabel' => $periodLabel,
            'granularity' => $isDaily ? 'Harian' : 'Bulanan',
            'labels' => $breakdownRows->pluck('short_label')->all(),
            'weights' => $breakdownRows->pluck('total_weight_kg')->all(),
            'pointsIn' => $breakdownRows->pluck('points_in')->all(),
            'pointsOut' => $breakdownRows->pluck('points_out')->all(),
            'categoryLabels' => $categoryChart->pluck('label')->all(),
            'categoryPoints' => $categoryChart->pluck('points')->all(),
        ];

        return view('admin.reports.index', [
            'year' => $year,
            'monthFilter' => $monthFilter,
            'isDaily' => $isDaily,
            'periodLabel' => $periodLabel,
            'months' => self::MONTH_NAMES,
            'availableYears' => $availableYears,
            'breakdownRows' => $breakdownRows,
            'categoryChart' => $categoryChart,
            'topCustomers' => $topCustomers,
            'chartPayload' => $chartPayload,
            'summary' => [
                'deposits_count' => $periodDeposits->count(),
                'total_weight_kg' => round((float) $periodDeposits->sum('total_weight_kg'), 2),
                'points_in' => (int) $periodDeposits->sum('total_points'),
                'points_out' => (int) $periodRedemptions->sum('total_points_spent'),
                'redemptions_count' => $periodRedemptions->count(),
            ],
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $year = (int) $request->query('year', now()->year);
        $selectedMonth = $request->query('month');
        $monthFilter = is_numeric($selectedMonth) && (int) $selectedMonth >= 1 && (int) $selectedMonth <= 12
            ? (int) $selectedMonth
            : null;

        $isDaily = $monthFilter !== null;
        $rows = $isDaily
            ? $this->buildDailyBreakdown($year, $monthFilter)
            : $this->buildMonthlyBreakdown($year);

        $fileName = $isDaily
            ? sprintf('laporan-harian-sortipay-%d-%02d.csv', $year, $monthFilter)
            : sprintf('laporan-bulanan-sortipay-%d.csv', $year);

        return response()->streamDownload(function () use ($rows, $year, $isDaily): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Tahun', $isDaily ? 'Tanggal' : 'Bulan', 'Jumlah Setoran', 'Total Berat (kg)', 'Poin Masuk', 'Jumlah Penukaran', 'Poin Ditukar']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $year,
                    $row['label'],
                    $row['deposits_count'],
                    number_format($row['total_weight_kg'], 2, '.', ''),
                    $row['points_in'],
                    $row['redemptions_count'],
                    $row['points_out'],
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return Collection<int, array{key: int, label: string, short_label: string, deposits_count: int, total_weight_kg: float, points_in: int, redemptions_count: int, points_out: int}>
     */
    private function buildMonthlyBreakdown(int $year): Collection
    {
        $start = Carbon::create($year, 1, 1)->startOfYear();
        $end = Carbon::create($year, 12, 31)->endOfYear();

        $deposits = DepositTransaction::query()
            ->whereBetween('created_at', [$start, $end])
            ->get(['created_at', 'total_weight_kg', 'total_points']);

        $redemptions = Redemption::query()
            ->whereBetween('created_at', [$start, $end])
            ->whereIn('status', [RedemptionStatus::Pending, RedemptionStatus::Completed])
            ->get(['created_at', 'total_points_spent']);

        $depositsByMonth = $deposits->groupBy(fn (DepositTransaction $d): int => (int) $d->created_at->month);
        $redemptionsByMonth = $redemptions->groupBy(fn (Redemption $r): int => (int) $r->created_at->month);

        return collect(self::MONTH_NAMES)->map(function (string $monthName, int $monthNum) use ($depositsByMonth, $redemptionsByMonth): array {
            $depGroup = $depositsByMonth->get($monthNum, collect());
            $redGroup = $redemptionsByMonth->get($monthNum, collect());

            return [
                'key' => $monthNum,
                'label' => $monthName,
                'short_label' => substr($monthName, 0, 3),
                'deposits_count' => $depGroup->count(),
                'total_weight_kg' => round((float) $depGroup->sum('total_weight_kg'), 2),
                'points_in' => (int) $depGroup->sum('total_points'),
                'redemptions_count' => $redGroup->count(),
                'points_out' => (int) $redGroup->sum('total_points_spent'),
            ];
        })->values();
    }

    /**
     * @return Collection<int, array{key: int, label: string, short_label: string, deposits_count: int, total_weight_kg: float, points_in: int, redemptions_count: int, points_out: int}>
     */
    private function buildDailyBreakdown(int $year, int $month): Collection
    {
        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $daysInMonth = $start->daysInMonth;
        $shortMonth = substr(self::MONTH_NAMES[$month], 0, 3);

        $deposits = DepositTransaction::query()
            ->whereBetween('created_at', [$start, $end])
            ->get(['created_at', 'total_weight_kg', 'total_points']);

        $redemptions = Redemption::query()
            ->whereBetween('created_at', [$start, $end])
            ->whereIn('status', [RedemptionStatus::Pending, RedemptionStatus::Completed])
            ->get(['created_at', 'total_points_spent']);

        $depositsByDay = $deposits->groupBy(fn (DepositTransaction $d): int => (int) $d->created_at->day);
        $redemptionsByDay = $redemptions->groupBy(fn (Redemption $r): int => (int) $r->created_at->day);

        return collect(range(1, $daysInMonth))->map(function (int $day) use ($depositsByDay, $redemptionsByDay, $shortMonth): array {
            $depGroup = $depositsByDay->get($day, collect());
            $redGroup = $redemptionsByDay->get($day, collect());

            return [
                'key' => $day,
                'label' => "{$day} {$shortMonth}",
                'short_label' => (string) $day,
                'deposits_count' => $depGroup->count(),
                'total_weight_kg' => round((float) $depGroup->sum('total_weight_kg'), 2),
                'points_in' => (int) $depGroup->sum('total_points'),
                'redemptions_count' => $redGroup->count(),
                'points_out' => (int) $redGroup->sum('total_points_spent'),
            ];
        })->values();
    }
}
