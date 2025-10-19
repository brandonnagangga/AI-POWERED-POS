@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center space-x-4">
            <a href="{{ route('products.index') }}" class="btn-secondary">
                <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Products
            </a>
            <h1 class="text-2xl font-semibold text-gray-900">{{ $product->name }}</h1>
        </div>
        <a href="{{ route('products.edit', $product) }}" class="btn-primary">
            <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            Edit Product
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Product Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Info -->
            <div class="card">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Product Information</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="aspect-square bg-gray-100 rounded-lg flex items-center justify-center">
                        @if($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover rounded-lg">
                        @else
                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        @endif
                    </div>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">SKU</label>
                            <p class="text-lg text-gray-900">{{ $product->sku }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Category</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-sm font-medium" 
                                  style="background-color: {{ $product->category->color }}20; color: {{ $product->category->color }}">
                                {{ $product->category->name }}
                            </span>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Description</label>
                            <p class="text-gray-900">{{ $product->description ?: 'No description available' }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Status</label>
                            @if($product->is_active)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Active
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    Inactive
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sales History -->
            <div class="card">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Recent Sales</h2>
                
                @if($product->saleItems->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Transaction</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($product->saleItems->take(10) as $saleItem)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $saleItem->sale->created_at->format('M j, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $saleItem->sale->transaction_id }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $saleItem->quantity }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        ${{ number_format($saleItem->total_price, 2) }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No sales recorded for this product yet.</p>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Pricing & Stock -->
            <div class="card">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Pricing & Stock</h3>
                
                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-500">Sale Price</span>
                        <span class="text-lg font-semibold text-green-600">${{ number_format($product->price, 2) }}</span>
                    </div>
                    
                    @if($product->cost)
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-500">Cost Price</span>
                        <span class="text-sm text-gray-900">${{ number_format($product->cost, 2) }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-500">Profit Margin</span>
                        <span class="text-sm text-gray-900">{{ number_format((($product->price - $product->cost) / $product->price) * 100, 1) }}%</span>
                    </div>
                    @endif
                    
                    <hr>
                    
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-500">Current Stock</span>
                        <span class="text-lg font-semibold {{ $product->isLowStock() ? 'text-red-600' : 'text-gray-900' }}">
                            {{ $product->stock_quantity }}
                        </span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-500">Min Stock Level</span>
                        <span class="text-sm text-gray-900">{{ $product->min_stock_level }}</span>
                    </div>
                    
                    @if($product->isLowStock())
                    <div class="bg-red-50 border border-red-200 rounded-md p-3">
                        <div class="flex">
                            <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">Low Stock Alert</h3>
                                <p class="text-sm text-red-700 mt-1">This product is running low on stock.</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Sales Stats -->
            <div class="card">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Sales Statistics</h3>
                
                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-500">Total Sold</span>
                        <span class="text-sm text-gray-900">{{ $product->total_sales }} units</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-500">Total Revenue</span>
                        <span class="text-sm text-gray-900">${{ number_format($product->revenue, 2) }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-500">Last Sale</span>
                        <span class="text-sm text-gray-900">
                            @if($product->saleItems->count() > 0)
                                {{ $product->saleItems->first()->sale->created_at->diffForHumans() }}
                            @else
                                Never
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h3>
                
                <div class="space-y-3">
                    <button onclick="openRestockModal()" class="w-full btn-primary">
                        <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Restock Item
                    </button>
                    
                    <a href="{{ route('products.edit', $product) }}" class="w-full btn-secondary block text-center">
                        <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit Product
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Restock Modal -->
<div id="restock-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Restock {{ $product->name }}</h3>
            <form action="{{ route('inventory.restock') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                
                <div class="mb-4">
                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">Quantity to Add</label>
                    <input type="number" id="quantity" name="quantity" min="1" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-4">
                    <label for="reason" class="block text-sm font-medium text-gray-700 mb-2">Reason (Optional)</label>
                    <input type="text" id="reason" name="reason" placeholder="e.g., Weekly delivery" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeRestockModal()" class="btn-secondary">Cancel</button>
                    <button type="submit" class="btn-primary">Restock</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openRestockModal() {
    document.getElementById('restock-modal').classList.remove('hidden');
}

function closeRestockModal() {
    document.getElementById('restock-modal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('restock-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeRestockModal();
    }
});
</script>
@endsection
