<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    // Reporte de ventas filtrado por fechas y vendedor.
    public function sales(Request $request): View
    {
        $from = $request->input('from', now()->subDays(6)->toDateString());
        $to = $request->input('to', now()->toDateString());
        $userId = $request->input('user_id');

        $query = Sale::with(['customer', 'user', 'details.medicine'])
            ->whereDate('date', '>=', $from)
            ->whereDate('date', '<=', $to);

        if ($userId) {
            $query->where('user_id', $userId);
        }

        $sales = (clone $query)->latest('date')->get();

        $totalSales = (float) $sales->sum('total');
        $salesCount = $sales->count();
        $averageTicket = $salesCount > 0 ? $totalSales / $salesCount : 0;
        $productsSold = (int) $sales->sum(fn (Sale $sale) => $sale->details->sum('amount'));

        $dailySales = (clone $query)
            ->select(DB::raw('DATE(date) AS sale_date'), DB::raw('SUM(total) AS total'))
            ->groupBy(DB::raw('DATE(date)'))
            ->orderBy('sale_date')
            ->get();

        $dailyLabels = $dailySales->pluck('sale_date')->map(function (string $date) {
            return date('d/m', strtotime($date));
        })->toArray();

        $dailyTotals = $dailySales->pluck('total')->map(fn ($total) => (float) $total)->toArray();

        $users = User::orderBy('name')->get();

        return view('principal.reports.sales', compact(
            'sales',
            'totalSales',
            'salesCount',
            'averageTicket',
            'productsSold',
            'dailyLabels',
            'dailyTotals',
            'users',
            'from',
            'to',
            'userId'
        ));
    }

    public function downloadPdf(Request $request)
    {
        $from = $request->input('from', now()->subDays(6)->toDateString());
        $to = $request->input('to', now()->toDateString());
        $userId = $request->input('user_id');

        $query = Sale::with(['customer', 'user', 'details.medicine'])
            ->whereDate('date', '>=', $from)
            ->whereDate('date', '<=', $to);

        if ($userId) {
            $query->where('user_id', $userId);
        }

        $sales = $query->latest('date')->get();

        $pdf = Pdf::loadView('principal.reports.sales_pdf', [
            'sales' => $sales,
            'from' => $from,
            'to' => $to,
            'userId' => $userId,
        ]);

        return $pdf->download('reporte_ventas.pdf');
    }

    // Genera un CSV compatible con Excel usando los mismos filtros del reporte.
    public function downloadExcel(Request $request)
    {
        $from = $request->input('from', now()->subDays(6)->toDateString());
        $to = $request->input('to', now()->toDateString());
        $userId = $request->input('user_id');

        $query = Sale::with(['customer', 'user', 'details.medicine'])
            ->whereDate('date', '>=', $from)
            ->whereDate('date', '<=', $to);

        if ($userId) {
            $query->where('user_id', $userId);
        }

        $sales = $query->latest('date')->get();
        $filename = 'reporte_ventas_' . $from . '_al_' . $to . '.csv';

        $callback = function () use ($sales) {
            $output = fopen('php://output', 'w');
            fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($output, ['Nº', 'Fecha', 'Cliente', 'Vendedor', 'Productos', 'Cantidad', 'Total (S/)']);

            foreach ($sales as $index => $sale) {
                $products = $sale->details->map(fn ($detail) => $detail->medicine->name)->implode(', ');

                fputcsv($output, [
                    $index + 1,
                    $sale->date->format('d/m/Y H:i'),
                    $sale->customer->name,
                    $sale->user->name,
                    $products,
                    $sale->details->sum('amount'),
                    number_format($sale->total, 2, '.', ''),
                ]);
            }

            fclose($output);
        };

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
