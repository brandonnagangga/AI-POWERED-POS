<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Models\SaleItem;
use App\Services\AIPredictionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    protected $aiPredictionService;

    public function __construct(AIPredictionService $aiPredictionService)
    {
        $this->aiPredictionService = $aiPredictionService;
    }

    public function index()
    {
        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();
        $thisMonth = Carbon::now()->startOfMonth();

        // Sales metrics
        $todaySales = Sale::whereDate('created_at', $today)->where('status', 'completed')->sum('total_amount');
        $weekSales = Sale::where('created_at', '>=', $thisWeek)->where('status', 'completed')->sum('total_amount');
        $monthSales = Sale::where('created_at', '>=', $thisMonth)->where('status', 'completed')->sum('total_amount');

        // Transaction counts
        $todayTransactions = Sale::whereDate('created_at', $today)->where('status', 'completed')->count();
        $weekTransactions = Sale::where('created_at', '>=', $thisWeek)->where('status', 'completed')->count();
        $monthTransactions = Sale::where('created_at', '>=', $thisMonth)->where('status', 'completed')->count();

        // Top products this month
        $topProducts = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->where('sales.created_at', '>=', $thisMonth)
            ->where('sales.status', 'completed')
            ->select('products.name', DB::raw('SUM(sale_items.quantity) as total_sold'), DB::raw('SUM(sale_items.total_price) as total_revenue'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(10)
            ->get();

        // Payment method breakdown
        $paymentMethods = Sale::where('created_at', '>=', $thisMonth)
            ->where('status', 'completed')
            ->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(total_amount) as total'))
            ->groupBy('payment_method')
            ->get();

        // AI Analysis for Product Performance
        $productPerformance = $this->analyzeProductPerformance($topProducts, $monthSales);
        
        // AI Analysis for Financial Summary
        $financialAnalysis = $this->analyzeFinancialTrends($todaySales, $weekSales, $monthSales, $monthTransactions);

        return view('reports.index', compact(
            'todaySales', 'weekSales', 'monthSales',
            'todayTransactions', 'weekTransactions', 'monthTransactions',
            'topProducts', 'paymentMethods', 'productPerformance', 'financialAnalysis'
        ));
    }

    public function sales(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', Carbon::now()->toDateString());

        $sales = Sale::with(['customer', 'saleItems.product'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $totalSales = Sale::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->sum('total_amount');

        $totalTransactions = Sale::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->count();

        $averageTransaction = $totalTransactions > 0 ? $totalSales / $totalTransactions : 0;

        return view('reports.sales', compact(
            'sales', 'totalSales', 'totalTransactions', 'averageTransaction',
            'startDate', 'endDate'
        ));
    }

    public function inventory()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->paginate(10);
            
        $allProducts = Product::with('category')
            ->where('is_active', true)
            ->get();

        $lowStockCount = $allProducts->filter(function ($product) {
            return $product->isLowStock();
        })->count();

        $totalValue = $allProducts->sum(function ($product) {
            return $product->stock_quantity * $product->cost;
        });

        $categoryBreakdown = $allProducts->groupBy('category.name')->map(function ($products, $category) {
            return [
                'category' => $category,
                'count' => $products->count(),
                'value' => $products->sum(function ($product) {
                    return $product->stock_quantity * $product->cost;
                })
            ];
        });

        return view('reports.inventory', compact(
            'products', 'lowStockCount', 'totalValue', 'categoryBreakdown'
        ));
    }

    public function customers()
    {
        $customers = Customer::orderBy('total_spent', 'desc')->paginate(10);
        
        $totalCustomers = Customer::count();
        $totalSpent = Customer::sum('total_spent');
        $averageSpent = $totalCustomers > 0 ? $totalSpent / $totalCustomers : 0;

        $topCustomers = Customer::orderBy('total_spent', 'desc')->limit(10)->get();

        return view('reports.customers', compact(
            'customers', 'totalCustomers', 'totalSpent', 'averageSpent', 'topCustomers'
        ));
    }

    public function aiInsights()
    {
        $predictions = $this->aiPredictionService->getBestSellerPredictions();
        $suggestions = $this->aiPredictionService->getRestockSuggestions();

        // Get accuracy metrics for past predictions
        $accuracyMetrics = DB::table('ai_predictions')
            ->whereNotNull('actual_sales')
            ->whereNotNull('accuracy_score')
            ->select(
                DB::raw('AVG(accuracy_score) as avg_accuracy'),
                DB::raw('COUNT(*) as total_predictions'),
                DB::raw('SUM(CASE WHEN accuracy_score >= 0.8 THEN 1 ELSE 0 END) as high_accuracy_count')
            )
            ->first();

        return view('reports.ai-insights', compact('predictions', 'suggestions', 'accuracyMetrics'));
    }

    public function export(Request $request)
    {
        $format = $request->get('format', 'pdf');
        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();
        $thisMonth = Carbon::now()->startOfMonth();

        // Get report data
        $todaySales = Sale::whereDate('created_at', $today)->where('status', 'completed')->sum('total_amount');
        $weekSales = Sale::where('created_at', '>=', $thisWeek)->where('status', 'completed')->sum('total_amount');
        $monthSales = Sale::where('created_at', '>=', $thisMonth)->where('status', 'completed')->sum('total_amount');
        $monthTransactions = Sale::where('created_at', '>=', $thisMonth)->where('status', 'completed')->count();

        $topProducts = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->where('sales.created_at', '>=', $thisMonth)
            ->where('sales.status', 'completed')
            ->select('products.name', DB::raw('SUM(sale_items.quantity) as total_sold'), DB::raw('SUM(sale_items.total_price) as total_revenue'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(10)
            ->get();

        switch ($format) {
            case 'excel':
                return $this->exportReportExcel($todaySales, $weekSales, $monthSales, $monthTransactions, $topProducts);
            case 'pdf':
            default:
                return $this->exportReportPDF($todaySales, $weekSales, $monthSales, $monthTransactions, $topProducts);
        }
    }

    private function exportReportPDF($todaySales, $weekSales, $monthSales, $monthTransactions, $topProducts)
    {
        $filename = 'report-' . date('Y-m-d') . '.html';
        
        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Sales Report</title><style>';
        $html .= 'body { font-family: Arial, sans-serif; margin: 20px; }';
        $html .= 'h1 { color: #333; border-bottom: 2px solid #333; padding-bottom: 10px; }';
        $html .= 'table { width: 100%; border-collapse: collapse; margin: 20px 0; }';
        $html .= 'th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }';
        $html .= 'th { background-color: #f4f4f4; font-weight: bold; }';
        $html .= '.summary { background: #f9f9f9; padding: 15px; margin: 20px 0; border-radius: 5px; }';
        $html .= '</style></head><body>';
        
        $html .= '<h1>Business Report - ' . date('F d, Y') . '</h1>';
        
        $html .= '<div class="summary">';
        $html .= '<h2>Summary</h2>';
        $html .= '<p><strong>Today\'s Sales:</strong> $' . number_format($todaySales, 2) . '</p>';
        $html .= '<p><strong>This Week:</strong> $' . number_format($weekSales, 2) . '</p>';
        $html .= '<p><strong>This Month:</strong> $' . number_format($monthSales, 2) . '</p>';
        $html .= '<p><strong>Transactions:</strong> ' . number_format($monthTransactions) . '</p>';
        $html .= '</div>';
        
        $html .= '<h2>Top Products</h2>';
        $html .= '<table><thead><tr><th>Product</th><th>Units Sold</th><th>Revenue</th></tr></thead><tbody>';
        foreach ($topProducts as $product) {
            $html .= '<tr>';
            $html .= '<td>' . htmlspecialchars($product->name) . '</td>';
            $html .= '<td>' . number_format($product->total_sold) . '</td>';
            $html .= '<td>$' . number_format($product->total_revenue, 2) . '</td>';
            $html .= '</tr>';
        }
        $html .= '</tbody></table>';
        
        $html .= '</body></html>';
        
        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    private function exportReportExcel($todaySales, $weekSales, $monthSales, $monthTransactions, $topProducts)
    {
        $filename = 'report-' . date('Y-m-d') . '.xls';
        
        $html = '<?xml version="1.0"?>';
        $html .= '<?mso-application progid="Excel.Sheet"?>';
        $html .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"';
        $html .= ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">';
        $html .= '<Styles>';
        $html .= '<Style ss:ID="header"><Font ss:Bold="1" ss:Size="12"/><Interior ss:Color="#4472C4" ss:Pattern="Solid"/><Font ss:Color="#FFFFFF"/></Style>';
        $html .= '<Style ss:ID="title"><Font ss:Bold="1" ss:Size="16"/></Style>';
        $html .= '<Style ss:ID="currency"><NumberFormat ss:Format="$#,##0.00"/></Style>';
        $html .= '</Styles>';
        $html .= '<Worksheet ss:Name="Business Report">';
        $html .= '<Table>';
        $html .= '<Column ss:Width="200"/>';
        $html .= '<Column ss:Width="120"/>';
        $html .= '<Column ss:Width="120"/>';
        
        // Title
        $html .= '<Row><Cell ss:StyleID="title"><Data ss:Type="String">Business Report - ' . date('F d, Y') . '</Data></Cell></Row>';
        $html .= '<Row></Row>';
        
        // Summary Section
        $html .= '<Row><Cell ss:StyleID="title"><Data ss:Type="String">Summary</Data></Cell></Row>';
        $html .= '<Row><Cell ss:StyleID="header"><Data ss:Type="String">Metric</Data></Cell><Cell ss:StyleID="header"><Data ss:Type="String">Value</Data></Cell></Row>';
        $html .= '<Row><Cell><Data ss:Type="String">Today\'s Sales</Data></Cell><Cell ss:StyleID="currency"><Data ss:Type="Number">' . $todaySales . '</Data></Cell></Row>';
        $html .= '<Row><Cell><Data ss:Type="String">This Week</Data></Cell><Cell ss:StyleID="currency"><Data ss:Type="Number">' . $weekSales . '</Data></Cell></Row>';
        $html .= '<Row><Cell><Data ss:Type="String">This Month</Data></Cell><Cell ss:StyleID="currency"><Data ss:Type="Number">' . $monthSales . '</Data></Cell></Row>';
        $html .= '<Row><Cell><Data ss:Type="String">Total Transactions</Data></Cell><Cell><Data ss:Type="Number">' . $monthTransactions . '</Data></Cell></Row>';
        $html .= '<Row></Row>';
        
        // Top Products
        $html .= '<Row><Cell ss:StyleID="title"><Data ss:Type="String">Top Products</Data></Cell></Row>';
        $html .= '<Row>';
        $html .= '<Cell ss:StyleID="header"><Data ss:Type="String">Product</Data></Cell>';
        $html .= '<Cell ss:StyleID="header"><Data ss:Type="String">Units Sold</Data></Cell>';
        $html .= '<Cell ss:StyleID="header"><Data ss:Type="String">Revenue</Data></Cell>';
        $html .= '</Row>';
        
        foreach ($topProducts as $product) {
            $html .= '<Row>';
            $html .= '<Cell><Data ss:Type="String">' . htmlspecialchars($product->name) . '</Data></Cell>';
            $html .= '<Cell><Data ss:Type="Number">' . $product->total_sold . '</Data></Cell>';
            $html .= '<Cell ss:StyleID="currency"><Data ss:Type="Number">' . $product->total_revenue . '</Data></Cell>';
            $html .= '</Row>';
        }
        
        $html .= '</Table></Worksheet></Workbook>';
        
        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function exportSales(Request $request)
    {
        $format = $request->get('format', 'pdf');
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', Carbon::now()->toDateString());

        $sales = Sale::with(['customer', 'saleItems.product'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalSales = $sales->sum('total_amount');
        $totalTransactions = $sales->count();
        $averageTransaction = $totalTransactions > 0 ? $totalSales / $totalTransactions : 0;

        if ($format === 'excel') {
            return $this->exportSalesExcel($sales, $totalSales, $totalTransactions, $averageTransaction, $startDate, $endDate);
        } else {
            return $this->exportSalesPDF($sales, $totalSales, $totalTransactions, $averageTransaction, $startDate, $endDate);
        }
    }

    private function exportSalesPDF($sales, $totalSales, $totalTransactions, $averageTransaction, $startDate, $endDate)
    {
        $filename = 'sales-report-' . $startDate . '-to-' . $endDate . '.html';
        
        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Sales Report</title><style>';
        $html .= 'body { font-family: Arial, sans-serif; margin: 20px; }';
        $html .= 'h1 { color: #333; border-bottom: 2px solid #333; padding-bottom: 10px; }';
        $html .= 'table { width: 100%; border-collapse: collapse; margin: 20px 0; }';
        $html .= 'th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }';
        $html .= 'th { background-color: #f4f4f4; font-weight: bold; }';
        $html .= '.summary { background: #f9f9f9; padding: 15px; margin: 20px 0; border-radius: 5px; }';
        $html .= '</style></head><body>';
        
        $html .= '<h1>Sales Report</h1>';
        $html .= '<p><strong>Period:</strong> ' . date('M d, Y', strtotime($startDate)) . ' to ' . date('M d, Y', strtotime($endDate)) . '</p>';
        
        $html .= '<div class="summary">';
        $html .= '<h2>Summary</h2>';
        $html .= '<p><strong>Total Sales:</strong> $' . number_format($totalSales, 2) . '</p>';
        $html .= '<p><strong>Total Transactions:</strong> ' . number_format($totalTransactions) . '</p>';
        $html .= '<p><strong>Average Transaction:</strong> $' . number_format($averageTransaction, 2) . '</p>';
        $html .= '</div>';
        
        $html .= '<h2>Transactions</h2>';
        $html .= '<table><thead><tr><th>Date</th><th>Transaction ID</th><th>Customer</th><th>Items</th><th>Amount</th></tr></thead><tbody>';
        foreach ($sales as $sale) {
            $html .= '<tr>';
            $html .= '<td>' . $sale->created_at->format('M d, Y H:i') . '</td>';
            $html .= '<td>' . htmlspecialchars($sale->transaction_id) . '</td>';
            $html .= '<td>' . ($sale->customer ? htmlspecialchars($sale->customer->name) : 'Walk-in') . '</td>';
            $html .= '<td>' . $sale->saleItems->count() . '</td>';
            $html .= '<td>$' . number_format($sale->total_amount, 2) . '</td>';
            $html .= '</tr>';
        }
        $html .= '</tbody></table>';
        
        $html .= '</body></html>';
        
        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    private function exportSalesExcel($sales, $totalSales, $totalTransactions, $averageTransaction, $startDate, $endDate)
    {
        $filename = 'sales-report-' . $startDate . '-to-' . $endDate . '.xls';
        
        $html = '<?xml version="1.0"?>';
        $html .= '<?mso-application progid="Excel.Sheet"?>';
        $html .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"';
        $html .= ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">';
        $html .= '<Styles>';
        $html .= '<Style ss:ID="header"><Font ss:Bold="1" ss:Size="12"/><Interior ss:Color="#4472C4" ss:Pattern="Solid"/><Font ss:Color="#FFFFFF"/></Style>';
        $html .= '<Style ss:ID="title"><Font ss:Bold="1" ss:Size="16"/></Style>';
        $html .= '<Style ss:ID="currency"><NumberFormat ss:Format="$#,##0.00"/></Style>';
        $html .= '</Styles>';
        $html .= '<Worksheet ss:Name="Sales Report">';
        $html .= '<Table>';
        $html .= '<Column ss:Width="150"/>';
        $html .= '<Column ss:Width="120"/>';
        $html .= '<Column ss:Width="150"/>';
        $html .= '<Column ss:Width="80"/>';
        $html .= '<Column ss:Width="100"/>';
        
        // Title
        $html .= '<Row><Cell ss:StyleID="title"><Data ss:Type="String">Sales Report - October 17, 2025</Data></Cell></Row>';
        $html .= '<Row></Row>';
        
        // Summary Section
        $html .= '<Row><Cell ss:StyleID="header"><Data ss:Type="String">Metric</Data></Cell><Cell ss:StyleID="header"><Data ss:Type="String">Value</Data></Cell></Row>';
        $html .= '<Row><Cell><Data ss:Type="String">Today\'s Sales</Data></Cell><Cell ss:StyleID="currency"><Data ss:Type="Number">' . $totalSales . '</Data></Cell></Row>';
        $html .= '<Row><Cell><Data ss:Type="String">This Month</Data></Cell><Cell ss:StyleID="currency"><Data ss:Type="Number">' . $totalSales . '</Data></Cell></Row>';
        $html .= '<Row><Cell><Data ss:Type="String">Total Transactions</Data></Cell><Cell><Data ss:Type="Number">' . $totalTransactions . '</Data></Cell></Row>';
        $html .= '<Row></Row>';
        
        // Recent Transactions
        $html .= '<Row><Cell ss:StyleID="title"><Data ss:Type="String">Recent Transactions</Data></Cell></Row>';
        $html .= '<Row>';
        $html .= '<Cell ss:StyleID="header"><Data ss:Type="String">Date</Data></Cell>';
        $html .= '<Cell ss:StyleID="header"><Data ss:Type="String">Transaction ID</Data></Cell>';
        $html .= '<Cell ss:StyleID="header"><Data ss:Type="String">Customer</Data></Cell>';
        $html .= '<Cell ss:StyleID="header"><Data ss:Type="String">Items</Data></Cell>';
        $html .= '<Cell ss:StyleID="header"><Data ss:Type="String">Amount</Data></Cell>';
        $html .= '</Row>';
        
        foreach ($sales as $sale) {
            $html .= '<Row>';
            $html .= '<Cell><Data ss:Type="String">' . $sale->created_at->format('Y-m-d') . '</Data></Cell>';
            $html .= '<Cell><Data ss:Type="String">' . htmlspecialchars($sale->transaction_id) . '</Data></Cell>';
            $html .= '<Cell><Data ss:Type="String">' . ($sale->customer ? htmlspecialchars($sale->customer->name) : 'Walk-in') . '</Data></Cell>';
            $html .= '<Cell><Data ss:Type="Number">' . $sale->saleItems->count() . '</Data></Cell>';
            $html .= '<Cell ss:StyleID="currency"><Data ss:Type="Number">' . $sale->total_amount . '</Data></Cell>';
            $html .= '</Row>';
        }
        
        $html .= '</Table></Worksheet></Workbook>';
        
        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function exportInventory(Request $request)
    {
        $format = $request->get('format', 'pdf');
        $filter = $request->get('filter', 'all'); // all, low_stock, out_of_stock

        $query = Product::with('category')->where('is_active', true);

        switch ($filter) {
            case 'low_stock':
                $query->whereRaw('stock_quantity <= min_stock_level')->where('stock_quantity', '>', 0);
                break;
            case 'out_of_stock':
                $query->where('stock_quantity', 0);
                break;
            case 'all':
            default:
                // No additional filter
                break;
        }

        $products = $query->orderBy('name')->get();
        $totalValue = $products->sum(function ($product) {
            return $product->stock_quantity * $product->cost;
        });

        if ($format === 'excel') {
            return $this->exportInventoryExcel($products, $totalValue, $filter);
        } else {
            return $this->exportInventoryPDF($products, $totalValue, $filter);
        }
    }

    private function exportInventoryPDF($products, $totalValue, $filter)
    {
        $filterName = ucwords(str_replace('_', ' ', $filter));
        $filename = 'inventory-report-' . $filter . '-' . date('Y-m-d') . '.html';
        
        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Inventory Report</title><style>';
        $html .= 'body { font-family: Arial, sans-serif; margin: 20px; }';
        $html .= 'h1 { color: #333; border-bottom: 2px solid #333; padding-bottom: 10px; }';
        $html .= 'table { width: 100%; border-collapse: collapse; margin: 20px 0; }';
        $html .= 'th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }';
        $html .= 'th { background-color: #f4f4f4; font-weight: bold; }';
        $html .= '.summary { background: #f9f9f9; padding: 15px; margin: 20px 0; border-radius: 5px; }';
        $html .= '.low-stock { background-color: #fff3cd; }';
        $html .= '.out-of-stock { background-color: #f8d7da; }';
        $html .= '</style></head><body>';
        
        $html .= '<h1>Inventory Report - ' . $filterName . '</h1>';
        $html .= '<p><strong>Generated:</strong> ' . date('F d, Y H:i') . '</p>';
        
        $html .= '<div class="summary">';
        $html .= '<h2>Summary</h2>';
        $html .= '<p><strong>Total Products:</strong> ' . number_format($products->count()) . '</p>';
        $html .= '<p><strong>Total Inventory Value:</strong> $' . number_format($totalValue, 2) . '</p>';
        $html .= '</div>';
        
        $html .= '<h2>Products</h2>';
        $html .= '<table><thead><tr><th>Product</th><th>SKU</th><th>Category</th><th>Stock</th><th>Min Level</th><th>Cost</th><th>Price</th><th>Value</th></tr></thead><tbody>';
        foreach ($products as $product) {
            $rowClass = '';
            if ($product->stock_quantity == 0) {
                $rowClass = 'out-of-stock';
            } elseif ($product->stock_quantity <= $product->min_stock_level) {
                $rowClass = 'low-stock';
            }
            
            $html .= '<tr class="' . $rowClass . '">';
            $html .= '<td>' . htmlspecialchars($product->name) . '</td>';
            $html .= '<td>' . htmlspecialchars($product->sku) . '</td>';
            $html .= '<td>' . ($product->category ? htmlspecialchars($product->category->name) : 'N/A') . '</td>';
            $html .= '<td>' . number_format($product->stock_quantity) . '</td>';
            $html .= '<td>' . number_format($product->min_stock_level) . '</td>';
            $html .= '<td>$' . number_format($product->cost, 2) . '</td>';
            $html .= '<td>$' . number_format($product->price, 2) . '</td>';
            $html .= '<td>$' . number_format($product->stock_quantity * $product->cost, 2) . '</td>';
            $html .= '</tr>';
        }
        $html .= '</tbody></table>';
        
        $html .= '</body></html>';
        
        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    private function exportInventoryExcel($products, $totalValue, $filter)
    {
        $filterName = ucwords(str_replace('_', ' ', $filter));
        $filename = 'inventory-report-' . $filter . '-' . date('Y-m-d') . '.xls';
        
        $html = '<?xml version="1.0"?>';
        $html .= '<?mso-application progid="Excel.Sheet"?>';
        $html .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"';
        $html .= ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">';
        $html .= '<Styles>';
        $html .= '<Style ss:ID="header"><Font ss:Bold="1" ss:Size="12"/><Interior ss:Color="#4472C4" ss:Pattern="Solid"/><Font ss:Color="#FFFFFF"/></Style>';
        $html .= '<Style ss:ID="title"><Font ss:Bold="1" ss:Size="16"/></Style>';
        $html .= '<Style ss:ID="currency"><NumberFormat ss:Format="$#,##0.00"/></Style>';
        $html .= '<Style ss:ID="lowstock"><Interior ss:Color="#FFF3CD" ss:Pattern="Solid"/></Style>';
        $html .= '<Style ss:ID="outofstock"><Interior ss:Color="#F8D7DA" ss:Pattern="Solid"/></Style>';
        $html .= '</Styles>';
        $html .= '<Worksheet ss:Name="Inventory Report">';
        $html .= '<Table>';
        $html .= '<Column ss:Width="180"/>';
        $html .= '<Column ss:Width="100"/>';
        $html .= '<Column ss:Width="120"/>';
        $html .= '<Column ss:Width="80"/>';
        $html .= '<Column ss:Width="80"/>';
        $html .= '<Column ss:Width="80"/>';
        $html .= '<Column ss:Width="80"/>';
        $html .= '<Column ss:Width="100"/>';
        $html .= '<Column ss:Width="100"/>';
        
        // Title
        $html .= '<Row><Cell ss:StyleID="title"><Data ss:Type="String">Inventory Report - ' . $filterName . '</Data></Cell></Row>';
        $html .= '<Row><Cell><Data ss:Type="String">Generated: ' . date('F d, Y H:i') . '</Data></Cell></Row>';
        $html .= '<Row></Row>';
        
        // Summary Section
        $html .= '<Row><Cell ss:StyleID="title"><Data ss:Type="String">Summary</Data></Cell></Row>';
        $html .= '<Row><Cell ss:StyleID="header"><Data ss:Type="String">Metric</Data></Cell><Cell ss:StyleID="header"><Data ss:Type="String">Value</Data></Cell></Row>';
        $html .= '<Row><Cell><Data ss:Type="String">Total Products</Data></Cell><Cell><Data ss:Type="Number">' . $products->count() . '</Data></Cell></Row>';
        $html .= '<Row><Cell><Data ss:Type="String">Total Inventory Value</Data></Cell><Cell ss:StyleID="currency"><Data ss:Type="Number">' . $totalValue . '</Data></Cell></Row>';
        $html .= '<Row></Row>';
        
        // Products Table
        $html .= '<Row><Cell ss:StyleID="title"><Data ss:Type="String">Products</Data></Cell></Row>';
        $html .= '<Row>';
        $html .= '<Cell ss:StyleID="header"><Data ss:Type="String">Product</Data></Cell>';
        $html .= '<Cell ss:StyleID="header"><Data ss:Type="String">SKU</Data></Cell>';
        $html .= '<Cell ss:StyleID="header"><Data ss:Type="String">Category</Data></Cell>';
        $html .= '<Cell ss:StyleID="header"><Data ss:Type="String">Stock</Data></Cell>';
        $html .= '<Cell ss:StyleID="header"><Data ss:Type="String">Min Level</Data></Cell>';
        $html .= '<Cell ss:StyleID="header"><Data ss:Type="String">Cost</Data></Cell>';
        $html .= '<Cell ss:StyleID="header"><Data ss:Type="String">Price</Data></Cell>';
        $html .= '<Cell ss:StyleID="header"><Data ss:Type="String">Value</Data></Cell>';
        $html .= '<Cell ss:StyleID="header"><Data ss:Type="String">Status</Data></Cell>';
        $html .= '</Row>';
        
        foreach ($products as $product) {
            $status = 'OK';
            $styleID = '';
            if ($product->stock_quantity == 0) {
                $status = 'Out of Stock';
                $styleID = 'outofstock';
            } elseif ($product->stock_quantity <= $product->min_stock_level) {
                $status = 'Low Stock';
                $styleID = 'lowstock';
            }
            
            $html .= '<Row>';
            $html .= '<Cell' . ($styleID ? ' ss:StyleID="' . $styleID . '"' : '') . '><Data ss:Type="String">' . htmlspecialchars($product->name) . '</Data></Cell>';
            $html .= '<Cell' . ($styleID ? ' ss:StyleID="' . $styleID . '"' : '') . '><Data ss:Type="String">' . htmlspecialchars($product->sku) . '</Data></Cell>';
            $html .= '<Cell' . ($styleID ? ' ss:StyleID="' . $styleID . '"' : '') . '><Data ss:Type="String">' . ($product->category ? htmlspecialchars($product->category->name) : 'N/A') . '</Data></Cell>';
            $html .= '<Cell' . ($styleID ? ' ss:StyleID="' . $styleID . '"' : '') . '><Data ss:Type="Number">' . $product->stock_quantity . '</Data></Cell>';
            $html .= '<Cell' . ($styleID ? ' ss:StyleID="' . $styleID . '"' : '') . '><Data ss:Type="Number">' . $product->min_stock_level . '</Data></Cell>';
            $html .= '<Cell ss:StyleID="currency"><Data ss:Type="Number">' . $product->cost . '</Data></Cell>';
            $html .= '<Cell ss:StyleID="currency"><Data ss:Type="Number">' . $product->price . '</Data></Cell>';
            $html .= '<Cell ss:StyleID="currency"><Data ss:Type="Number">' . ($product->stock_quantity * $product->cost) . '</Data></Cell>';
            $html .= '<Cell' . ($styleID ? ' ss:StyleID="' . $styleID . '"' : '') . '><Data ss:Type="String">' . $status . '</Data></Cell>';
            $html .= '</Row>';
        }
        
        $html .= '</Table></Worksheet></Workbook>';
        
        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    private function analyzeProductPerformance($topProducts, $monthSales)
    {
        $analysis = [
            'insights' => [],
            'recommendations' => [],
            'trends' => []
        ];

        if ($topProducts->count() > 0) {
            $topProduct = $topProducts->first();
            $topProductRevenue = $topProduct->total_revenue;
            $topProductPercentage = $monthSales > 0 ? ($topProductRevenue / $monthSales) * 100 : 0;

            // Generate insights
            $analysis['insights'][] = "Top product '{$topProduct->name}' contributes " . number_format($topProductPercentage, 1) . "% of total revenue";
            
            if ($topProductPercentage > 30) {
                $analysis['insights'][] = "High dependency on single product - consider diversifying offerings";
                $analysis['recommendations'][] = "Promote complementary products to reduce revenue concentration";
            }

            // Analyze product distribution
            $avgRevenue = $topProducts->avg('total_revenue');
            $lowPerformers = $topProducts->filter(function($product) use ($avgRevenue) {
                return $product->total_revenue < ($avgRevenue * 0.5);
            });

            if ($lowPerformers->count() > 0) {
                $analysis['recommendations'][] = "Review pricing or marketing for " . $lowPerformers->count() . " underperforming products";
            }

            // Trend analysis
            if ($topProducts->count() >= 3) {
                $top3Revenue = $topProducts->take(3)->sum('total_revenue');
                $top3Percentage = $monthSales > 0 ? ($top3Revenue / $monthSales) * 100 : 0;
                $analysis['trends'][] = "Top 3 products generate " . number_format($top3Percentage, 1) . "% of revenue";
            }

            // Stock recommendations
            $analysis['recommendations'][] = "Ensure adequate stock levels for top 5 products to prevent stockouts";
            $analysis['recommendations'][] = "Consider bundle deals featuring top products with slower-moving items";
        } else {
            $analysis['insights'][] = "No sales data available for analysis";
        }

        return $analysis;
    }

    private function analyzeFinancialTrends($todaySales, $weekSales, $monthSales, $monthTransactions)
    {
        $analysis = [
            'health_score' => 0,
            'insights' => [],
            'recommendations' => [],
            'alerts' => []
        ];

        // Calculate daily average
        $daysInMonth = Carbon::now()->day;
        $dailyAverage = $daysInMonth > 0 ? $monthSales / $daysInMonth : 0;
        $avgTransaction = $monthTransactions > 0 ? $monthSales / $monthTransactions : 0;

        // Today's performance vs average
        if ($dailyAverage > 0) {
            $todayVsAvg = (($todaySales - $dailyAverage) / $dailyAverage) * 100;
            
            if ($todayVsAvg > 20) {
                $analysis['insights'][] = "Excellent! Today's sales are " . number_format(abs($todayVsAvg), 1) . "% above daily average";
                $analysis['health_score'] += 30;
            } elseif ($todayVsAvg > 0) {
                $analysis['insights'][] = "Today's sales are " . number_format($todayVsAvg, 1) . "% above average";
                $analysis['health_score'] += 20;
            } elseif ($todayVsAvg > -20) {
                $analysis['insights'][] = "Today's sales are " . number_format(abs($todayVsAvg), 1) . "% below average";
                $analysis['health_score'] += 10;
            } else {
                $analysis['alerts'][] = "Today's sales are significantly below average (" . number_format(abs($todayVsAvg), 1) . "%)";
                $analysis['recommendations'][] = "Consider running promotions or special offers today";
            }
        }

        // Weekly trend
        $weeklyAverage = $weekSales / 7;
        if ($weeklyAverage > $dailyAverage) {
            $analysis['insights'][] = "This week is performing " . number_format((($weeklyAverage - $dailyAverage) / $dailyAverage) * 100, 1) . "% better than monthly average";
            $analysis['health_score'] += 25;
        }

        // Transaction value analysis
        if ($avgTransaction > 0) {
            $analysis['insights'][] = "Average transaction value: $" . number_format($avgTransaction, 2);
            
            if ($avgTransaction < 20) {
                $analysis['recommendations'][] = "Implement upselling strategies to increase average transaction value";
                $analysis['recommendations'][] = "Train staff on suggesting add-ons and complementary products";
            } elseif ($avgTransaction > 50) {
                $analysis['insights'][] = "Strong average transaction value indicates effective upselling";
                $analysis['health_score'] += 25;
            }
        }

        // Monthly projection
        $daysRemaining = Carbon::now()->daysInMonth - $daysInMonth;
        $projectedMonthSales = $monthSales + ($dailyAverage * $daysRemaining);
        $analysis['insights'][] = "Projected month-end revenue: $" . number_format($projectedMonthSales, 2);

        // Revenue growth recommendations
        if ($monthSales < 5000) {
            $analysis['recommendations'][] = "Focus on customer acquisition and retention programs";
            $analysis['recommendations'][] = "Analyze peak hours and optimize staffing accordingly";
        }

        $analysis['recommendations'][] = "Review and adjust pricing strategy based on market conditions";
        $analysis['recommendations'][] = "Monitor competitor pricing and promotional activities";

        // Normalize health score
        $analysis['health_score'] = min(100, $analysis['health_score']);

        return $analysis;
    }

    public function products()
    {
        $thisMonth = Carbon::now()->startOfMonth();

        // Get top products
        $topProducts = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->where('sales.created_at', '>=', $thisMonth)
            ->where('sales.status', 'completed')
            ->select(
                'products.id',
                'products.name',
                'products.sku',
                'products.price',
                DB::raw('SUM(sale_items.quantity) as total_sold'),
                DB::raw('SUM(sale_items.total_price) as total_revenue'),
                DB::raw('AVG(sale_items.unit_price) as avg_price')
            )
            ->groupBy('products.id', 'products.name', 'products.sku', 'products.price')
            ->orderBy('total_sold', 'desc')
            ->get();

        $monthSales = Sale::where('created_at', '>=', $thisMonth)
            ->where('status', 'completed')
            ->sum('total_amount');

        // AI Analysis
        $productPerformance = $this->analyzeProductPerformance($topProducts, $monthSales);

        // Category breakdown
        $categoryBreakdown = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('sales.created_at', '>=', $thisMonth)
            ->where('sales.status', 'completed')
            ->select(
                'categories.name as category_name',
                DB::raw('SUM(sale_items.quantity) as total_sold'),
                DB::raw('SUM(sale_items.total_price) as total_revenue')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('total_revenue', 'desc')
            ->get();

        return view('reports.products', compact('topProducts', 'productPerformance', 'categoryBreakdown', 'monthSales'));
    }

    public function financial()
    {
        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();
        $thisMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();

        // Current period metrics
        $todaySales = Sale::whereDate('created_at', $today)->where('status', 'completed')->sum('total_amount');
        $weekSales = Sale::where('created_at', '>=', $thisWeek)->where('status', 'completed')->sum('total_amount');
        $monthSales = Sale::where('created_at', '>=', $thisMonth)->where('status', 'completed')->sum('total_amount');
        $monthTransactions = Sale::where('created_at', '>=', $thisMonth)->where('status', 'completed')->count();

        // Last month comparison
        $lastMonthSales = Sale::whereBetween('created_at', [$lastMonth, $lastMonthEnd])
            ->where('status', 'completed')
            ->sum('total_amount');

        $growthRate = $lastMonthSales > 0 ? (($monthSales - $lastMonthSales) / $lastMonthSales) * 100 : 0;

        // Daily breakdown for chart
        $dailySales = Sale::where('created_at', '>=', $thisMonth)
            ->where('status', 'completed')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as revenue'),
                DB::raw('COUNT(*) as transactions')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Payment method breakdown
        $paymentMethods = Sale::where('created_at', '>=', $thisMonth)
            ->where('status', 'completed')
            ->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(total_amount) as total'))
            ->groupBy('payment_method')
            ->get();

        // AI Analysis
        $financialAnalysis = $this->analyzeFinancialTrends($todaySales, $weekSales, $monthSales, $monthTransactions);

        return view('reports.financial', compact(
            'todaySales', 'weekSales', 'monthSales', 'monthTransactions',
            'lastMonthSales', 'growthRate', 'dailySales', 'paymentMethods', 'financialAnalysis'
        ));
    }
}
