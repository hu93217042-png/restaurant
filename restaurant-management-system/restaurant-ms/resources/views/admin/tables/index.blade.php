@extends('layouts.app')
@section('title', 'Tables')
@section('page-title', 'Table Management')
@section('breadcrumb', 'Home / Tables')

@section('content')
<div class="page-header">
    <div class="page-info">
        <h1>Table Management</h1>
        <p>Monitor and manage restaurant floor tables</p>
    </div>
    <a href="{{ route('tables.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Add Table
    </a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:28px; color:#48BB78; font-weight:800;">{{ $stats['available'] }}</div>
            <div style="font-size:13px; color:#718096;">Available</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:28px; color:#ECC94B; font-weight:800;">{{ $stats['reserved'] }}</div>
            <div style="font-size:13px; color:#718096;">Reserved</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:28px; color:#FC8181; font-weight:800;">{{ $stats['occupied'] }}</div>
            <div style="font-size:13px; color:#718096;">Occupied</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center py-3">
            <div style="font-size:28px; color:var(--primary); font-weight:800;">{{ $stats['total'] }}</div>
            <div style="font-size:13px; color:#718096;">Total Tables</div>
        </div>
    </div>
</div>

<!-- Floor View -->
<div class="card mb-4">
    <div class="card-header">
        <span class="card-title"><i class="bi bi-grid-3x3 me-2"></i>Floor Plan</span>
        <div class="d-flex gap-2" style="font-size:12px;">
            <span><span style="width:10px;height:10px;background:#48BB78;display:inline-block;border-radius:50%;margin-right:4px;"></span>Available</span>
            <span><span style="width:10px;height:10px;background:#ECC94B;display:inline-block;border-radius:50%;margin-right:4px;"></span>Reserved</span>
            <span><span style="width:10px;height:10px;background:#FC8181;display:inline-block;border-radius:50%;margin-right:4px;"></span>Occupied</span>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @foreach($tables as $table)
            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                <div class="table-floor-item {{ $table->status }}" onclick="showTableOptions({{ $table->id }}, '{{ $table->table_number }}', '{{ $table->status }}')">
                    <div class="table-icon">
                        @if($table->status === 'occupied') 🔴
                        @elseif($table->status === 'reserved') 🟡
                        @elseif($table->status === 'maintenance') ⚙️
                        @else 🟢
                        @endif
                    </div>
                    <div class="table-num">{{ $table->table_number }}</div>
                    <div class="table-cap"><i class="bi bi-people me-1"></i>{{ $table->capacity }}</div>
                    @if($table->location)
                    <div style="font-size:10px; color:#718096; margin-top:2px;">{{ $table->location }}</div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Table List -->
<div class="card">
    <div class="card-header">
        <span class="card-title">All Tables</span>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Table #</th>
                    <th>Capacity</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Active Orders</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tables as $table)
                <tr>
                    <td class="fw-bold">{{ $table->table_number }}</td>
                    <td><i class="bi bi-people me-1 text-muted"></i>{{ $table->capacity }} seats</td>
                    <td>{{ $table->location ?? '—' }}</td>
                    <td>
                        <span class="badge bg-{{ $table->status_color }}" style="text-transform:capitalize;">
                            <i class="bi {{ $table->status_icon }} me-1" style="font-size:10px;"></i>
                            {{ $table->status }}
                        </span>
                    </td>
                    <td>
                        @if($table->orders_count > 0)
                        <span class="badge bg-warning text-dark">{{ $table->orders_count }} orders</span>
                        @else
                        <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('tables.show', $table) }}" class="btn btn-sm btn-outline-primary btn-icon" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('tables.edit', $table) }}" class="btn btn-sm btn-outline-secondary btn-icon" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('tables.destroy', $table) }}" method="POST" onsubmit="return confirm('Delete Table {{ $table->table_number }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger btn-icon" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Table Status Modal -->
<div class="modal fade" id="tableModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content" style="border-radius:16px;">
            <div class="modal-header border-0">
                <h6 class="modal-title fw-bold" id="tableModalTitle">Table T01</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-0">
                <p style="font-size:13px;color:#718096;">Update table status:</p>
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-success" onclick="updateStatus('available')"><i class="bi bi-check-circle me-2"></i>Available</button>
                    <button class="btn btn-outline-warning" onclick="updateStatus('reserved')"><i class="bi bi-clock me-2"></i>Reserved</button>
                    <button class="btn btn-outline-danger" onclick="updateStatus('occupied')"><i class="bi bi-person me-2"></i>Occupied</button>
                    <button class="btn btn-outline-secondary" onclick="updateStatus('maintenance')"><i class="bi bi-tools me-2"></i>Maintenance</button>
                </div>
                <hr>
                <div class="d-grid gap-2">
                    <a id="tableViewBtn" href="#" class="btn btn-primary btn-sm"><i class="bi bi-eye me-2"></i>View Details</a>
                    <a id="tableEditBtn" href="#" class="btn btn-outline-secondary btn-sm"><i class="bi bi-pencil me-2"></i>Edit Table</a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let currentTableId = null;
function showTableOptions(id, number, status) {
    currentTableId = id;
    document.getElementById('tableModalTitle').textContent = 'Table ' + number;
    document.getElementById('tableViewBtn').href = '/tables/' + id;
    document.getElementById('tableEditBtn').href = '/tables/' + id + '/edit';
    new bootstrap.Modal(document.getElementById('tableModal')).show();
}
function updateStatus(status) {
    if (!currentTableId) return;
    fetch('/tables/' + currentTableId + '/status', {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ status })
    }).then(() => window.location.reload());
}
</script>
@endpush
@endsection
