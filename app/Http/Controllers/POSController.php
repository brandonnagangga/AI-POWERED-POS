<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Customer;
use App\Models\InventoryLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->get();
            
        $categories = $products->groupBy('category.name');
        
        return view('pos.index', compact('products', 'categories'));
    }
    
    public function addItem(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);
        
        $product = Product::findOrFail($request->product_id);
        
        // Check stock availability
        if ($product->stock_quantity < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient stock available'
            ], 400);
        }
        
        // Get or create cart from session
        $cart = session()->get('pos_cart', []);
        
        $productId = $request->product_id;
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $request->quantity;
        } else {
            $cart[$productId] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $request->quantity,
                'total' => $product->price * $request->quantity
            ];
        }
        
        // Update total
        $cart[$productId]['total'] = $cart[$productId]['price'] * $cart[$productId]['quantity'];
        
        session()->put('pos_cart', $cart);
        
        return response()->json([
            'success' => true,
            'cart' => $cart,
            'cart_total' => collect($cart)->sum('total')
        ]);
    }
    
    public function removeItem(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);
        
        $cart = session()->get('pos_cart', []);
        
        if (isset($cart[$request->product_id])) {
            unset($cart[$request->product_id]);
            session()->put('pos_cart', $cart);
        }
        
        return response()->json([
            'success' => true,
            'cart' => $cart,
            'cart_total' => collect($cart)->sum('total')
        ]);
    }
    
    public function checkout(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,card,digital_wallet',
            'customer_id' => 'nullable|exists:customers,id',
            'discount_amount' => 'nullable|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100'
        ]);
        
        $cart = session()->get('pos_cart', []);
        
        if (empty($cart)) {
            return response()->json([
                'success' => false,
                'message' => 'Cart is empty'
            ], 400);
        }
        
        DB::beginTransaction();
        
        try {
            // Calculate totals
            $subtotal = collect($cart)->sum('total');
            $discountAmount = $request->discount_amount ?? 0;
            $taxRate = $request->tax_rate ?? 0;
            $taxAmount = ($subtotal - $discountAmount) * ($taxRate / 100);
            $totalAmount = $subtotal - $discountAmount + $taxAmount;
            
            // Create sale
            $sale = Sale::create([
                'transaction_id' => Sale::generateTransactionId(),
                'customer_id' => $request->customer_id,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'status' => 'completed',
                'completed_at' => now()
            ]);
            
            // Create sale items and update inventory
            foreach ($cart as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'total_price' => $item['total']
                ]);
                
                // Update product stock and log inventory change
                $product = Product::find($item['product_id']);
                InventoryLog::logInventoryChange(
                    $product,
                    'sale',
                    -$item['quantity'],
                    "Sale transaction: {$sale->transaction_id}",
                    $sale->id
                );
            }
            
            // Update customer stats if customer provided
            if ($request->customer_id) {
                $customer = Customer::find($request->customer_id);
                $customer->updateSpendingStats($totalAmount);
            }
            
            DB::commit();
            
            // Clear cart
            session()->forget('pos_cart');
            
            return response()->json([
                'success' => true,
                'sale_id' => $sale->id,
                'transaction_id' => $sale->transaction_id,
                'total_amount' => $totalAmount
            ]);
            
        } catch (\Exception $e) {
            DB::rollback();
            
            return response()->json([
                'success' => false,
                'message' => 'Transaction failed: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function getCart()
    {
        $cart = session()->get('pos_cart', []);
        
        return response()->json([
            'success' => true,
            'cart' => $cart,
            'cart_total' => collect($cart)->sum('total')
        ]);
    }
    
    public function receipt(Sale $sale)
    {
        $sale->load(['items.product', 'customer']);
        
        return view('pos.receipt', compact('sale'));
    }
}
