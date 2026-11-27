@extends('template.administrador')

@section('title', 'Reportes de ventas')
@section('name_section', 'Reportes')
@section('description', 'Reporte detallado de ventas')
@section('item_section', 'Inicio')
@section('route_section', route('reports.sales'))
@section('section', 'Reportes')
@section('module', 'Principal')

@section('content')
<div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary mb-4">
    <div class="card-body">
        <form action="{{ route('reports.sales') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-12 col-md-3">
                <label for="from" class="form-label small fw-semibold">Desde</label>
                <input type="date" id="from" name="from" value="{{ $from }}" class="form-control">
            </div>
            <div class="col-12 col-md-3">
                <label for="to" class="form-label small fw-semibold">Hasta</label>
                <input type="date" id="to" name="to" value="{{ $to }}" class="form-control">
            </div>
            <div class="col-12 col-md-4">
                <label for="user_id" class="form-label small fw-semibold">Vendedor</label>
                <select name="user_id" id="user_id" class="form-select">
                    <option value="">Todos los vendedores</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected((string) $userId === (string) $user->id)>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2">
                <button type="submit" class="btn btn-primary text-white w-100">
                    <i class="bi bi-funnel me-1"></i>Filtrar
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-white border-0 shadow-sm border-5 border-top border-danger h-100">
            <div class="card-body">
                <span class="text-secondary small">Ventas totales</span>
                <h3 class="fw-bold text-danger mb-0">S/ {{ number_format($totalSales, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary h-100">
            <div class="card-body">
                <span class="text-secondary small">Cantidad de ventas</span>
                <h3 class="fw-bold mb-0">{{ $salesCount }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-white border-0 shadow-sm border-5 border-top border-primary h-100">
            <div class="card-body">
                <span class="text-secondary small">Ticket promedio</span>
                <h3 class="fw-bold mb-0">S/ {{ number_format($averageTicket, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-white border-0 shadow-sm border-5 border-top border-warning h-100">
            <div class="card-body">
                <span class="text-secondary small">Productos vendidos</span>
                <h3 class="fw-bold text-warning mb-0">{{ $productsSold }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card bg-white border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 pt-3">
        <h6 class="fw-bold mb-0">Ventas por día</h6>
    </div>
    <div class="card-body">
        @if (empty($dailyLabels))
            <p class="text-secondary mb-0">Sin datos para el periodo seleccionado</p>
        @else
            <canvas id="dailySalesChart" height="100"></canvas>
        @endif
    </div>
</div>

<div class="card bg-white border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-3">
        <h6 class="fw-bold mb-0">Detalle de ventas</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center text-uppercase small">Nº</th>
                        <th class="text-uppercase small">Fecha</th>
                        <th class="text-uppercase small">Cliente</th>
                        <th class="text-uppercase small">Vendedor</th>
                        <th class="text-uppercase small">Productos</th>
                        <th class="text-center text-uppercase small">Cantidad</th>
                        <th class="text-end text-uppercase small">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $sale->date->format('d/m/Y H:i') }}</td>
                            <td>{{ $sale->customer->name }}</td>
                            <td>{{ $sale->user->name }}</td>
                            <td>
                                @foreach ($sale->details as $detail)
                                    <span class="d-block small">{{ $detail->medicine->name }}</span>
                                @endforeach
                            </td>
                            <td class="text-center">{{ $sale->details->sum('amount') }}</td>
                            <td class="text-end fw-semibold">S/ {{ number_format($sale->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">Sin datos para el periodo seleccionado</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="col-12 d-flex gap-2">
    <a href="{{ route('reports.sales.pdf', request()->only(['from', 'to', 'user_id'])) }}"
       class="btn btn-danger text-white">
        <i class="bi bi-file-earmark-pdf me-1"></i>Descargar PDF
    </a>
    <a href="{{ route('reports.sales.excel', request()->only(['from', 'to', 'user_id'])) }}"
       class="btn btn-success text-white">
        <i class="bi bi-file-earmark-spreadsheet me-1"></i>Descargar Excel
    </a>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/chart.umd.min.js') }}"></script>
<script>
@if (!empty($dailyLabels))
new Chart(document.getElementById('dailySalesChart'), {
    type: 'bar',
    data: {
        labels: @json($dailyLabels),
        datasets: [{
            label: 'Ventas en soles',
            data: @json($dailyTotals),
            backgroundColor: '#ff0a41',
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: true } },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
@endif
</script>
@endpush
