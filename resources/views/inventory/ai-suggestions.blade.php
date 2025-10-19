@extends('layouts.app')

@section('title', 'AI Inventory Suggestions')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">AI Inventory Suggestions</h1>
            <p class="text-gray-600 mt-1">Smart recommendations powered by sales predictions and inventory analysis</p>
        </div>
        <div class="flex items-center space-x-2">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                </svg>
                AI Powered
            </span>
            <button onclick="refreshSuggestions()" class="btn-secondary">
                <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Refresh
            </button>
        </div>
    </div>

    <!-- Today's Best Sellers Prediction -->
    <div class="card">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-medium text-gray-900">Today's Predicted Best Sellers</h2>
            <span class="text-sm text-gray-500">Based on AI analysis</span>
        </div>
        
        @if(count($bestSellers) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($bestSellers as $index => $prediction)
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-4 border border-blue-200">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-medium text-blue-600">#{{ $index + 1 }} Best Seller</span>
                        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">
                            {{ number_format($prediction['confidence_score'] * 100, 1) }}% confidence
                        </span>
                    </div>
                    <h3 class="font-medium text-gray-900 mb-1">{{ $prediction['product']['name'] }}</h3>
                    <p class="text-sm text-gray-600 mb-2">Predicted sales: <span class="font-semibold">{{ $prediction['predicted_sales'] }} units</span></p>
                    <p class="text-xs text-gray-500">Current stock: {{ $prediction['product']['stock_quantity'] }}</p>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                </svg>
                <p class="text-gray-500">No predictions available. AI is analyzing your data...</p>
            </div>
        @endif
    </div>

    <!-- Restock Suggestions -->
    <div class="card">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-medium text-gray-900">Smart Restock Suggestions</h2>
            <span class="text-sm text-gray-500">Based on predicted demand</span>
        </div>

        @if(count($suggestions) > 0)
            <div class="space-y-4">
                @foreach($suggestions as $suggestion)
                <div class="border rounded-lg p-4 {{ $suggestion['urgency'] === 'high' ? 'border-red-200 bg-red-50' : ($suggestion['urgency'] === 'medium' ? 'border-yellow-200 bg-yellow-50' : 'border-gray-200 bg-gray-50') }}">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0">
                                    @if($suggestion['product']->image_url)
                                        <img class="h-12 w-12 rounded-lg object-cover" src="{{ $suggestion['product']->image_url }}" alt="{{ $suggestion['product']->name }}">
                                    @else
                                        <div class="h-12 w-12 rounded-lg bg-gray-200 flex items-center justify-center">
                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-lg font-medium text-gray-900">{{ $suggestion['product']->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $suggestion['product']->category->name ?? 'Uncategorized' }}</p>
                                </div>
                            </div>
                            
                            <div class="mt-3 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                <div>
                                    <p class="text-gray-500">Current Stock</p>
                                    <p class="font-semibold {{ $suggestion['current_stock'] <= $suggestion['product']->min_stock_level ? 'text-red-600' : 'text-gray-900' }}">
                                        {{ $suggestion['current_stock'] }} units
                                    </p>
                                </div>
                                <div>
                                    <p class="text-gray-500">Weekly Prediction</p>
                                    <p class="font-semibold text-gray-900">{{ $suggestion['predicted_weekly_sales'] }} units</p>
                                </div>
                                <div>
                                    <p class="text-gray-500">Days Until Stockout</p>
                                    <p class="font-semibold {{ $suggestion['days_until_stockout'] <= 3 ? 'text-red-600' : ($suggestion['days_until_stockout'] <= 7 ? 'text-yellow-600' : 'text-green-600') }}">
                                        {{ $suggestion['days_until_stockout'] }} days
                                    </p>
                                </div>
                                <div>
                                    <p class="text-gray-500">Suggested Quantity</p>
                                    <p class="font-semibold text-blue-600">{{ $suggestion['suggested_quantity'] }} units</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex flex-col items-end space-y-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $suggestion['urgency'] === 'high' ? 'bg-red-100 text-red-800' : ($suggestion['urgency'] === 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                {{ ucfirst($suggestion['urgency']) }} Priority
                            </span>
                            
                            <button onclick="quickRestock({{ $suggestion['product']->id }}, '{{ $suggestion['product']->name }}', {{ $suggestion['suggested_quantity'] }})" 
                                    class="btn-primary text-sm">
                                Quick Restock
                            </button>
                        </div>
                    </div>
                    
                    <!-- Progress Bar -->
                    <div class="mt-4">
                        <div class="flex justify-between text-xs text-gray-500 mb-1">
                            <span>Stock Level</span>
                            <span>{{ number_format($suggestion['stock_ratio'] * 100, 1) }}% of weekly demand</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="h-2 rounded-full {{ $suggestion['stock_ratio'] < 0.5 ? 'bg-red-500' : ($suggestion['stock_ratio'] < 1.0 ? 'bg-yellow-500' : 'bg-green-500') }}" 
                                 style="width: {{ min(100, $suggestion['stock_ratio'] * 100) }}%"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <svg class="w-12 h-12 mx-auto text-green-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-gray-500">Great! No urgent restock suggestions at the moment.</p>
                <p class="text-sm text-gray-400 mt-1">Your inventory levels look healthy based on AI predictions.</p>
            </div>
        @endif
    </div>

    <!-- AI Insights -->
    <div class="card">
        <h2 class="text-lg font-medium text-gray-900 mb-4">AI Insights & Recommendations</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                <div class="flex items-center mb-2">
                    <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <h3 class="font-medium text-blue-900">Demand Trends</h3>
                </div>
                <p class="text-sm text-blue-700">Coffee sales are expected to increase by 15% this week due to cooler weather patterns.</p>
            </div>
            
            <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                <div class="flex items-center mb-2">
                    <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                    <h3 class="font-medium text-green-900">Cost Optimization</h3>
                </div>
                <p class="text-sm text-green-700">Optimal restock timing could save up to $150 in carrying costs this month.</p>
            </div>
            
            <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                <div class="flex items-center mb-2">
                    <svg class="w-5 h-5 text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    <h3 class="font-medium text-yellow-900">Seasonal Alert</h3>
                </div>
                <p class="text-sm text-yellow-700">Prepare for increased dessert demand as we approach the holiday season.</p>
            </div>
            
            <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                <div class="flex items-center mb-2">
                    <svg class="w-5 h-5 text-purple-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                    <h3 class="font-medium text-purple-900">Smart Ordering</h3>
                </div>
                <p class="text-sm text-purple-700">AI suggests consolidating orders on Tuesdays for better supplier discounts.</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Restock Modal -->
<div id="quick-restock-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Restock</h3>
            <form id="quick-restock-form">
                <input type="hidden" id="quick-restock-product-id">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Product: <span id="quick-restock-product-name" class="font-semibold"></span></label>
                </div>
                <div class="mb-4">
                    <label for="quick-restock-quantity" class="block text-sm font-medium text-gray-700 mb-2">Suggested Quantity</label>
                    <input type="number" id="quick-restock-quantity" min="1" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-500 mt-1">AI recommended amount based on demand predictions</p>
                </div>
                <div class="mb-4">
                    <label for="quick-restock-reason" class="block text-sm font-medium text-gray-700 mb-2">Reason</label>
                    <input type="text" id="quick-restock-reason" value="AI-suggested restock" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeQuickRestockModal()" class="btn-secondary">Cancel</button>
                    <button type="submit" class="btn-primary">Restock Now</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function quickRestock(productId, productName, suggestedQuantity) {
    document.getElementById('quick-restock-product-id').value = productId;
    document.getElementById('quick-restock-product-name').textContent = productName;
    document.getElementById('quick-restock-quantity').value = suggestedQuantity;
    document.getElementById('quick-restock-modal').classList.remove('hidden');
}

function closeQuickRestockModal() {
    document.getElementById('quick-restock-modal').classList.add('hidden');
    document.getElementById('quick-restock-form').reset();
}

function refreshSuggestions() {
    // Show loading state
    const button = event.target.closest('button');
    const originalText = button.innerHTML;
    button.innerHTML = '<svg class="w-4 h-4 mr-2 inline animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>Refreshing...';
    button.disabled = true;
    
    // Simulate refresh (in real app, this would make an API call)
    setTimeout(() => {
        location.reload();
    }, 1500);
}

document.getElementById('quick-restock-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const productId = document.getElementById('quick-restock-product-id').value;
    const quantity = document.getElementById('quick-restock-quantity').value;
    const reason = document.getElementById('quick-restock-reason').value;
    
    fetch('/inventory/restock', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: parseInt(quantity),
            reason: reason
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert(data.message);
        }
        closeQuickRestockModal();
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while restocking');
        closeQuickRestockModal();
    });
});

// Close modal when clicking outside
document.getElementById('quick-restock-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeQuickRestockModal();
    }
});
</script>
@endsection
