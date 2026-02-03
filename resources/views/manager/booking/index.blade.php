@extends('layouts.app')

@section('title', 'Konfirmasi Booking')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="fas fa-calendar-check me-2"></i>Konfirmasi Booking</h5>
                <div>
                    <button class="btn btn-success" onclick="refreshData()">
                        <i class="fas fa-sync me-2"></i>Refresh
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h5><i class="fas fa-clock me-2"></i>Pending</h5>
                                <h3 id="pending-count">5</h3>
                                <small>Menunggu Konfirmasi</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5><i class="fas fa-check-circle me-2"></i>Confirmed</h5>
                                <h3 id="confirmed-count">12</h3>
                                <small>Dikonfirmasi</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-danger text-white">
                            <div class="card-body">
                                <h5><i class="fas fa-times-circle me-2"></i>Rejected</h5>
                                <h3 id="rejected-count">2</h3>
                                <small>Ditolak</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h5><i class="fas fa-calendar-day me-2"></i>Today</h5>
                                <h3 id="today-count">3</h3>
                                <small>Booking Hari Ini</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <select class="form-select" id="filter-status">
                            <option value="">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="rejected">Rejected</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="date" class="form-control" id="filter-tanggal" placeholder="Filter Tanggal">
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="filter-lapangan">
                            <option value="">Semua Lapangan</option>
                            <option value="1">Lapangan Futsal ABC</option>
                            <option value="2">Sport Center XYZ</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="input-group">
                            <input type="text" class="form-control" id="search-booking" placeholder="Cari booking...">
                            <button class="btn btn-outline-secondary" type="button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Booking Table -->
                <div class="table-responsive">
                    <table class="table table-striped">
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
                            <tr class="table-warning">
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
                                <td>19:00 - 21:00</td>
                                <td>{{ formatRupiah(200000) }}</td>
                                <td>{!! getStatusBadge('pending') !!}</td>
                                <td>
                                    <span class="badge bg-warning">Pending</span><br>
                                    <small class="text-muted">Belum upload</small>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="showDetail(1)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-success" onclick="confirmBooking(1)">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="rejectBooking(1)">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="table-warning">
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
                                <td>18:00 - 20:00</td>
                                <td>{{ formatRupiah(160000) }}</td>
                                <td>{!! getStatusBadge('pending') !!}</td>
                                <td>
                                    <span class="badge bg-success">Verified</span><br>
                                    <small class="text-muted">Transfer Bank</small>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="showDetail(2)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-success" onclick="confirmBooking(2)">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="rejectBooking(2)">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="table-success">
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
                                <td>2024-01-14</td>
                                <td>20:00 - 22:00</td>
                                <td>{{ formatRupiah(200000) }}</td>
                                <td>{!! getStatusBadge('confirmed') !!}</td>
                                <td>
                                    <span class="badge bg-success">Verified</span><br>
                                    <small class="text-muted">E-Wallet</small>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="showDetail(3)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-primary" onclick="completeBooking(3)">
                                        <i class="fas fa-check-double"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <nav aria-label="Page navigation" class="mt-3">
                    <ul class="pagination justify-content-center">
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

<!-- Payment Proof Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bukti Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="payment-content">
                <!-- Content will be loaded dynamically -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" onclick="verifyPayment()">
                    <i class="fas fa-check me-2"></i>Verifikasi
                </button>
                <button type="button" class="btn btn-danger" onclick="rejectPayment()">
                    <i class="fas fa-times me-2"></i>Tolak
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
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
        status: 'pending',
        payment: { status: 'pending', method: null, bukti: null }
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
        status: 'pending',
        payment: { status: 'verified', method: 'transfer_bank', bukti: 'bukti.jpg' }
    },
    {
        id: 3,
        kode: 'BK003',
        customer: { name: 'Bob Johnson', email: 'bob@example.com', initials: 'BJ' },
        lapangan: 'Lapangan Futsal ABC',
        tanggal: '2024-01-14',
        jam_mulai: '20:00',
        jam_selesai: '22:00',
        harga: 200000,
        status: 'confirmed',
        payment: { status: 'verified', method: 'ewallet', bukti: 'bukti2.jpg' }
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
                </table>
            </div>
            <div class="col-md-6">
                <h6>Informasi Pembayaran</h6>
                <table class="table table-sm">
                    <tr><td>Status Payment</td><td>${getPaymentBadgeHtml(booking.payment.status)}</td></tr>
                    <tr><td>Metode</td><td>${booking.payment.method || '-'}</td></tr>
                    <tr><td>Bukti</td><td>${booking.payment.bukti ? '<button class="btn btn-sm btn-info" onclick="showPaymentProof(' + id + ')"><i class="fas fa-eye"></i> Lihat</button>' : '-'}</td></tr>
                </table>
            </div>
        </div>
    `;
    
    document.getElementById('detail-content').innerHTML = content;
    new bootstrap.Modal(document.getElementById('detailModal')).show();
}

function showPaymentProof(id) {
    const booking = bookingData.find(b => b.id === id);
    if (!booking || !booking.payment.bukti) return;
    
    const content = `
        <div class="text-center">
            <h6>Bukti Pembayaran - ${booking.kode}</h6>
            <img src="/storage/payment/${booking.payment.bukti}" class="img-fluid" alt="Bukti Pembayaran" style="max-height: 400px;">
            <div class="mt-3">
                <p><strong>Metode:</strong> ${booking.payment.method}</p>
                <p><strong>Jumlah:</strong> ${formatRupiah(booking.harga)}</p>
            </div>
        </div>
    `;
    
    document.getElementById('payment-content').innerHTML = content;
    document.getElementById('paymentModal').setAttribute('data-booking-id', id);
    new bootstrap.Modal(document.getElementById('paymentModal')).show();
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
            processBooking(id, 'confirm');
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
                    processBooking(id, 'reject', result.value);
                }
            });
        }
    });
}

function completeBooking(id) {
    Swal.fire({
        title: 'Selesaikan Booking?',
        text: 'Apakah booking ini sudah selesai digunakan?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#17a2b8',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Selesaikan',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            processBooking(id, 'complete');
        }
    });
}

function processBooking(id, action, reason = '') {
    Swal.fire({
        title: 'Processing...',
        text: `Sedang ${action} booking`,
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    setTimeout(() => {
        const actionText = {
            'confirm': 'diklonfirmasi',
            'reject': 'ditolak',
            'complete': 'diselesaikan'
        };
        
        Swal.fire('Success!', `Booking berhasil ${actionText[action]}`, 'success').then(() => {
            location.reload();
        });
    }, 1500);
}

function verifyPayment() {
    const bookingId = document.getElementById('paymentModal').getAttribute('data-booking-id');
    
    Swal.fire({
        title: 'Verifikasi Pembayaran?',
        text: 'Apakah bukti pembayaran ini valid?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Verifikasi',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire('Success!', 'Pembayaran berhasil diverifikasi', 'success').then(() => {
                bootstrap.Modal.getInstance(document.getElementById('paymentModal')).hide();
                location.reload();
            });
        }
    });
}

function rejectPayment() {
    const bookingId = document.getElementById('paymentModal').getAttribute('data-booking-id');
    
    Swal.fire({
        title: 'Tolak Pembayaran?',
        text: 'Apakah Anda yakin ingin menolak bukti pembayaran ini?',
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
                inputPlaceholder: 'Contoh: Bukti tidak jelas...',
                showCancelButton: true,
                confirmButtonText: 'Tolak Pembayaran',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('Success!', 'Pembayaran berhasil ditolak', 'success').then(() => {
                        bootstrap.Modal.getInstance(document.getElementById('paymentModal')).hide();
                        location.reload();
                    });
                }
            });
        }
    });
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

// Auto-refresh every 30 seconds
setInterval(refreshData, 30000);
</script>
@endsection
