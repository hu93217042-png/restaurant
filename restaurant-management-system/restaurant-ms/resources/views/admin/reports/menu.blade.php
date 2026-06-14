@extends('layouts.app')
@section('title', 'Menu Performance')
@section('page-title', 'Menu Performance')
@section('breadcrumb', 'Home / Reports / Menu')

@section('content')
<div class="page-header">
    <div class="page-info">
        <h1>Menu Performance Report</h1>
        <p>Most ordered dishes and revenue analysis</p>
    </div>
    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Reports
    </a>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><span class="card-title">🏆 Top Selling Items</span></div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>#</th><th>Item</th><th>Category</th><th>Orders</th><th>Revenue</th></tr></thead>
                    <tbody>
                        @forelse($topItems as $i => $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center justify-content-center fw-bold" style="width:24px;height:24px;background:{{ $i < 3 ? '#FFF5F2' : '#F7FAFC' }};border-radius:6px;color:{{ $i < 3 ? 'var(--primary)' : '#A0AEC0' }};font-size:12px;">
                                    {{ $i + 1 }}
                                </div>
                            </td>
                            <td class="fw-bold">{{ $item->name }}</td>
                            <td><span class="badge bg-secondary-subtle text-secondary" style="font-size:11px;">{{ $item->category?->name }}</span></td>
                            <td><span class="badge bg-info-subtle text-info">{{ $item->total_ordered ?? 0 }}</span></td>
                            <td class="fw-bold" style="color:var(--primary);">${{ number_format($item->total_revenue ?? 0, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No order data yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><span class="card-title">Revenue by Item (Top 10)</span></div>
            <div class="card-body"><div id="revenueChart" style="height:400px;"></div></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
const items = @json($topItems->take(10));
const labels = items.map(i => i.name);
const revenue = items.map(i => parseFloat(i.total_revenue) || 0);

if (items.length) {
    new ApexCharts(document.getElementById('revenueChart'), {
        series: [{ name: 'Revenue', data: revenue }],
        chart: { type: 'bar', height: 400, toolbar: { show: false } },
        colors: ['#FF6B35'],
        plotOptions: { bar: { borderRadius: 4, horizontal: true } },
        xaxis: { categories: labels, labels: { formatter: v => '$' + v.toFixed(0) } },
        grid: { borderColor: '#F0F4F8', strokeDashArray: 4 },
        dataLabels: { enabled: false }
    }).render();
} else {
    document.getElementById('revenueChart').innerHTML = '<div class="text-center text-muted py-5">No data available</div>';
}
</script>
@endpush
@endsection
