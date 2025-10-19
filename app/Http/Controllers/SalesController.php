<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;

class SalesController extends Controller
{
    public function records(Request $request)
    {
        $period = $request->get('period', 'today');
        
        $query = Sale::with(['items.product'])
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc');
        
        // Apply date filter
        switch ($period) {
            case 'today':
                $query->whereDate('created_at', Carbon::today());
                break;
            case 'week':
                $query->whereBetween('created_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ]);
                break;
            case 'month':
                $query->whereMonth('created_at', Carbon::now()->month)
                      ->whereYear('created_at', Carbon::now()->year);
                break;
        }
        
        $sales = $query->paginate(10);
        
        // Calculate totals
        $totalRevenue = $sales->sum('total_amount');
        $totalTransactions = $sales->total();
        $averageTransaction = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;
        
        return view('sales.records', compact('sales', 'period', 'totalRevenue', 'totalTransactions', 'averageTransaction'));
    }
}
