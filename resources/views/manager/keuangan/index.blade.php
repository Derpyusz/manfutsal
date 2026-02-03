@extends('layouts.app')

@section('title', 'Keuangan')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="fas fa-money-bill-wave me-2"></i>Laporan Keuangan</h5>
                <div>
                    <button class="btn btn-success" onclick="exportReport()">
                        <i class="fas fa-download me-2"></i>Export
                    </button>
                    <button class="btn btn-primary" onclick="refreshData()">
                        <i class="fas fa-sync me-2"></i>Refresh
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Date Range Filter -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <label for="start-date" class="form-label">Dari Tanggal</label>
                        <input type="date" class="form-control" id="start-date" value="{{ now()->startOfMonth()->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="end-date" class="form-label">Sampai Tanggal</label>
                        <input type="date" class="form-control" id="end-date" value="{{ now()->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="filter-lapangan" class="form-label">Filter Lapangan</label>
                        <select class="form-select" id="filter-lapangan">
                            <option value="">Semua Lapangan</option>
                            <option value="1">Lapangan Futsal ABC</option>
                            <option value="2">Sport Center XYZ</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label><br>
                        <button class="btn btn-primary" onclick="applyFilter()">
                            <i class="fas fa-filter me-2"></i>Filter
                        </button>
                        <button class="btn btn-secondary" onclick="resetFilter()">
                            <i class="fas fa-redo me-2"></i>Reset
                        </button>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5><i class="fas fa-arrow-up me-2"></i>Total Pendapatan</h5>
                                <h3 id="total-revenue">{{ formatRupiah(15000000) }}</h3>
                                <small class="d-block mt-2">
                                    <i class="fas fa-arrow-up"></i> +12% dari bulan lalu
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h5><i class="fas fa-calendar-check me-2"></i>Booking Selesai</h5>
                                <h3 id="completed-bookings">45</h3>
                                <small class="d-block mt-2">
                                    <i class="fas fa-arrow-up"></i> +8 dari bulan lalu
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h5><i class="fas fa-clock me-2"></i>Booking Pending</h5>
                                <h3 id="pending-bookings">8</h3>
                                <small class="d-block mt-2">
                                    <i class="fas fa-arrow-down"></i> -3 dari kemarin
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5><i class="fas fa-money-check-alt me-2"></i>Rata-rata Transaksi</h5>
                                <h3 id="avg-transaction">{{ formatRupiah(333333) }}</h3>
                                <small class="d-block mt-2">
                                    <i class="fas fa-arrow-up"></i> +5% dari bulan lalu
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts -->
                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h6>Grafik Pendapatan</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="revenueChart" height="300"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h6>Pendapatan per Lapangan</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="lapanganChart" height="300"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Transaction Table -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6>Detail Transaksi</h6>
                        <div class="d-flex gap-2">
                            <select class="form-select form-select-sm" id="transaction-filter" style="width: auto;">
                                <option value="">Semua Status</option>
                                <option value="completed">Selesai</option>
                                <option value="confirmed">Dikonfirmasi</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Kode</th>
                                        <th>Customer</th>
                                        <th>Lapangan</th>
                                        <th>Jam</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Payment</th>
                                    </tr>
                                </thead>
                                <tbody id="transaction-tbody">
                                    <!-- Sample data -->
                                    <tr>
                                        <td>2024-01-15</td>
                                        <td><span class="badge bg-primary">BK001</span></td>
                                        <td>John Doe</td>
                                        <td>Lapangan Futsal ABC</td>
                                        <td>19:00-21:00</td>
                                        <td>{{ formatRupiah(200000) }}</td>
                                        <td>{!! getStatusBadge('completed') !!}</td>
                                        <td><span class="badge bg-success">Verified</span></td>
                                    </tr>
                                    <tr>
                                        <td>2024-01-14</td>
                                        <td><span class="badge bg-primary">BK002</span></td>
                                        <td>Jane Smith</td>
                                        <td>Sport Center XYZ</td>
                                        <td>18:00-20:00</td>
                                        <td>{{ formatRupiah(160000) }}</td>
                                        <td>{!! getStatusBadge('completed') !!}</td>
                                        <td><span class="badge bg-success">Verified</span></td>
                                    </tr>
                                    <tr>
                                        <td>2024-01-13</td>
                                        <td><span class="badge bg-primary">BK003</span></td>
                                        <td>Bob Johnson</td>
                                        <td>Lapangan Futsal ABC</td>
                                        <td>20:00-22:00</td>
                                        <td>{{ formatRupiah(200000) }}</td>
                                        <td>{!! getStatusBadge('confirmed') !!}</td>
                                        <td><span class="badge bg-success">Verified</span></td>
                                    </tr>
                                    <tr>
                                        <td>2024-01-12</td>
                                        <td><span class="badge bg-primary">BK004</span></td>
                                        <td>Alice Brown</td>
                                        <td>Sport Center XYZ</td>
                                        <td>16:00-18:00</td>
                                        <td>{{ formatRupiah(160000) }}</td>
                                        <td>{!! getStatusBadge('pending') !!}</td>
                                        <td><span class="badge bg-warning">Pending</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <nav aria-label="Page navigation" class="mt-3">
                            <ul class="pagination pagination-sm justify-content-center">
                                <li class="page-item disabled">
                                    <a class="page-link" href="#" tabindex="-1">Previous</a>
                                </li>
                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                <li class="page-item">
                                    <a class="page-link" href="#">Next</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Initialize Charts
document.addEventListener('DOMContentLoaded', function() {
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Pendapatan',
                data: [12000000, 15000000, 13500000, 18000000, 16000000, 19000000, 21000000, 20000000, 22000000, 24000000, 23000000, 25000000],
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return formatRupiah(value);
                        }
                    }
                }
            }
        }
    });

    // Lapangan Chart
    const lapanganCtx = document.getElementById('lapanganChart').getContext('2d');
    new Chart(lapanganCtx, {
        type: 'doughnut',
        data: {
            labels: ['Lapangan ABC', 'Sport Center XYZ', 'Futsal Arena', 'Indoor Sport'],
            datasets: [{
                data: [8000000, 6000000, 4000000, 2000000],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.8)',
                    'rgba(54, 162, 235, 0.8)',
                    'rgba(255, 206, 86, 0.8)',
                    'rgba(75, 192, 192, 0.8)'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});

function applyFilter() {
    const startDate = document.getElementById('start-date').value;
    const endDate = document.getElementById('end-date').value;
    const lapangan = document.getElementById('filter-lapangan').value;
    
    Swal.fire({
        title: 'Applying Filter...',
        text: 'Sedang menerapkan filter',
        timer: 1000,
        timerProgressBar: true,
        didOpen: () => {
            Swal.showLoading();
        }
    }).then(() => {
        console.log('Filter applied:', { startDate, endDate, lapangan });
        // Apply filter logic here
        updateSummaryCards();
    });
}

function resetFilter() {
    document.getElementById('start-date').value = '{{ now()->startOfMonth()->format("Y-m-d") }}';
    document.getElementById('end-date').value = '{{ now()->format("Y-m-d") }}';
    document.getElementById('filter-lapangan').value = '';
    
    Swal.fire({
        title: 'Reset Filter...',
        text: 'Mengatur ulang filter',
        timer: 1000,
        timerProgressBar: true,
        didOpen: () => {
            Swal.showLoading();
        }
    }).then(() => {
        location.reload();
    });
}

function updateSummaryCards() {
    // Simulate updating summary cards with new data
    document.getElementById('total-revenue').textContent = formatRupiah(18000000);
    document.getElementById('completed-bookings').textContent = '52';
    document.getElementById('pending-bookings').textContent = '6';
    document.getElementById('avg-transaction').textContent = formatRupiah(346154);
}

function exportReport() {
    Swal.fire({
        title: 'Export Report',
        html: `
            <div class="mb-3">
                <label class="form-label">Format Export</label>
                <select class="form-select" id="export-format">
                    <option value="excel">Excel</option>
                    <option value="pdf">PDF</option>
                    <option value="csv">CSV</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Include Details</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="include-summary" checked>
                    <label class="form-check-label" for="include-summary">
                        Summary Report
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="include-transactions" checked>
                    <label class="form-check-label" for="include-transactions">
                        Transaction Details
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="include-charts">
                    <label class="form-check-label" for="include-charts">
                        Charts
                    </label>
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Export',
        cancelButtonText: 'Batal',
        preConfirm: () => {
            const format = document.getElementById('export-format').value;
            const includeSummary = document.getElementById('include-summary').checked;
            const includeTransactions = document.getElementById('include-transactions').checked;
            const includeCharts = document.getElementById('include-charts').checked;
            
            return { format, includeSummary, includeTransactions, includeCharts };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const { format, includeSummary, includeTransactions, includeCharts } = result.value;
            
            Swal.fire({
                title: 'Exporting...',
                text: `Sedang mengekspor report ke format ${format.toUpperCase()}`,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            setTimeout(() => {
                Swal.fire('Success!', `Report berhasil diekspor ke format ${format.toUpperCase()}`, 'success');
            }, 2000);
        }
    });
}

function refreshData() {
    Swal.fire({
        title: 'Refreshing...',
        text: 'Memperbarui data keuangan',
        timer: 1000,
        timerProgressBar: true,
        didOpen: () => {
            Swal.showLoading();
        }
    }).then(() => {
        location.reload();
    });
}

// Auto-refresh every 5 minutes
setInterval(refreshData, 300000);

// Transaction filter
document.getElementById('transaction-filter').addEventListener('change', function() {
    const filter = this.value;
    console.log('Filtering transactions by status:', filter);
    // Implement filter logic here
});
</script>
@endsection
