@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Edit Inventory - {{ $product->name }}</h2>
            <a href="{{ route('inventory.index') }}" class="text-gray-600 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </a>
        </div>

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('inventory.update', $product) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Product Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Product Name
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                        required>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Current Stock -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Current Stock</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $product->stock_quantity }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Min Stock Level</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $product->min_stock_level }}</p>
                        </div>
                    </div>
                </div>

                <!-- New Stock Quantity -->
                <div>
                    <label for="stock_quantity" class="block text-sm font-medium text-gray-700 mb-2">
                        New Stock Quantity
                    </label>
                    <input type="number" name="stock_quantity" id="stock_quantity" 
                        value="{{ old('stock_quantity', $product->stock_quantity) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('stock_quantity') border-red-500 @enderror"
                        min="0" required>
                    @error('stock_quantity')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">
                        Change: <span id="stock-change" class="font-semibold">0</span>
                    </p>
                </div>

                <!-- Min Stock Level -->
                <div>
                    <label for="min_stock_level" class="block text-sm font-medium text-gray-700 mb-2">
                        Minimum Stock Level
                    </label>
                    <input type="number" name="min_stock_level" id="min_stock_level" 
                        value="{{ old('min_stock_level', $product->min_stock_level) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('min_stock_level') border-red-500 @enderror"
                        min="0" required>
                    @error('min_stock_level')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price -->
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                        Sale Price ($)
                    </label>
                    <input type="number" name="price" id="price" step="0.01"
                        value="{{ old('price', $product->price) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('price') border-red-500 @enderror"
                        min="0" required>
                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-4 pt-4">
                    <a href="{{ route('inventory.index') }}" 
                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </a>
                    <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Update Inventory
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // Calculate stock change
    const currentStock = {{ $product->stock_quantity }};
    const stockInput = document.getElementById('stock_quantity');
    const stockChange = document.getElementById('stock-change');

    stockInput.addEventListener('input', function() {
        const newStock = parseInt(this.value) || 0;
        const change = newStock - currentStock;
        const changeText = change > 0 ? `+${change}` : change;
        const changeColor = change > 0 ? 'text-green-600' : (change < 0 ? 'text-red-600' : 'text-gray-600');
        
        stockChange.textContent = changeText;
        stockChange.className = `font-semibold ${changeColor}`;
    });
</script>
@endsection
