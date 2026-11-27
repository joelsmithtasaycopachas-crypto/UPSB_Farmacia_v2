<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #212529; }
        .header { border-bottom: 3px solid #ff0a41; padding-bottom: 10px; margin-bottom: 18px; }
        .title { color: #212529; font-size: 20px; margin: 0; }
        .subtitle { color: #6c757d; margin: 5px 0 0; }
        .summary { width: 100%; margin-bottom: 16px; border-collapse: collapse; }
        .summary td { width: 25%; border: 1px solid #dee2e6; padding: 8px; background: #f8f9fa; }
        .label { color: #6c757d; display: block; font-size: 9px; }
        table.details { width: 100%; border-collapse: collapse; }
        table.details th { background: #343a40; color: white; padding: 7px 5px; text-align: left; }
        table.details td { border-bottom: 1px solid #dee2e6; padding: 6px 5px; vertical-align: top; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .total { color: #ff0a41; font-weight: bold; }
        .empty { text-align: center; color: #6c757d; padding: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">Farmacia San Juan Bautista</h1>
        <p class="subtitle">Reporte de ventas: {{ date('d/m/Y', strtotime($from)) }} al {{ date('d/m/Y', strtotime($to)) }}</p>
    </div>

    @php
        $pdfTotal = $sales->sum('total');
        $pdfCount = $sales->count();
        $pdfAverage = $pdfCount > 0 ? $pdfTotal / $pdfCount : 0;
        $pdfProducts = $sales->sum(fn ($sale) => $sale->details->sum('amount'));
    @endphp

    <table class="summary">
        <tr>
            <td><span class="label">Ventas totales</span><strong>S/ {{ number_format($pdfTotal, 2) }}</strong></td>
            <td><span class="label">Cantidad de ventas</span><strong>{{ $pdfCount }}</strong></td>
            <td><span class="label">Ticket promedio</span><strong>S/ {{ number_format($pdfAverage, 2) }}</strong></td>
            <td><span class="label">Productos vendidos</span><strong>{{ $pdfProducts }}</strong></td>
        </tr>
    </table>

    <table class="details">
        <thead>
            <tr>
                <th class="text-center" style="width: 35px">Nº</th>
                <th style="width: 85px">Fecha</th>
                <th>Cliente</th>
                <th>Vendedor</th>
                <th>Productos</th>
                <th class="text-center" style="width: 55px">Cant.</th>
                <th class="text-end" style="width: 70px">Total</th>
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
                            {{ $detail->medicine->name }}@if (!$loop->last)<br>@endif
                        @endforeach
                    </td>
                    <td class="text-center">{{ $sale->details->sum('amount') }}</td>
                    <td class="text-end total">S/ {{ number_format($sale->total, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty">Sin datos para el periodo seleccionado</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
