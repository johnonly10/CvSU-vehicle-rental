{{-- resources/views/admin/report-billing.blade.php --}}
@extends('layouts.myapp')

@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="card shadow-sm">
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Please check the following errors:</strong>
                        <ul class="mt-2 mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Filters Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <h4 class="card-title mb-0">Billing Report</h4>
                            
                            <form action="{{ route('report-billing') }}" method="GET" id="filterForm" class="d-flex flex-wrap gap-3 align-items-center">
                                <div class="date-filter-group d-flex align-items-center">
                                    <div class="form-check me-3">
                                        <input type="checkbox" name="today" id="today" class="form-check-input" value="1" {{ request('today') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="today">Today</label>
                                    </div>
                                
                                    <div class="d-flex align-items-center input-group-container">
                                        <label class="me-2">From</label>
                                        <div class="input-group">
                                            <div id="start_date_container">
                                                <input type="date" name="start_date" id="start_date" value="{{ old('start_date', request('start_date')) }}" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                
                                    <div class="d-flex align-items-center ms-3 input-group-container">
                                        <label class="me-2">To</label>
                                        <div class="input-group">
                                            <div id="end_date_container">
                                                <input type="date" name="end_date" id="end_date" value="{{ old('end_date', request('end_date')) }}" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        
                                <div class="status-filter-group d-flex gap-3">
                                    <select name="reservation_status" id="reservation_status" class="form-select">
                                        <option value="">All Reservations</option>
                                        <option value="Active" {{ request('reservation_status') == 'Active' ? 'selected' : '' }}>Active</option>
                                        <option value="Completed" {{ request('reservation_status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="Ended" {{ request('reservation_status') == 'Ended' ? 'selected' : '' }}>Ended</option>
                                        <option value="Canceled" {{ request('reservation_status') == 'Canceled' ? 'selected' : '' }}>Canceled</option>
                                    </select>
                        
                                    <select name="payment_status" id="payment_status" class="form-select">
                                        <option value="">All Payments</option>
                                        <option value="Pending" {{ request('payment_status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="Paid" {{ request('payment_status') == 'Paid' ? 'selected' : '' }}>Paid</option>
                                        <option value="Canceled" {{ request('payment_status') == 'Canceled' ? 'selected' : '' }}>Canceled</option>
                                    </select>
                                </div>
                        
                                <div class="button-group d-flex gap-2">
                                    <button type="submit" class="btn btn-primary" style="color: black;">Apply</button>
                                    <button type="button" id="resetFilters" class="btn btn-secondary" style="color: black;">Reset</button>
                                </div>
                            </form>
                        
                            <form action="{{ route('report-billing.download') }}" method="GET">
                                <input type="hidden" name="start_date" id="download_start_date" value="{{ old('start_date', request('start_date')) }}">
                                <input type="hidden" name="end_date" id="download_end_date" value="{{ old('end_date', request('end_date')) }}">
                                <input type="hidden" name="today" value="{{ request('today') ? '1' : '' }}">
                                <input type="hidden" name="reservation_status" value="{{ request('reservation_status') }}">
                                <input type="hidden" name="payment_status" value="{{ request('payment_status') }}">
                                <button type="submit" class="btn btn-danger" style="color: black;">
                                    Download PDF
                                </button>
                            </form>
                        </div>
                        
                    </div>
                </div>

                <!-- Table Section -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="text-center">Customer</th>
                                <th scope="col" class="text-center">Contact</th>
                                <th scope="col" class="text-center">Vehicle</th>
                                <th scope="col" class="text-center">Amount</th>
                                <th scope="col" class="text-center">Payment Status</th>
                                <th scope="col" class="text-center">Reservation Date</th>
                                <th scope="col" class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reservations as $reservation)
                                <tr>
                                    <td class="text-center">{{ $reservation->user->name }}</td>
                                    <td class="text-center">{{ $reservation->user->email }}</td>
                                    <td class="text-center">{{ $reservation->car->brand }} {{ $reservation->car->model }}</td>
                                    <td class="text-center">
                                        @if ($reservation->payment)
                                            <span class="text-nowrap">₱{{ number_format($reservation->payment->total, 2) }}</span>
                                        @else
                                            <span class="badge bg-secondary">N/A</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($reservation->payment)
                                            @php
                                                $statusClass = match($reservation->payment->status) {
                                                    'Paid' => 'success',
                                                    'Pending' => 'warning',
                                                    'Canceled' => 'danger',
                                                    default => 'secondary'
                                                };
                                            @endphp
                                            <span class="badge bg-{{ $statusClass }}">
                                                {{ ucfirst($reservation->payment->status) }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">N/A</span>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $reservation->created_at->format('F d, Y') }}</td>
                                    <td class="text-center">
                                        @php
                                            $reservationStatusClass = match($reservation->status) {
                                                'Active' => 'success',
                                                'Completed' => 'info',
                                                'Ended' => 'dark',
                                                'Canceled' => 'danger',
                                                default => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $reservationStatusClass }}">
                                            {{ $reservation->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox h4 d-block"></i>
                                        No reservations found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($overallTotal !== null)
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Overall Total:</strong></td>
                                    <td class="text-center"><strong>₱{{ number_format($overallTotal, 2) }}</strong></td>
                                    <td colspan="3"></td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>

                @if ($reservations->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $reservations->appends(request()->except('page'))->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.card {
    border: none;
    border-radius: 0.5rem;
}

.form-select, .form-control, .input-group-text {
    border-radius: 0.375rem;
}

.input-group-text {
    background-color: #f8f9fa;
    color: #212529;
}

.btn {
    color: black !important;
}

.table th {
    font-weight: 600;
    white-space: nowrap;
}

.badge {
    font-weight: 500;
    padding: 0.5em 0.75em;
}

/* .btn i {
    margin-right: 0.25rem;
} */

.input-group-container {
    display: flex;
    align-items: center;
}

.input-group-container label {
    min-width: 35px;
}

.input-group {
    width: auto;
}

.form-control[type="date"] {
    width: 130px; 
}

/* Responsive adjustments */
@media (max-width: 992px) {
    .date-filter-group,
    .status-filter-group,
    .button-group {
        width: 100%;
        justify-content: flex-start;
    }
    
    .button-group {
        margin-top: 1rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const todayCheckbox = document.getElementById('today');
    const startDateContainer = document.getElementById('start_date_container');
    const endDateContainer = document.getElementById('end_date_container');
    const downloadStartDate = document.getElementById('download_start_date');
    const downloadEndDate = document.getElementById('download_end_date');
    const resetButton = document.getElementById('resetFilters');
    const filterForm = document.getElementById('filterForm');

    function updateDateInputs() {
        if (todayCheckbox.checked) {
            const today = new Date().toISOString().split('T')[0];
            startDateContainer.innerHTML = '<input type="text" class="form-control bg-light" value="Today" readonly>';
            endDateContainer.innerHTML = '<input type="text" class="form-control bg-light" value="Today" readonly>';
            downloadStartDate.value = today;
            downloadEndDate.value = today;
        } else {
            const currentStartDate = downloadStartDate.value;
            const currentEndDate = downloadEndDate.value;

            startDateContainer.innerHTML = `<input type="date" name="start_date" id="start_date" value="${currentStartDate}" class="form-control">`;
            endDateContainer.innerHTML = `<input type="date" name="end_date" id="end_date" value="${currentEndDate}" class="form-control">`;

            document.getElementById('start_date').addEventListener('change', function() {
                downloadStartDate.value = this.value;
            });

            document.getElementById('end_date').addEventListener('change', function() {
                downloadEndDate.value = this.value;
            });
        }
    }

    todayCheckbox.addEventListener('change', updateDateInputs);
    updateDateInputs();

    resetButton.addEventListener('click', function() {
        todayCheckbox.checked = false;
        document.getElementById('reservation_status').value = '';
        document.getElementById('payment_status').value = '';
        downloadStartDate.value = '';
        downloadEndDate.value = '';
        updateDateInputs();
        filterForm.submit();
    });
});
</script>
@endpush