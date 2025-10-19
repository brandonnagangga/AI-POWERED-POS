<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\InventoryLog;
use App\Services\AIPredictionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    protected $aiPredictionService;

    public function __construct(AIPredictionService $aiPredictionService)
    {
        $this->aiPredictionService = $aiPredictionService;
    }

    public function index()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->orderBy('name')
            ->paginate(10);

        $allProducts = Product::where('is_active', true)->get();
        
        $lowStockProducts = $allProducts->filter(function ($product) {
            return $product->isLowStock();
        });

        $totalProducts = $allProducts->count();
        $totalValue = $allProducts->sum(function ($product) {
            return $product->stock_quantity * $product->cost;
        });

        return view('inventory.index', compact(
            'products',
            'lowStockProducts',
            'totalProducts',
            'totalValue'
        ));
    }

    public function lowStock()
    {
        $lowStockProducts = Product::with('category')
            ->where('is_active', true)
            ->whereRaw('stock_quantity <= min_stock_level')
            ->orderBy('stock_quantity', 'asc')
            ->get();

        return view('inventory.low-stock', compact('lowStockProducts'));
    }

    public function restock(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string|max:255'
        ]);

        $product = Product::findOrFail($request->product_id);

        DB::beginTransaction();
        try {
            InventoryLog::logInventoryChange(
                $product,
                'restock',
                $request->quantity,
                $request->reason ?? 'Manual restock',
                null
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Successfully restocked {$product->name}",
                'new_stock' => $product->fresh()->stock_quantity
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Failed to restock: ' . $e->getMessage()
            ], 500);
        }
    }

    public function aiSuggestions()
    {
        $suggestions = $this->aiPredictionService->getRestockSuggestions();
        $bestSellers = $this->aiPredictionService->getBestSellerPredictions();

        return view('inventory.ai-suggestions', compact('suggestions', 'bestSellers'));
    }
    
    public function edit(Product $product)
    {
        return view('inventory.edit', compact('product'));
    }
    
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock_level' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);
        
        $oldStock = $product->stock_quantity;
        $newStock = $request->stock_quantity;
        
        DB::beginTransaction();
        try {
            // Update product
            $product->update([
                'name' => $request->name,
                'stock_quantity' => $newStock,
                'min_stock_level' => $request->min_stock_level,
                'price' => $request->price,
            ]);
            
            // Log inventory change if stock changed
            if ($oldStock != $newStock) {
                $quantityChange = $newStock - $oldStock;
                $type = $quantityChange > 0 ? 'restock' : 'adjustment';
                $reason = $quantityChange > 0 
                    ? "Restocked {$product->name}: Added " . abs($quantityChange) . " units"
                    : "Stock adjustment for {$product->name}: Removed " . abs($quantityChange) . " units";
                
                InventoryLog::create([
                    'product_id' => $product->id,
                    'type' => $type,
                    'quantity_change' => $quantityChange,
                    'quantity_before' => $oldStock,
                    'quantity_after' => $newStock,
                    'reason' => $reason,
                ]);
            }
            
            DB::commit();
            
            return redirect()->route('inventory.index')
                ->with('success', " Successfully updated {$product->name}");
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Failed to update: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    public function getLowStockNotifications()
    {
        $lowStock = Product::where('is_active', true)
            ->whereColumn('stock_quantity', '<=', 'min_stock_level')
            ->orderBy('stock_quantity', 'asc')
            ->limit(10)
            ->get(['id', 'name', 'stock_quantity', 'min_stock_level']);
            
        return response()->json([
            'success' => true,
            'lowStock' => $lowStock,
            'count' => $lowStock->count()
        ]);
    }
}
