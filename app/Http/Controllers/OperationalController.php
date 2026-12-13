<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Models\Harvest;
use App\Models\CoffeeTransaction;
use App\Models\QualityCheck;
use App\Models\Payment;
use App\Models\Inventory;
use App\Models\Distribution;
use App\Models\MovIndicator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OperationalController extends Controller
{
    // DATA PETANI
    public function farmers()
    {
        $farmers = Farmer::withCount('harvests')
            ->orderBy('name')->get();

        return view('farmers.index', compact('farmers'));
    }

    public function farmerStore(Request $request)
    {
        $data = $request->validate([
            'farmer_code' => 'required|unique:farmers',
            'name' => 'required',
            'phone' => 'nullable',
            'village' => 'nullable',
            'region' => 'required'
        ]);

        Farmer::create($data);

        return back()->with('success', 'Petani berhasil ditambahkan.');
    }

    public function farmerEdit(Farmer $farmer)
    {
        return view('farmers.edit', compact('farmer'));
    }

    public function farmerUpdate(Request $request, Farmer $farmer)
    {
        $data = $request->validate([
            'farmer_code' => 'required|unique:farmers,farmer_code,' . $farmer->id,
            'name' => 'required',
            'phone' => 'nullable',
            'village' => 'nullable',
            'region' => 'required'
        ]);

        $farmer->update($data);

        return redirect()->route('farmers.index')
            ->with('success', 'Data petani berhasil diperbarui.');
    }

    public function farmerDestroy(Farmer $farmer)
    {
        if ($farmer->harvests()->exists()) {
            return back()->with('error',
                'Petani memiliki riwayat panen dan tidak dapat dihapus.');
        }

        $farmer->delete();

        return back()->with('success', 'Petani berhasil dihapus.');
    }

    // DATA PANEN
    public function harvests()
    {
        $query = Harvest::with('farmer')->latest();

        if (auth()->user()->role === 'petani') {
            $query->where('farmer_id', auth()->user()->farmer_id);
        }

        $harvests = $query->get();

        $farmers = Farmer::orderBy('name')->get();

        return view('harvests.index', compact('harvests', 'farmers'));
    }

    public function harvestStore(Request $request)
    {
        $user = auth()->user();

        if ($user->role === 'petani') {
            $farmerId = $user->farmer_id;

            if (!$farmerId) {
                abort(403, 'Akun belum terhubung dengan data petani.');
            }
        } else {
            $request->validate([
                'farmer_id' => 'required|exists:farmers,id'
            ]);

            $farmerId = $request->farmer_id;
        }

        $data = $request->validate([
            'harvest_date' => 'required|date',
            'estimated_weight_kg' => 'nullable|numeric|min:0',
            'weight_kg' => 'required|numeric|min:0.1',
            'coffee_type' => 'required',
            'notes' => 'nullable'
        ]);

        $data['farmer_id'] = $farmerId;

        Harvest::create($data);

        return back()->with(
            'success',
            'Data panen berhasil disimpan.'
        );
    }

    // TRANSAKSI
    public function transactions()
    {
        $query = CoffeeTransaction::with('farmer', 'harvest')->latest();

        if (auth()->user()->role === 'petani') {
            $query->where('farmer_id', auth()->user()->farmer_id);
        }

        $transactions = $query->get();

        $harvests = Harvest::with('farmer')
            ->whereDoesntHave('transaction')
            ->get();

        return view('transactions.index',
            compact('transactions', 'harvests'));
    }

    public function transactionStore(Request $request)
    {
        $data = $request->validate([
            'harvest_id' => 'required|exists:harvests,id',
            'transaction_date' => 'required|date',
            'price_per_kg' => 'required|numeric|min:1'
        ]);

        $harvest = Harvest::with('farmer')
            ->findOrFail($data['harvest_id']);

        if ($harvest->transaction()->exists()) {
            return back()->with(
                'error',
                'Data panen ini sudah memiliki transaksi.'
            );
        }

        $batch = 'KN-' . date('Y') . '-' .
            str_pad(
                (CoffeeTransaction::count() + 1),
                3,
                '0',
                STR_PAD_LEFT
            );

        DB::transaction(function () use ($data, $harvest, $batch) {

            $transaction = CoffeeTransaction::create([
                'batch_code' => $batch,
                'harvest_id' => $harvest->id,
                'farmer_id' => $harvest->farmer_id,
                'transaction_date' => $data['transaction_date'],
                'weight_kg' => $harvest->weight_kg,
                'price_per_kg' => $data['price_per_kg'],
                'total_amount' =>
                    $harvest->weight_kg * $data['price_per_kg'],
                'status' => 'Belum Dibayar'
            ]);

            Inventory::create([
                'transaction_id' => $transaction->id,
                'quantity_in_kg' => $transaction->weight_kg,
                'quantity_available_kg' => $transaction->weight_kg
            ]);

        });

        return back()->with(
            'success',
            'Transaksi dan stok kopi berhasil dibuat. Batch: ' . $batch
        );
    }

    // PEMERIKSAAN MUTU
    public function quality()
    {
        $transactions = CoffeeTransaction::with('farmer')->get();

        $checks = QualityCheck::with('transaction.farmer')
            ->latest()->get();

        return view('quality.index', compact('transactions', 'checks'));
    }

    public function qualityStore(Request $request)
    {
        $data = $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'moisture_percent' => 'required|numeric|min:0|max:100',
            'defect_percent' => 'required|numeric|min:0|max:100',
            'grade' => 'required',
            'notes' => 'nullable'
        ]);

        QualityCheck::updateOrCreate(
            ['transaction_id' => $data['transaction_id']],
            $data
        );

        return back()->with('success',
            'Pemeriksaan mutu berhasil disimpan.');
    }

    // PEMBAYARAN
    public function payments()
    {
        $query = CoffeeTransaction::with(['farmer', 'payments'])
            ->latest();

        if (auth()->user()->role === 'petani') {
            $query->where('farmer_id', auth()->user()->farmer_id);
        }

        $transactions = $query->get();

        return view('payments.index', compact('transactions'));
    }

    public function paymentStore(Request $request)
    {
        $data = $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'method' => 'required',
            'notes' => 'nullable'
        ]);

        $transaction = CoffeeTransaction::findOrFail(
            $data['transaction_id']
        );

        $paid = $transaction->payments()->sum('amount');
        $remaining = $transaction->total_amount - $paid;

        if ($data['amount'] > $remaining) {
            return back()->with('error',
                'Pembayaran melebihi sisa tagihan.');
        }

        Payment::create($data);

        $newPaid = $transaction->payments()->sum('amount');

        if ($newPaid >= $transaction->total_amount) {
            $transaction->update(['status' => 'Lunas']);
        }

        return back()->with('success',
            'Pembayaran berhasil dicatat.');
    }

    // KETERTELUSURAN
    public function traceability(Request $request)
    {
        $query = CoffeeTransaction::with([
            'farmer',
            'harvest',
            'qualityCheck'
        ]);

        if ($request->filled('code')) {
            $query->where('batch_code', 'like',
                '%' . $request->code . '%');
        }

        $batches = $query->latest()->get();

        return view('traceability.index', compact('batches'));
    }

    // LAPORAN
    public function reports()
    {
        $totalFarmers = Farmer::count();

        $totalTransactions = CoffeeTransaction::count();

        $totalWeight = CoffeeTransaction::sum('weight_kg');

        $totalValue = CoffeeTransaction::sum('total_amount');

        // Ringkasan transaksi berdasarkan wilayah
        $regions = Farmer::leftJoin(
            'transactions',
            'farmers.id',
            '=',
            'transactions.farmer_id'
        )
        ->select('farmers.region')
        ->selectRaw('COUNT(transactions.id) as total_transactions')
        ->selectRaw('COALESCE(SUM(transactions.weight_kg),0) as total_weight')
        ->selectRaw('COALESCE(SUM(transactions.total_amount),0) as total_value')
        ->groupBy('farmers.region')
        ->orderBy('farmers.region')
        ->get();

        // Grafik transaksi enam bulan terakhir
        $monthlyData = CoffeeTransaction::query()
            ->selectRaw("DATE_FORMAT(transaction_date, '%Y-%m') as period")
            ->selectRaw('SUM(total_amount) as total')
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

            $date = now()->copy()->subMonths($i);

            $period = $date->format('Y-m');

            $monthlyLabels[] = $date->format('M Y');

            $monthlyValues[] = (float) $monthlyData->get($period, 0);
        }

        // Status pembayaran
        $statusData = CoffeeTransaction::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $paidCount = (int) $statusData->get('Lunas', 0);

        $unpaidCount = (int) $statusData->get('Belum Dibayar', 0);

        // Distribusi grade kopi
        $gradeData = QualityCheck::query()
            ->select('grade', DB::raw('COUNT(*) as total'))
            ->groupBy('grade')
            ->pluck('total', 'grade');

        $gradeLabels = $gradeData->keys()->values();

        $gradeValues = $gradeData->values();

        return view('reports.index', compact(
            'totalFarmers',
            'totalTransactions',
            'totalWeight',
            'totalValue',
            'regions',
            'monthlyLabels',
            'monthlyValues',
            'paidCount',
            'unpaidCount',
            'gradeLabels',
            'gradeValues'
        ));
    }

    public function syncOfflineHarvests(Request $request)
    {
        $data = $request->validate([
            'records' => 'required|array|min:1',
            'records.*.client_uuid' => 'required|uuid',
            'records.*.harvest_date' => 'required|date',
            'records.*.estimated_weight_kg' => 'nullable|numeric|min:0',
            'records.*.weight_kg' => 'required|numeric|min:0.1',
            'records.*.coffee_type' => 'required',
            'records.*.notes' => 'nullable'
        ]);

        $synced = [];

        foreach ($data['records'] as $record) {

            if (auth()->user()->role === 'petani') {
                $farmerId = auth()->user()->farmer_id;

                if (!$farmerId) {
                    abort(403, 'Akun belum terhubung dengan petani.');
                }
            } else {
                $farmerId = $record['farmer_id'] ?? null;

                if (!$farmerId ||
                    !\App\Models\Farmer::whereKey($farmerId)->exists()) {
                    throw ValidationException::withMessages([
                        'records' => 'Data petani tidak valid.'
                    ]);
                }
            }

            Harvest::updateOrCreate(
                ['client_uuid' => $record['client_uuid']],
                [
                    'farmer_id' => $farmerId,
                    'harvest_date' => $record['harvest_date'],
                    'estimated_weight_kg' => $record['estimated_weight_kg'] ?? null,
                    'weight_kg' => $record['weight_kg'],
                    'coffee_type' => $record['coffee_type'],
                    'notes' => $record['notes'] ?? null
                ]
            );

            $synced[] = $record['client_uuid'];
        }

        return response()->json([
            'success' => true,
            'message' => 'Data offline berhasil disinkronkan.',
            'synced' => $synced
        ]);
    }

    public function inventory()
    {
        $inventories = Inventory::with([
            'transaction.farmer',
            'transaction.qualityCheck',
            'distributions'
        ])->latest()->get();

        return view('inventory.index', compact('inventories'));
    }

    public function distributionStore(Request $request)
    {
        $data = $request->validate([
            'inventory_id' => 'required|exists:inventories,id',
            'destination' => 'required|string|max:150',
            'recipient' => 'required|string|max:150',
            'dispatch_date' => 'required|date',
            'quantity_kg' => 'required|numeric|min:0.1',
            'notes' => 'nullable'
        ]);

        DB::transaction(function () use ($data) {

            $inventory = Inventory::whereKey($data['inventory_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($data['quantity_kg'] > $inventory->quantity_available_kg) {
                throw ValidationException::withMessages([
                    'quantity_kg' => 'Jumlah pengiriman melebihi stok tersedia.'
                ]);
            }

            Distribution::create([
                'inventory_id' => $inventory->id,
                'destination' => $data['destination'],
                'recipient' => $data['recipient'],
                'dispatch_date' => $data['dispatch_date'],
                'quantity_kg' => $data['quantity_kg'],
                'status' => 'Dikirim',
                'notes' => $data['notes'] ?? null
            ]);

            $inventory->decrement(
                'quantity_available_kg',
                $data['quantity_kg']
            );
        });

        return back()->with(
            'success',
            'Distribusi berhasil dicatat dan stok telah diperbarui.'
        );
    }

    public function publicTraceability($batch_code)
    {
        $batch = CoffeeTransaction::with([
            'farmer',
            'harvest',
            'qualityCheck',
            'inventory.distributions'
        ])
        ->where('batch_code', $batch_code)
        ->firstOrFail();

        return view('traceability.public', compact('batch'));
    }

    public function mov()
    {
        $indicators = MovIndicator::orderBy('id')->get();

        return view('mov.index', compact('indicators'));
    }

    public function movUpdate(Request $request, MovIndicator $indicator)
    {
        $data = $request->validate([
            'actual_value' => 'required|numeric'
        ]);

        $indicator->update([
            'actual_value' => $data['actual_value']
        ]);

        return back()->with(
            'success',
            'Realisasi MOV berhasil diperbarui.'
        );
    }

}
