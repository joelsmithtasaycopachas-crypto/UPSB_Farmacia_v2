<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Medicine;
use App\Models\Sale;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): View
    {
        $todaySales = (float) Sale::whereDate('date', now()->toDateString())->sum('total');
        $monthSales = (float) Sale::whereYear('date', now()->year)
            ->whereMonth('date', now()->month)
            ->sum('total');
        $customersCount = Customer::count();
        $stockLowCount = Medicine::where('stock', '<', 5)->count();

        $topWeek = DB::table('detail_sales')
            ->join('sales', 'detail_sales.sale_id', '=', 'sales.id')
            ->join('medicines', 'detail_sales.medicine_id', '=', 'medicines.id')
            ->whereBetween('sales.date', [now()->startOfWeek(), now()->endOfWeek()])
            ->select('medicines.name', DB::raw('SUM(detail_sales.amount) AS quantity'))
            ->groupBy('medicines.id', 'medicines.name')
            ->orderByDesc('quantity')
            ->limit(10)
            ->get();

        $topMonth = DB::table('detail_sales')
            ->join('sales', 'detail_sales.sale_id', '=', 'sales.id')
            ->join('medicines', 'detail_sales.medicine_id', '=', 'medicines.id')
            ->whereYear('sales.date', now()->year)
            ->whereMonth('sales.date', now()->month)
            ->select(
                'medicines.name',
                DB::raw('SUM(detail_sales.amount) AS quantity'),
                DB::raw('SUM(detail_sales.subtotal) AS total')
            )
            ->groupBy('medicines.id', 'medicines.name')
            ->orderByDesc('quantity')
            ->limit(5)
            ->get();

        $salesLastDays = Sale::whereBetween('date', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->select(DB::raw('DATE(date) AS sale_date'), DB::raw('SUM(total) AS total'))
            ->groupBy(DB::raw('DATE(date)'))
            ->pluck('total', 'sale_date');

        $lastSevenDaysLabels = [];
        $lastSevenDaysTotals = [];

        for ($offset = 6; $offset >= 0; $offset--) {
            $date = now()->subDays($offset);
            $key = $date->toDateString();
            $lastSevenDaysLabels[] = $date->format('d/m');
            $lastSevenDaysTotals[] = (float) ($salesLastDays[$key] ?? 0);
        }

        $salesByCategory = DB::table('detail_sales')
            ->join('sales', 'detail_sales.sale_id', '=', 'sales.id')
            ->join('medicines', 'detail_sales.medicine_id', '=', 'medicines.id')
            ->join('categories', 'medicines.category_id', '=', 'categories.id')
            ->whereYear('sales.date', now()->year)
            ->whereMonth('sales.date', now()->month)
            ->select('categories.name', DB::raw('SUM(detail_sales.subtotal) AS total'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        $lowStockProducts = Medicine::where('stock', '<', 5)
            ->orderBy('stock')
            ->orderBy('name')
            ->get(['name', 'stock']);

        return view('principal.dashboard.index', compact(
            'todaySales',
            'monthSales',
            'customersCount',
            'stockLowCount',
            'topWeek',
            'topMonth',
            'lastSevenDaysLabels',
            'lastSevenDaysTotals',
            'salesByCategory',
            'lowStockProducts'
        ));
    }
}
