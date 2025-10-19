<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AIInsightsController extends Controller
{
    public function index()
    {
        // Sales Trends
        $salesTrend = $this->getSalesTrend();
        
        // Top Products
        $topProducts = $this->getTopProducts();
        
        // Revenue Predictions
        $revenuePrediction = $this->getRevenuePrediction();
        
        // Peak Hours
        $peakHours = $this->getPeakHours();
        
        // Low Stock Alerts
        $lowStockProducts = Product::where('stock_quantity', '<=', DB::raw('min_stock_level'))
            ->where('is_active', true)
            ->orderBy('stock_quantity', 'asc')
            ->limit(5)
            ->get();
        
        // Customer Insights
        $customerInsights = $this->getCustomerInsights();
        
        return view('ai.insights', compact(
            'salesTrend',
            'topProducts',
            'revenuePrediction',
            'peakHours',
            'lowStockProducts',
            'customerInsights'
        ));
    }
    
    private function getSalesTrend()
    {
        $last7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $revenue = Sale::whereDate('created_at', $date)
                ->where('status', 'completed')
                ->sum('total_amount');
            
            $last7Days[] = [
                'date' => $date->format('M d'),
                'revenue' => $revenue
            ];
        }
        
        return $last7Days;
    }
    
    private function getTopProducts()
    {
        return SaleItem::select('product_id', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(total_price) as revenue'))
            ->whereHas('sale', function($query) {
                $query->where('status', 'completed')
                      ->where('created_at', '>=', Carbon::now()->subDays(30));
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();
    }
    
    private function getRevenuePrediction()
    {
        $last30Days = Sale::where('created_at', '>=', Carbon::now()->subDays(30))
            ->where('status', 'completed')
            ->sum('total_amount');
        
        $dailyAverage = $last30Days / 30;
        
        return [
            'today_prediction' => round($dailyAverage, 2),
            'week_prediction' => round($dailyAverage * 7, 2),
            'month_prediction' => round($dailyAverage * 30, 2)
        ];
    }
    
    private function getPeakHours()
    {
        return Sale::select(DB::raw('HOUR(created_at) as hour'), DB::raw('COUNT(*) as transactions'))
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->where('status', 'completed')
            ->groupBy('hour')
            ->orderBy('transactions', 'desc')
            ->limit(3)
            ->get()
            ->map(function($item) {
                return [
                    'hour' => $item->hour . ':00',
                    'transactions' => $item->transactions
                ];
            });
    }
    
    private function getCustomerInsights()
    {
        $totalSales = Sale::where('status', 'completed')
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->count();
        
        $avgTransaction = Sale::where('status', 'completed')
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->avg('total_amount');
        
        return [
            'total_transactions' => $totalSales,
            'average_transaction' => round($avgTransaction, 2)
        ];
    }
}
