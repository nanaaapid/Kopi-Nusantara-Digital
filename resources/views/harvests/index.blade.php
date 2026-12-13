@extends('layouts.app')
@section('title', 'Manajemen Panen')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

    <div>
        <h2 class="page-title">Manajemen Panen</h2>
        <p class="page-subtitle">
            Pencatatan estimasi dan realisasi hasil panen petani.
        </p>
    </div>

    <div>
        <span id="connectionStatus" class="badge bg-success">
            Online
        </span>

        <span class="badge bg-warning text-dark">
            Menunggu: <span id="pendingCount">0</span>
        </span>
    </div>

</div>

<div class="card mb-4">

    <div class="card-header">
        <div class="section-heading">Pencatatan Hasil Panen</div>
        <div class="section-description">
            Data dapat disimpan sementara ketika koneksi internet terputus.
        </div>
    </div>

    <div class="card-body">

        <form id="harvestForm"
              action="{{ route('harvests.store') }}"
              method="POST">

            @csrf

            <div class="row g-3">

                @if(auth()->user()->role !== 'petani')

                <div class="col-md-4">
                    <label class="form-label">Petani</label>

                    <select name="farmer_id" class="form-select" required>
                        @foreach($farmers as $farmer)
                            <option value="{{ $farmer->id }}">
                                {{ $farmer->farmer_code }} - {{ $farmer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @else

                <input type="hidden" name="farmer_id"
                       value="{{ auth()->user()->farmer_id }}">

                <div class="col-md-4">
                    <label class="form-label">Petani</label>
                    <input class="form-control"
                           value="{{ auth()->user()->name }}" disabled>
                </div>

                @endif

                <div class="col-md-4">
                    <label class="form-label">Tanggal Panen</label>
                    <input type="date" name="harvest_date"
                           class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Jenis Kopi</label>
                    <select name="coffee_type" class="form-select" required>
                        <option value="Arabika">Arabika</option>
                        <option value="Robusta">Robusta</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Estimasi Hasil (kg)</label>
                    <input type="number" step="0.01"
                           min="0"
                           name="estimated_weight_kg"
                           class="form-control"
                           placeholder="Contoh: 150">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Realisasi Hasil (kg)</label>
                    <input type="number" step="0.01"
                           min="0.1"
                           name="weight_kg"
                           class="form-control"
                           placeholder="Contoh: 140"
                           required>
                </div>

                <div class="col-12">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="form-control"
                              rows="2"></textarea>
                </div>

            </div>

            <div class="d-flex gap-2 mt-4 flex-wrap">

                <button type="submit" class="btn btn-coffee">
                    <i class="bi bi-save me-1"></i>
                    Simpan Panen
                </button>

                <button type="button" id="syncButton"
                        class="btn btn-soft">
                    <i class="bi bi-arrow-repeat me-1"></i>
                    Sinkronkan Data
                </button>

            </div>

        </form>

        <div id="syncMessage" class="small mt-3 text-muted"></div>

    </div>

</div>


<div class="card">

    <div class="card-header">
        <div class="section-heading">Riwayat Panen</div>
    </div>

    <div class="table-responsive">

        <table class="table table-hover">

            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Petani</th>
                    <th>Jenis Kopi</th>
                    <th>Estimasi</th>
                    <th>Realisasi</th>
                    <th>Selisih</th>
                </tr>
            </thead>

            <tbody>

                @forelse($harvests as $item)

                <tr>

                    <td>{{ $item->harvest_date }}</td>

                    <td>{{ $item->farmer->name }}</td>

                    <td>{{ $item->coffee_type }}</td>

                    <td>
                        {{ $item->estimated_weight_kg !== null
                            ? number_format($item->estimated_weight_kg,1).' kg'
                            : '-' }}
                    </td>

                    <td>
                        {{ number_format($item->weight_kg,1) }} kg
                    </td>

                    <td>
                        @if($item->estimated_weight_kg !== null)
                            {{ number_format(
                                $item->weight_kg - $item->estimated_weight_kg,
                                1
                            ) }} kg
                        @else
                            -
                        @endif
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        Belum ada data panen.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection


@push('scripts')

<script>

const DB_NAME = 'KopiNusantaraOffline';
const STORE_NAME = 'harvests';

let offlineDB;

function openOfflineDB() {

    return new Promise((resolve, reject) => {

        const request = indexedDB.open(DB_NAME, 1);

        request.onupgradeneeded = function(event) {

            const db = event.target.result;

            if (!db.objectStoreNames.contains(STORE_NAME)) {
                db.createObjectStore(STORE_NAME, {
                    keyPath: 'client_uuid'
                });
            }

        };

        request.onsuccess = function(event) {
            offlineDB = event.target.result;
            resolve(offlineDB);
        };

        request.onerror = function() {
            reject(request.error);
        };

    });

}


function saveOffline(record) {

    return new Promise((resolve, reject) => {

        const transaction = offlineDB.transaction(
            STORE_NAME, 'readwrite'
        );

        transaction.objectStore(STORE_NAME).put(record);

        transaction.oncomplete = resolve;
        transaction.onerror = () => reject(transaction.error);

    });

}


function getPending() {

    return new Promise((resolve, reject) => {

        const transaction = offlineDB.transaction(
            STORE_NAME, 'readonly'
        );

        const request = transaction.objectStore(STORE_NAME).getAll();

        request.onsuccess = () => resolve(request.result);
        request.onerror = () => reject(request.error);

    });

}


function removePending(uuid) {

    return new Promise((resolve, reject) => {

        const transaction = offlineDB.transaction(
            STORE_NAME, 'readwrite'
        );

        transaction.objectStore(STORE_NAME).delete(uuid);

        transaction.oncomplete = resolve;
        transaction.onerror = () => reject(transaction.error);

    });

}


async function updatePendingCount() {

    const records = await getPending();

    document.getElementById('pendingCount').textContent =
        records.length;

}


function updateConnectionStatus() {

    const status = document.getElementById('connectionStatus');

    if (navigator.onLine) {

        status.textContent = 'Online';
        status.className = 'badge bg-success';

    } else {

        status.textContent = 'Offline';
        status.className = 'badge bg-danger';

    }

}


async function syncOfflineData() {

    if (!navigator.onLine) {

        document.getElementById('syncMessage').textContent =
            'Tidak ada koneksi. Data tetap tersimpan di perangkat.';

        return;

    }

    const records = await getPending();

    if (records.length === 0) {

        document.getElementById('syncMessage').textContent =
            'Tidak ada data yang perlu disinkronkan.';

        return;

    }

    const button = document.getElementById('syncButton');

    button.disabled = true;

    document.getElementById('syncMessage').textContent =
        'Sedang menyinkronkan data...';

    try {

        const response = await fetch(
            '{{ route("harvests.offline-sync") }}',
            {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN':
                        document.querySelector('meta[name="csrf-token"]').content
                },

                body: JSON.stringify({
                    records: records
                })
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Sinkronisasi gagal.');
        }

        for (const uuid of result.synced) {
            await removePending(uuid);
        }

        document.getElementById('syncMessage').textContent =
            result.synced.length + ' data berhasil disinkronkan.';

        await updatePendingCount();

        window.location.reload();

    } catch (error) {

        document.getElementById('syncMessage').textContent =
            'Gagal sinkronisasi: ' + error.message;

    } finally {

        button.disabled = false;

    }

}


document.getElementById('harvestForm')
    .addEventListener('submit', async function(event) {

        if (navigator.onLine) {
            return;
        }

        event.preventDefault();

        const form = event.target;

        const data = new FormData(form);

        const record = {

            client_uuid: crypto.randomUUID(),

            farmer_id: data.get('farmer_id'),

            harvest_date: data.get('harvest_date'),

            estimated_weight_kg:
                data.get('estimated_weight_kg') || null,

            weight_kg: data.get('weight_kg'),

            coffee_type: data.get('coffee_type'),

            notes: data.get('notes') || null

        };

        try {

            await saveOffline(record);

            form.reset();

            document.getElementById('syncMessage').textContent =
                'Panen tersimpan di perangkat dan menunggu sinkronisasi.';

            await updatePendingCount();

        } catch (error) {

            document.getElementById('syncMessage').textContent =
                'Gagal menyimpan data offline.';

        }

    });


document.getElementById('syncButton')
    .addEventListener('click', syncOfflineData);


window.addEventListener('online', function() {
    updateConnectionStatus();
    syncOfflineData();
});


window.addEventListener('offline', updateConnectionStatus);


(async function() {

    await openOfflineDB();

    updateConnectionStatus();

    await updatePendingCount();

    if (navigator.onLine) {
        syncOfflineData();
    }

})();

</script>

@endpush
