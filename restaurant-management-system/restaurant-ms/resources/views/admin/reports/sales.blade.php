@extends('layouts.app')
@section('title', 'Sales Report')
@section('page-title', 'Sales Report')
@section('breadcrumb', 'Home / Reports / Sales')

@section('content')
<div class="page-header">
    <div class="page-info">
        <h1>Sales Report</h1>
        <p>Revenue and order analysis</p>
    </div>
    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Reports
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form action="{{ route('reports.sales') }}" method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-md-3">
                    <select name="period" class="form-select" onchange="this.form.submit()">
                        <option value="monthly" {{ $period == 'monthly' ? 'selected' : '' }}>Monthly View</option>
                        <option value="weekly" {{ $period == 'weekly' ? 'selected' : '' }}>Weekly View</option>
                        <option value="daily" {{ $period == 'daily' ? 'selected' : '' }}>Daily View</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="year" class="form-select" onchange="this.form.submit()">
                        @for($y = now()->year; $y >= now()->year - 3; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                @if($period == 'daily')
                <div class="col-md-3">
                    <select name="month" class="form-select" onchange="this.form.submit()">
                        @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ request('month', now()->month) == $m ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                        @endfor
                    </select>
                </div>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Summary -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="stat-card stat-orange">
            <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
            <div class="stat-value">${{ number_format($totalRevenue, 2) }}</div>
            <div class="stat-label">Total Revenue ({{ ucfirst($period) }})</div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card stat-blue">
            <div class="stat-icon"><i class="bi bi-receipt"></i></div>
            <div class="stat-value">{{ $totalOrders }}</div>
            <div class="stat-label">Total Orders ({{ ucfirst($period) }})</div>
        </div>
    </div>
</div>

<!-- Chart -->
<div class="card mb-4">
    <div class="card-header"><span class="card-title">Revenue Trend — {{ $year }}</span></div>
    <div class="card-body">
        <div id="salesChart" style="height:320px;"></div>
    </div>
</div>

<!-- Data Table -->
<div class="card">
    <div class="card-header"><span class="card-title">Detailed Breakdown</span></div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Period</th><th>Orders</th><th>Revenue</th><th>Avg. Order Value</th></tr></thead>
            <tbody>
                @foreach($salesData as $row)
                <tr>
                    <td class="fw-bold">{{ $row['label'] }}</td>
                    <td>{{ $row['orders'] }}</td>
                    <td class="fw-bold" style="color:var(--primary);">${{ number_format($row['revenue'], 2) }}</td>
                    <td>${{ $row['orders'] > 0 ? number_format($row['revenue'] / $row['orders'], 2) : '0.00' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
const salesData = @json($salesData);
const chart = new ApexCharts(document.getElementById('salesChart'), {
    series: [
        { name: 'Revenue', type: 'area', data: salesData.map(d => parseFloat(d.revenue) || 0) },
        { name: 'Orders', type: 'line', data: salesData.map(d => d.orders) }
    ],
    chart: { height: 320, type: 'line', toolbar: { show: true } },
    stroke: { width: [0, 3], curve: 'smooth' },
    fill: { type: ['gradient','solid'], gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05 } },
    colors: ['#FF6B35', '#4299E1'],
    xaxis: { categories: salesData.map(d => d.label) },
    yaxis: [
        { title: { text: 'Revenue ($)' }, labels: { formatter: v => '$' + v.toFixed(0) } },
        { opposite: true, title: { text: 'Orders' } }
    ],
    grid: { borderColor: '#F0F4F8', strokeDashArray: 4 },
    legend: { position: 'top' }
});
chart.render();
</script>
@endpush
@endsection
