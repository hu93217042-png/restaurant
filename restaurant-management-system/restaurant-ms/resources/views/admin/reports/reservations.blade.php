@extends('layouts.app')
@section('title', 'Reservation Report')
@section('page-title', 'Reservation Report')
@section('breadcrumb', 'Home / Reports / Reservations')

@section('content')
<div class="page-header">
    <div class="page-info">
        <h1>Reservation Report</h1>
        <p>Booking trends and statistics for {{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }}</p>
    </div>
    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Reports
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form action="{{ route('reports.reservations') }}" method="GET">
            <div class="row g-2">
                <div class="col-md-3">
                    <select name="month" class="form-select" onchange="this.form.submit()">
                        @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="year" class="form-select" onchange="this.form.submit()">
                        @for($y = now()->year; $y >= now()->year - 3; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Summary -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;font-weight:800;color:var(--primary);">{{ $reservations->count() }}</div>
            <div style="font-size:13px;color:#718096;">Total</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;font-weight:800;color:#48BB78;">{{ $byStatus['confirmed'] ?? 0 }}</div>
            <div style="font-size:13px;color:#718096;">Confirmed</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;font-weight:800;color:#4299E1;">{{ $byStatus['completed'] ?? 0 }}</div>
            <div style="font-size:13px;color:#718096;">Completed</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:24px;font-weight:800;color:#FC8181;">{{ $byStatus['cancelled'] ?? 0 }}</div>
            <div style="font-size:13px;color:#718096;">Cancelled</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header"><span class="card-title">Reservations by Day</span></div>
            <div class="card-body"><div id="dayChart" style="height:300px;"></div></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><span class="card-title">Status Breakdown</span></div>
            <div class="card-body"><div id="statusChart" style="height:300px;"></div></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">All Reservations</span></div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Customer</th><th>Date</th><th>Time</th><th>Table</th><th>Guests</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($reservations->sortBy('reservation_date') as $res)
                <tr>
                    <td class="fw-bold">{{ $res->customer?->full_name }}</td>
                    <td>{{ $res->reservation_date->format('M d, Y') }}</td>
                    <td>{{ date('g:i A', strtotime($res->reservation_time)) }}</td>
                    <td><span class="badge bg-secondary-subtle text-secondary">{{ $res->table?->table_number }}</span></td>
                    <td>{{ $res->party_size }}</td>
                    <td><span class="badge bg-{{ $res->status_color }}-subtle text-{{ $res->status_color }}" style="text-transform:capitalize;">{{ $res->status }}</span></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No reservations for this period</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
const byDay = @json($byDay);
const dayLabels = Object.keys(byDay).map(d => new Date(d).getDate());
const dayValues = Object.values(byDay);

new ApexCharts(document.getElementById('dayChart'), {
    series: [{ name: 'Reservations', data: dayValues }],
    chart: { type: 'bar', height: 300, toolbar: { show: false } },
    colors: ['#FF6B35'],
    plotOptions: { bar: { borderRadius: 4, columnWidth: '50%' } },
    xaxis: { categories: dayLabels, title: { text: 'Day of Month' } },
    grid: { borderColor: '#F0F4F8', strokeDashArray: 4 },
    dataLabels: { enabled: false }
}).render();

const byStatus = @json($byStatus);
const statusLabels = Object.keys(byStatus).map(s => s.charAt(0).toUpperCase() + s.slice(1).replace('_',' '));
const statusValues = Object.values(byStatus);
const statusColors = { pending: '#ECC94B', confirmed: '#48BB78', completed: '#4299E1', cancelled: '#FC8181', no_show: '#A0AEC0' };

if (statusValues.length) {
    new ApexCharts(document.getElementById('statusChart'), {
        series: statusValues,
        labels: statusLabels,
        chart: { type: 'donut', height: 300 },
        colors: Object.keys(byStatus).map(s => statusColors[s] || '#A0AEC0'),
        legend: { position: 'bottom' }
    }).render();
} else {
    document.getElementById('statusChart').innerHTML = '<div class="text-center text-muted py-5">No data</div>';
}
</script>
@endpush
@endsection
