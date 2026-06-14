@extends('layouts.app')
@section('title', 'Customer Statistics')
@section('page-title', 'Customer Statistics')
@section('breadcrumb', 'Home / Reports / Customers')

@section('content')
<div class="page-header">
    <div class="page-info">
        <h1>Customer Statistics</h1>
        <p>Top customers and growth analysis</p>
    </div>
    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back to Reports
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><span class="card-title">🏆 Top Customers by Spending</span></div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>#</th><th>Customer</th><th>Orders</th><th>Total Spent</th></tr></thead>
                    <tbody>
                        @forelse($topCustomers as $i => $customer)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center justify-content-center fw-bold" style="width:24px;height:24px;background:{{ $i < 3 ? '#FFF5F2' : '#F7FAFC' }};border-radius:6px;color:{{ $i < 3 ? 'var(--primary)' : '#A0AEC0' }};font-size:12px;">
                                    {{ $i + 1 }}
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-sm avatar-text" style="background:linear-gradient(135deg,#FF6B35,#F97316);">{{ $customer->initials }}</div>
                                    <div class="fw-bold" style="font-size:13px;">{{ $customer->full_name }}</div>
                                </div>
                            </td>
                            <td><span class="badge bg-info-subtle text-info">{{ $customer->orders_count }}</span></td>
                            <td class="fw-bold" style="color:var(--primary);">${{ number_format($customer->total_spent ?? 0, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No customer data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><span class="card-title">New Customers ({{ now()->year }})</span></div>
            <div class="card-body"><div id="newCustomersChart" style="height:340px;"></div></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
const newByMonth = @json($newByMonth);
const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
const data = new Array(12).fill(0);
newByMonth.forEach(item => { data[item.month - 1] = item.count; });

new ApexCharts(document.getElementById('newCustomersChart'), {
    series: [{ name: 'New Customers', data }],
    chart: { type: 'bar', height: 340, toolbar: { show: false } },
    colors: ['#9F7AEA'],
    plotOptions: { bar: { borderRadius: 6, columnWidth: '50%' } },
    xaxis: { categories: months },
    grid: { borderColor: '#F0F4F8', strokeDashArray: 4 },
    dataLabels: { enabled: false }
}).render();
</script>
@endpush
@endsection
