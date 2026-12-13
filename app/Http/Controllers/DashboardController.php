<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Models\Harvest;
use App\Models\CoffeeTransaction;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $query = CoffeeTransaction::query();

        if ($user->role === 'petani') {
            $query->where('farmer_id', $user->farmer_id);
        }

        $totalTransactions = (clone $query)->count();

        $totalWeight = (clone $query)->sum('weight_kg');

        $totalValue = in_array($user->role, ['admin', 'petugas'])
            ? (clone $query)->sum('total_amount')
            : 0;

        $totalFarmers = in_array($user->role, ['admin', 'petugas'])
            ? Farmer::count()
            : 0;

        $totalHarvests = $user->role === 'petani'
            ? Harvest::where('farmer_id', $user->farmer_id)->count()
            : Harvest::count();

        $recent = (clone $query)
            ->with('farmer')
            ->latest('transaction_date')
            ->take(5)
            ->get();

        // Grafik transaksi enam bulan terakhir
        $monthlyData = (clone $query)
            ->selectRaw("DATE_FORMAT(transaction_date, '%Y-%m') as period")
            ->selectRaw("SUM(total_amount) as total")
            ->whereBetween('transaction_date', [
                now()->subMonths(5)->startOfMonth()->toDateString(),
                now()->endOfMonth()->toDateString()
            ])
            ->groupBy('period')
            ->orderBy('period')
            ->pluck('total', 'period');

        $monthlyLabels = [];
        $monthlyValues = [];

        for ($i = 5; $i >= 0; $i--) {

            $date = Carbon::now()->subMonths($i);
            $period = $date->format('Y-m');

            $monthlyLabels[] = $date->format('M Y');
            $monthlyValues[] = (float) $monthlyData->get($period, 0);
        }

        // Status pembayaran
        $statusData = (clone $query)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $paidCount = (int) $statusData->get('Lunas', 0);
        $unpaidCount = (int) $statusData->get('Belum Dibayar', 0);

        // Transaksi per wilayah
        $regionData = in_array($user->role, ['admin', 'petugas'])
            ? DB::table('transactions')
                ->join('farmers', 'transactions.farmer_id', '=', 'farmers.id')
                ->select('farmers.region')
                ->selectRaw('COUNT(transactions.id) as total')
                ->groupBy('farmers.region')
                ->get()
            : collect();

        return view('dashboard', compact(
            'totalTransactions',
            'totalWeight',
            'totalValue',
            'totalFarmers',
            'totalHarvests',
            'recent',
            'monthlyLabels',
            'monthlyValues',
            'paidCount',
            'unpaidCount',
            'regionData'
        ));
    }
}
