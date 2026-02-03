@extends('layouts.app')

@section('title', 'Booking Saya')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="fas fa-calendar me-2"></i>Booking Saya</h5>
                <a href="{{ route('customer.lapangan.index') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Booking Baru
                </a>
            </div>
            <div class="card-body">
                <!-- Filter -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <select class="form-select" id="filter-status">
                            <option value="">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="rejected">Rejected</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="date" class="form-control" id="filter-tanggal" placeholder="Filter Tanggal">
                    </div>
                    <div class="col-md-6">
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
                                <th>Kode Booking</th>
                                <th>Lapangan</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="booking-tbody">
                            <!-- Sample data -->
                            <tr>
                                <td><span class="badge bg-primary">BK001</span></td>
                                <td>Lapangan Futsal ABC</td>
                                <td>2024-01-15</td>
                                <td>19:00 - 21:00</td>
                                <td>{{ formatRupiah(200000) }}</td>
                                <td>{!! getStatusBadge('confirmed') !!}</td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="showDetail(1)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @if(true) <!-- canBeCancelled check -->
                                        <button class="btn btn-sm btn-warning" onclick="cancelBooking(1)">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-primary">BK002</span></td>
                                <td>Sport Center XYZ</td>
                                <td>2024-01-20</td>
                                <td>18:00 - 20:00</td>
                                <td>{{ formatRupiah(160000) }}</td>
                                <td>{!! getStatusBadge('pending') !!}</td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="showDetail(2)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-success" onclick="uploadPayment(2)">
                                        <i class="fas fa-upload"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" onclick="cancelBooking(2)">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                <div id="empty-booking" class="text-center py-5" style="display: none;">
                    <i class="fas fa-calendar fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada booking</h5>
                    <p class="text-muted">Mulai booking lapangan sekarang</p>
                    <a href="{{ route('customer.lapangan.index') }}" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>Cari Lapangan
                    </a>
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
    <div class="modal-dialog">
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

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Bukti Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="paymentForm">
                    @csrf
                    <input type="hidden" id="payment_booking_id" name="booking_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Booking</label>
                        <input type="text" class="form-control" id="payment_booking_info" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                        <select class="form-select" id="metode_pembayaran" name="metode_pembayaran" required>
                            <option value="">Pilih Metode</option>
                            <option value="transfer_bank">Transfer Bank</option>
                            <option value="ewallet">E-Wallet</option>
                            <option value="cash">Tunai</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah Pembayaran</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" class="form-control" id="jumlah" name="jumlah" readonly>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="bukti_pembayaran" class="form-label">Bukti Pembayaran</label>
                        <input type="file" class="form-control" id="bukti_pembayaran" name="bukti_pembayaran" 
                               accept="image/*" required>
                        <small class="text-muted">Format: JPG, PNG, maksimal 2MB</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="payment_catatan" class="form-label">Catatan (Opsional)</label>
                        <textarea class="form-control" id="payment_catatan" name="catatan" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="submitPayment()">
                    <i class="fas fa-upload me-2"></i>Upload Bukti
                </button>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
// Sample booking data
const bookingData = [
    {
        id: 1,
        kode: 'BK001',
        lapangan: 'Lapangan Futsal ABC',
        tanggal: '2024-01-15',
        jam_mulai: '19:00',
        jam_selesai: '21:00',
        total_harga: 200000,
        status: 'confirmed',
        catatan: 'Booking untuk pertandingan persahabatan'
    },
    {
        id: 2,
        kode: 'BK002',
        lapangan: 'Sport Center XYZ',
        tanggal: '2024-01-20',
        jam_mulai: '18:00',
        jam_selesai: '20:00',
        total_harga: 160000,
        status: 'pending',
        catatan: null
    }
];

function showDetail(id) {
    const booking = bookingData.find(b => b.id === id);
    if (!booking) return;
    
    const content = `
        <div class="row">
            <div class="col-md-6">
                <p><strong>Kode Booking:</strong> <span class="badge bg-primary">${booking.kode}</span></p>
                <p><strong>Lapangan:</strong> ${booking.lapangan}</p>
                <p><strong>Tanggal:</strong> ${booking.tanggal}</p>
                <p><strong>Jam:</strong> ${booking.jam_mulai} - ${booking.jam_selesai}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Total Harga:</strong> ${formatRupiah(booking.total_harga)}</p>
                <p><strong>Status:</strong> ${getStatusBadgeHtml(booking.status)}</p>
                <p><strong>Catatan:</strong> ${booking.catatan || '-'}</p>
            </div>
        </div>
    `;
    
    document.getElementById('detail-content').innerHTML = content;
    new bootstrap.Modal(document.getElementById('detailModal')).show();
}

function uploadPayment(id) {
    const booking = bookingData.find(b => b.id === id);
    if (!booking) return;
    
    document.getElementById('payment_booking_id').value = booking.id;
    document.getElementById('payment_booking_info').value = `${booking.kode} - ${booking.lapangan}`;
    document.getElementById('jumlah').value = formatRupiah(booking.total_harga);
    
    new bootstrap.Modal(document.getElementById('paymentModal')).show();
}

function submitPayment() {
    const form = document.getElementById('paymentForm');
    const formData = new FormData(form);
    
    if (!formData.get('metode_pembayaran') || !formData.get('bukti_pembayaran')) {
        Swal.fire('Error', 'Silakan lengkapi semua field yang diperlukan', 'error');
        return;
    }
    
    Swal.fire({
        title: 'Uploading...',
        text: 'Sedang mengupload bukti pembayaran',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    setTimeout(() => {
        Swal.fire('Success!', 'Bukti pembayaran berhasil diupload', 'success').then(() => {
            bootstrap.Modal.getInstance(document.getElementById('paymentModal')).hide();
            location.reload();
        });
    }, 1500);
}

function cancelBooking(id) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: 'Booking akan dibatalkan dan tidak dapat dikembalikan',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, batalkan',
        cancelButtonText: 'Tidak'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire('Dibatalkan!', 'Booking berhasil dibatalkan', 'success').then(() => {
                location.reload();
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

// Filter functionality
document.getElementById('filter-status').addEventListener('change', filterBookings);
document.getElementById('filter-tanggal').addEventListener('change', filterBookings);
document.getElementById('search-booking').addEventListener('input', filterBookings);

function filterBookings() {
    // Implement filter logic here
    console.log('Filtering bookings...');
}
</script>
@endsection
