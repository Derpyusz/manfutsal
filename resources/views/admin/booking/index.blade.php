@extends('layouts.app')

@section('title', 'Semua Booking')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="fas fa-calendar me-2"></i>Semua Booking</h5>
                <div>
                    <button class="btn btn-success" onclick="exportBookings()">
                        <i class="fas fa-download me-2"></i>Export
                    </button>
                    <button class="btn btn-primary" onclick="refreshData()">
                        <i class="fas fa-sync me-2"></i>Refresh
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter -->
                <div class="row mb-3">
                    <div class="col-md-2">
                        <select class="form-select" id="filter-status">
                            <option value="">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="rejected">Rejected</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" id="filter-payment">
                            <option value="">Semua Payment</option>
                            <option value="pending">Pending</option>
                            <option value="verified">Verified</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" class="form-control" id="filter-tanggal" placeholder="Tanggal">
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" id="filter-lapangan">
                            <option value="">Semua Lapangan</option>
                            <option value="1">Lapangan Futsal ABC</option>
                            <option value="2">Sport Center XYZ</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" id="filter-customer">
                            <option value="">Semua Customer</option>
                            <option value="1">John Doe</option>
                            <option value="2">Jane Smith</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary btn-sm" onclick="applyFilter()">
                            <i class="fas fa-filter me-2"></i>Filter
                        </button>
                        <button class="btn btn-secondary btn-sm" onclick="resetFilter()">
                            <i class="fas fa-redo me-2"></i>Reset
                        </button>
                    </div>
                </div>

                <!-- Booking Stats -->
                <div class="row mb-4">
                    <div class="col-md-2">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <h5 class="mb-1">Total</h5>
                                <h3 id="total-bookings">156</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <h5 class="mb-1">Pending</h5>
                                <h3 id="pending-bookings">24</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <h5 class="mb-1">Confirmed</h5>
                                <h3 id="confirmed-bookings">68</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <h5 class="mb-1">Completed</h5>
                                <h3 id="completed-bookings">52</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-danger text-white">
                            <div class="card-body text-center">
                                <h5 class="mb-1">Rejected</h5>
                                <h3 id="rejected-bookings">8</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-secondary text-white">
                            <div class="card-body text-center">
                                <h5 class="mb-1">Cancelled</h5>
                                <h3 id="cancelled-bookings">4</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Booking Table -->
                <div class="table-responsive">
                    <table class="table table-striped table-sm" id="booking-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Customer</th>
                                <th>Lapangan</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="booking-tbody">
                            <!-- Sample data -->
                            <tr>
                                <td><span class="badge bg-primary">BK001</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                            JD
                                        </div>
                                        <div>
                                            <div>John Doe</div>
                                            <small class="text-muted">john@example.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Lapangan Futsal ABC</td>
                                <td>2024-01-15</td>
                                <td>19:00-21:00</td>
                                <td>{{ formatRupiah(200000) }}</td>
                                <td>{!! getStatusBadge('completed') !!}</td>
                                <td>
                                    <span class="badge bg-success">Verified</span><br>
                                    <small class="text-muted">Transfer Bank</small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-info" onclick="showDetail(1)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-warning" onclick="editBooking(1)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-primary">BK002</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                            JS
                                        </div>
                                        <div>
                                            <div>Jane Smith</div>
                                            <small class="text-muted">jane@example.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Sport Center XYZ</td>
                                <td>2024-01-16</td>
                                <td>18:00-20:00</td>
                                <td>{{ formatRupiah(160000) }}</td>
                                <td>{!! getStatusBadge('confirmed') !!}</td>
                                <td>
                                    <span class="badge bg-success">Verified</span><br>
                                    <small class="text-muted">E-Wallet</small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-info" onclick="showDetail(2)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-warning" onclick="editBooking(2)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-danger" onclick="cancelBooking(2)">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="table-warning">
                                <td><span class="badge bg-primary">BK003</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                            BJ
                                        </div>
                                        <div>
                                            <div>Bob Johnson</div>
                                            <small class="text-muted">bob@example.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Lapangan Futsal ABC</td>
                                <td>2024-01-17</td>
                                <td>20:00-22:00</td>
                                <td>{{ formatRupiah(200000) }}</td>
                                <td>{!! getStatusBadge('pending') !!}</td>
                                <td>
                                    <span class="badge bg-warning">Pending</span><br>
                                    <small class="text-muted">Belum upload</small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-info" onclick="showDetail(3)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-success" onclick="confirmBooking(3)">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn btn-danger" onclick="rejectBooking(3)">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="table-danger">
                                <td><span class="badge bg-primary">BK004</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                            CW
                                        </div>
                                        <div>
                                            <div>Charlie Wilson</div>
                                            <small class="text-muted">charlie@example.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Sport Center XYZ</td>
                                <td>2024-01-14</td>
                                <td>16:00-18:00</td>
                                <td>{{ formatRupiah(160000) }}</td>
                                <td>{!! getStatusBadge('rejected') !!}</td>
                                <td>
                                    <span class="badge bg-danger">Rejected</span><br>
                                    <small class="text-muted">Bukti tidak valid</small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-info" onclick="showDetail(4)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-secondary" onclick="viewNotes(4)">
                                            <i class="fas fa-sticky-note"></i>
                                        </button>
                                    </div>
                                </td>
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

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detail-content">
                <!-- Content will be loaded dynamically -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editForm">
                    @csrf
                    <input type="hidden" id="edit_booking_id" name="booking_id">
                    
                    <div class="mb-3">
                        <label for="edit_tanggal" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="edit_tanggal" name="tanggal" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_jam_mulai" class="form-label">Jam Mulai</label>
                            <select class="form-select" id="edit_jam_mulai" name="jam_mulai" required>
                                <option value="">Pilih Jam</option>
                                @for($hour = 6; $hour <= 22; $hour++)
                                    <option value="{{ sprintf('%02d:00', $hour) }}">{{ sprintf('%02d:00', $hour) }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_jam_selesai" class="form-label">Jam Selesai</label>
                            <select class="form-select" id="edit_jam_selesai" name="jam_selesai" required>
                                <option value="">Pilih Jam</option>
                                @for($hour = 7; $hour <= 23; $hour++)
                                    <option value="{{ sprintf('%02d:00', $hour) }}">{{ sprintf('%02d:00', $hour) }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_status" class="form-label">Status</label>
                        <select class="form-select" id="edit_status" name="status" required>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="rejected">Rejected</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_catatan" class="form-label">Catatan</label>
                        <textarea class="form-control" id="edit_catatan" name="catatan" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="saveBooking()">
                    <i class="fas fa-save me-2"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-sm {
    width: 32px;
    height: 32px;
    font-size: 12px;
}
</style>

@section('scripts')
<script>
// Sample booking data
const bookingData = [
    {
        id: 1,
        kode: 'BK001',
        customer: { name: 'John Doe', email: 'john@example.com', initials: 'JD' },
        lapangan: 'Lapangan Futsal ABC',
        tanggal: '2024-01-15',
        jam_mulai: '19:00',
        jam_selesai: '21:00',
        harga: 200000,
        status: 'completed',
        payment: { status: 'verified', method: 'transfer_bank' },
        catatan: 'Booking untuk pertandingan persahabatan'
    },
    {
        id: 2,
        kode: 'BK002',
        customer: { name: 'Jane Smith', email: 'jane@example.com', initials: 'JS' },
        lapangan: 'Sport Center XYZ',
        tanggal: '2024-01-16',
        jam_mulai: '18:00',
        jam_selesai: '20:00',
        harga: 160000,
        status: 'confirmed',
        payment: { status: 'verified', method: 'ewallet' },
        catatan: null
    },
    {
        id: 3,
        kode: 'BK003',
        customer: { name: 'Bob Johnson', email: 'bob@example.com', initials: 'BJ' },
        lapangan: 'Lapangan Futsal ABC',
        tanggal: '2024-01-17',
        jam_mulai: '20:00',
        jam_selesai: '22:00',
        harga: 200000,
        status: 'pending',
        payment: { status: 'pending', method: null },
        catatan: null
    },
    {
        id: 4,
        kode: 'BK004',
        customer: { name: 'Charlie Wilson', email: 'charlie@example.com', initials: 'CW' },
        lapangan: 'Sport Center XYZ',
        tanggal: '2024-01-14',
        jam_mulai: '16:00',
        jam_selesai: '18:00',
        harga: 160000,
        status: 'rejected',
        payment: { status: 'rejected', method: 'transfer_bank' },
        catatan: 'Bukti pembayaran tidak valid'
    }
];

function showDetail(id) {
    const booking = bookingData.find(b => b.id === id);
    if (!booking) return;
    
    const content = `
        <div class="row">
            <div class="col-md-6">
                <h6>Informasi Booking</h6>
                <table class="table table-sm">
                    <tr><td>Kode Booking</td><td><span class="badge bg-primary">${booking.kode}</span></td></tr>
                    <tr><td>Customer</td><td>${booking.customer.name} (${booking.customer.email})</td></tr>
                    <tr><td>Lapangan</td><td>${booking.lapangan}</td></tr>
                    <tr><td>Tanggal</td><td>${booking.tanggal}</td></tr>
                    <tr><td>Jam</td><td>${booking.jam_mulai} - ${booking.jam_selesai}</td></tr>
                    <tr><td>Total Harga</td><td>${formatRupiah(booking.harga)}</td></tr>
                    <tr><td>Status</td><td>${getStatusBadgeHtml(booking.status)}</td></tr>
                    <tr><td>Catatan</td><td>${booking.catatan || '-'}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6>Informasi Pembayaran</h6>
                <table class="table table-sm">
                    <tr><td>Status Payment</td><td>${getPaymentBadgeHtml(booking.payment.status)}</td></tr>
                    <tr><td>Metode</td><td>${booking.payment.method || '-'}</td></tr>
                    <tr><td>Waktu Booking</td><td>${booking.tanggal} ${booking.jam_mulai}</td></tr>
                    <tr><td>Durasi</td><td>${calculateDuration(booking.jam_mulai, booking.jam_selesai)} jam</td></tr>
                    <tr><td>Harga per Jam</td><td>${formatRupiah(booking.harga / calculateDuration(booking.jam_mulai, booking.jam_selesai))}</td></tr>
                </table>
            </div>
        </div>
    `;
    
    document.getElementById('detail-content').innerHTML = content;
    new bootstrap.Modal(document.getElementById('detailModal')).show();
}

function editBooking(id) {
    const booking = bookingData.find(b => b.id === id);
    if (!booking) return;
    
    document.getElementById('edit_booking_id').value = booking.id;
    document.getElementById('edit_tanggal').value = booking.tanggal;
    document.getElementById('edit_jam_mulai').value = booking.jam_mulai;
    document.getElementById('edit_jam_selesai').value = booking.jam_selesai;
    document.getElementById('edit_status').value = booking.status;
    document.getElementById('edit_catatan').value = booking.catatan || '';
    
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

function saveBooking() {
    const form = document.getElementById('editForm');
    const formData = new FormData(form);
    
    if (!formData.get('tanggal') || !formData.get('jam_mulai') || !formData.get('jam_selesai')) {
        Swal.fire('Error', 'Tanggal dan jam harus diisi', 'error');
        return;
    }
    
    Swal.fire({
        title: 'Saving...',
        text: 'Sedang menyimpan data booking',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    setTimeout(() => {
        Swal.fire('Success!', 'Data booking berhasil disimpan', 'success').then(() => {
            bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
            location.reload();
        });
    }, 1500);
}

function confirmBooking(id) {
    Swal.fire({
        title: 'Konfirmasi Booking?',
        text: 'Apakah Anda yakin ingin mengkonfirmasi booking ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Konfirmasi',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            processBookingAction(id, 'confirm');
        }
    });
}

function rejectBooking(id) {
    Swal.fire({
        title: 'Tolak Booking?',
        text: 'Apakah Anda yakin ingin menolak booking ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Tolak',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Alasan Penolakan',
                input: 'textarea',
                inputLabel: 'Masukkan alasan penolakan',
                inputPlaceholder: 'Contoh: Jadwal sudah terisi...',
                showCancelButton: true,
                confirmButtonText: 'Tolak Booking',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    processBookingAction(id, 'reject', result.value);
                }
            });
        }
    });
}

function cancelBooking(id) {
    Swal.fire({
        title: 'Batalkan Booking?',
        text: 'Apakah Anda yakin ingin membatalkan booking ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ffc107',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Batalkan',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            processBookingAction(id, 'cancel');
        }
    });
}

function viewNotes(id) {
    const booking = bookingData.find(b => b.id === id);
    if (!booking) return;
    
    Swal.fire({
        title: 'Catatan Booking',
        html: `
            <div class="text-start">
                <p><strong>Kode:</strong> ${booking.kode}</p>
                <p><strong>Customer:</strong> ${booking.customer.name}</p>
                <p><strong>Catatan:</strong></p>
                <div class="alert alert-info">
                    ${booking.catatan || 'Tidak ada catatan'}
                </div>
            </div>
        `,
        confirmButtonText: 'Tutup'
    });
}

function processBookingAction(id, action, reason = '') {
    const actionText = {
        'confirm': 'diklonfirmasi',
        'reject': 'ditolak',
        'cancel': 'dibatalkan'
    };
    
    Swal.fire({
        title: 'Processing...',
        text: `Sedang ${action} booking`,
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    setTimeout(() => {
        Swal.fire('Success!', `Booking berhasil ${actionText[action]}`, 'success').then(() => {
            location.reload();
        });
    }, 1500);
}

function applyFilter() {
    const status = document.getElementById('filter-status').value;
    const payment = document.getElementById('filter-payment').value;
    const tanggal = document.getElementById('filter-tanggal').value;
    const lapangan = document.getElementById('filter-lapangan').value;
    const customer = document.getElementById('filter-customer').value;
    
    console.log('Filter applied:', { status, payment, tanggal, lapangan, customer });
    
    Swal.fire({
        title: 'Filtering...',
        text: 'Sedang menerapkan filter',
        timer: 1000,
        timerProgressBar: true,
        didOpen: () => {
            Swal.showLoading();
        }
    }).then(() => {
        updateBookingStats();
    });
}

function resetFilter() {
    document.getElementById('filter-status').value = '';
    document.getElementById('filter-payment').value = '';
    document.getElementById('filter-tanggal').value = '';
    document.getElementById('filter-lapangan').value = '';
    document.getElementById('filter-customer').value = '';
    
    location.reload();
}

function updateBookingStats() {
    // Simulate updating stats based on filter
    document.getElementById('total-bookings').textContent = '142';
    document.getElementById('pending-bookings').textContent = '18';
    document.getElementById('confirmed-bookings').textContent = '62';
    document.getElementById('completed-bookings').textContent = '48';
    document.getElementById('rejected-bookings').textContent = '10';
    document.getElementById('cancelled-bookings').textContent = '4';
}

function exportBookings() {
    Swal.fire({
        title: 'Export Bookings',
        html: `
            <div class="mb-3">
                <label class="form-label">Format Export</label>
                <select class="form-select" id="export-format">
                    <option value="excel">Excel</option>
                    <option value="csv">CSV</option>
                    <option value="pdf">PDF</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Date Range</label>
                <div class="row">
                    <div class="col">
                        <input type="date" class="form-control" id="export-start" value="{{ now()->subDays(30)->format('Y-m-d') }}">
                    </div>
                    <div class="col">
                        <input type="date" class="form-control" id="export-end" value="{{ now()->format('Y-m-d') }}">
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Include Fields</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="include-customer" checked>
                    <label class="form-check-label" for="include-customer">
                        Customer Information
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="include-payment" checked>
                    <label class="form-check-label" for="include-payment">
                        Payment Information
                    </label>
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Export',
        cancelButtonText: 'Batal',
        preConfirm: () => {
            const format = document.getElementById('export-format').value;
            const startDate = document.getElementById('export-start').value;
            const endDate = document.getElementById('export-end').value;
            const includeCustomer = document.getElementById('include-customer').checked;
            const includePayment = document.getElementById('include-payment').checked;
            
            return { format, startDate, endDate, includeCustomer, includePayment };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const { format, startDate, endDate, includeCustomer, includePayment } = result.value;
            
            Swal.fire({
                title: 'Exporting...',
                text: `Sedang mengekspor booking ke format ${format.toUpperCase()}`,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            setTimeout(() => {
                Swal.fire('Success!', `Booking berhasil diekspor ke format ${format.toUpperCase()}`, 'success');
            }, 2000);
        }
    });
}

function refreshData() {
    Swal.fire({
        title: 'Refreshing...',
        text: 'Memperbarui data booking',
        timer: 1000,
        timerProgressBar: true,
        didOpen: () => {
            Swal.showLoading();
        }
    }).then(() => {
        location.reload();
    });
}

// Helper functions
function calculateDuration(startTime, endTime) {
    const start = new Date(`2000-01-01 ${startTime}`);
    const end = new Date(`2000-01-01 ${endTime}`);
    return (end - start) / (1000 * 60 * 60);
}

function getStatusBadgeHtml(status) {
    const badges = {
        'pending': '<span class="badge bg-warning">Pending</span>',
        'confirmed': '<span class="badge bg-success">Confirmed</span>',
        'rejected': '<span class="badge bg-danger">Rejected</span>',
        'completed': '<span class="badge bg-info">Completed</span>',
        'cancelled': '<span class="badge bg-secondary">Cancelled</span>'
    };
    return badges[status] || '<span class="badge bg-secondary">' + status + '</span>';
}

function getPaymentBadgeHtml(status) {
    const badges = {
        'pending': '<span class="badge bg-warning">Pending</span>',
        'verified': '<span class="badge bg-success">Verified</span>',
        'rejected': '<span class="badge bg-danger">Rejected</span>'
    };
    return badges[status] || '<span class="badge bg-secondary">' + status + '</span>';
}

// Auto-refresh every 2 minutes
setInterval(refreshData, 120000);

// Event listeners
document.getElementById('filter-status').addEventListener('change', applyFilter);
document.getElementById('filter-payment').addEventListener('change', applyFilter);
document.getElementById('filter-tanggal').addEventListener('change', applyFilter);
document.getElementById('filter-lapangan').addEventListener('change', applyFilter);
document.getElementById('filter-customer').addEventListener('change', applyFilter);
</script>
@endsection
