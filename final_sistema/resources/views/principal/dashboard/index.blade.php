@extends('template.administrador')

@section('title', 'Dashboard')
@section('name_section', 'Dashboard')
@section('description', 'Resumen de estadísticas')
@section('item_section', 'Inicio')
@section('section', 'Dashboard')
@section('module', 'Principal')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-white border-0 shadow-sm border-5 border-top border-danger h-100">
            <div class="card-body"><span class="text-secondary small">Ventas de hoy</span><h3 class="fw-bold text-danger mb-0">S/ {{ number_format($todaySales, 2) }}</h3></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-white border-0 shadow-sm border-5 border-top border-secondary h-100">
            <div class="card-body"><span class="text-secondary small">Ventas del mes</span><h3 class="fw-bold mb-0">S/ {{ number_format($monthSales, 2) }}</h3></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-white border-0 shadow-sm border-5 border-top border-primary h-100">
            <div class="card-body"><span class="text-secondary small">Clientes registrados</span><h3 class="fw-bold mb-0">{{ $customersCount }}</h3></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-white border-0 shadow-sm border-5 border-top border-warning h-100">
            <div class="card-body"><span class="text-secondary small">Stock bajo</span><h3 class="fw-bold text-warning mb-0">{{ $stockLowCount }}</h3></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-lg-6">
        <div class="card bg-white border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3"><h6 class="fw-bold mb-0">Medicamentos más vendidos esta semana</h6></div>
            <div class="card-body">@if($topWeek->isEmpty())<p class="text-secondary mb-0">Sin datos</p>@else<canvas id="topWeekChart"></canvas>@endif</div>
        </div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="card bg-white border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3"><h6 class="fw-bold mb-0">Medicamentos más vendidos del mes</h6></div>
            <div class="card-body">@if($topMonth->isEmpty())<p class="text-secondary mb-0">Sin datos</p>@else<canvas id="topMonthChart"></canvas>@endif</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-lg-8">
        <div class="card bg-white border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3"><h6 class="fw-bold mb-0">Ventas de los últimos 7 días</h6></div>
            <div class="card-body">@if(array_sum($lastSevenDaysTotals) == 0)<p class="text-secondary mb-0">Sin datos</p>@else<canvas id="salesWeekChart"></canvas>@endif</div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card bg-white border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3"><h6 class="fw-bold mb-0">Ventas del mes por categoría</h6></div>
            <div class="card-body">
                @if($salesByCategory->isEmpty())
                    <p class="text-secondary mb-0">Sin datos</p>
                @else
                    <canvas id="categoryChart"></canvas>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-8">
        <div class="card bg-white border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3"><h6 class="fw-bold mb-0">5 medicamentos más vendidos del mes</h6></div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th>Medicamento</th><th class="text-center">Cantidad vendida</th><th class="text-end">Total</th></tr></thead>
                    <tbody>
                    @forelse($topMonth as $medicine)
                        <tr><td>{{ $medicine->name }}</td><td class="text-center">{{ $medicine->quantity }}</td><td class="text-end">S/ {{ number_format($medicine->total, 2) }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-secondary py-3">Sin datos</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card bg-white border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3"><h6 class="fw-bold mb-0">Productos con stock menor a 5</h6></div>
            <ul class="list-group list-group-flush">
                @forelse($lowStockProducts as $medicine)
                    <li class="list-group-item d-flex justify-content-between"><span>{{ $medicine->name }}</span><span class="badge bg-danger rounded-pill">{{ $medicine->stock }}</span></li>
                @empty
                    <li class="list-group-item text-center text-secondary">Sin productos con stock bajo</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/chart.umd.min.js') }}"></script>
<script>
const chartColors = ['#ff0a41','#6c757d','#adb5bd','#dc3545','#495057','#fd7e14','#20c997'];
@if($topWeek->isNotEmpty())
new Chart(document.getElementById('topWeekChart'), {type:'bar',data:{labels:@json($topWeek->pluck('name')),datasets:[{label:'Unidades vendidas',data:@json($topWeek->pluck('quantity')),backgroundColor:'#ff0a41',borderRadius:6}]},options:{responsive:true,scales:{y:{beginAtZero:true,ticks:{precision:0}}}}});
@endif
@if($topMonth->isNotEmpty())
new Chart(document.getElementById('topMonthChart'), {type:'bar',data:{labels:@json($topMonth->pluck('name')),datasets:[{label:'Unidades vendidas',data:@json($topMonth->pluck('quantity')),backgroundColor:'#6c757d',borderRadius:6}]},options:{responsive:true,scales:{y:{beginAtZero:true,ticks:{precision:0}}}}});
@endif
@if(array_sum($lastSevenDaysTotals) > 0)
new Chart(document.getElementById('salesWeekChart'), {type:'line',data:{labels:@json($lastSevenDaysLabels),datasets:[{label:'Ventas S/',data:@json($lastSevenDaysTotals),borderColor:'#ff0a41',backgroundColor:'rgba(255,10,65,.12)',fill:true,tension:.35}]},options:{responsive:true,scales:{y:{beginAtZero:true}}}});
@endif
@if($salesByCategory->isNotEmpty())
new Chart(document.getElementById('categoryChart'), {type:'doughnut',data:{labels:@json($salesByCategory->pluck('name')),datasets:[{data:@json($salesByCategory->pluck('total')),backgroundColor:chartColors}]},options:{responsive:true,plugins:{legend:{position:'bottom'}}}});
@endif
</script>
@endpush