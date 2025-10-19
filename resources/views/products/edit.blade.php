@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Edit Product</h1>
            <a href="{{ route('products.index') }}" class="btn-secondary">
                <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Products
            </a>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <p class="text-sm text-blue-800">
                <strong>Note:</strong> This is the Catalog editor. You can only edit product name, description, image, and category here. 
                To edit stock levels, prices, or SKU, go to <a href="{{ route('inventory.index') }}" class="underline font-semibold">Inventory Management</a>.
            </p>
        </div>

        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Product Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                <select id="category_id" name="category_id" required 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('category_id') border-red-500 @enderror">
                    <option value="">Select a category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Image Upload Options -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Product Image (Optional)</label>
                
                <!-- Toggle between File and URL -->
                <div class="flex space-x-4 mb-3">
                    <label class="flex items-center cursor-pointer">
                        <input type="radio" name="image_type" value="file" checked onchange="toggleImageInput('file')" class="mr-2">
                        <span class="text-sm text-gray-700">Upload File</span>
                    </label>
                    <label class="flex items-center cursor-pointer">
                        <input type="radio" name="image_type" value="url" {{ $product->image_url ? 'checked' : '' }} onchange="toggleImageInput('url')" class="mr-2">
                        <span class="text-sm text-gray-700">Image URL</span>
                    </label>
                </div>
                
                <!-- File Upload -->
                <div id="image-file-input" class="{{ $product->image_url ? 'hidden' : '' }}">
                    <input type="file" id="image_file" name="image_file" accept="image/*"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <p class="mt-1 text-xs text-gray-500">Supported: JPG, PNG, GIF (Max 2MB)</p>
                </div>
                
                <!-- URL Input -->
                <div id="image-url-input" class="{{ !$product->image_url ? 'hidden' : '' }}">
                    <input type="url" id="image_url" name="image_url" value="{{ old('image_url', $product->image_url) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="https://example.com/image.jpg">
                </div>
                
                <!-- Current Image Preview -->
                @if($product->image_url)
                    <div class="mt-3">
                        <p class="text-xs text-gray-500 mb-2">Current Image:</p>
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-32 h-32 object-cover rounded-lg border border-gray-200">
                    </div>
                @endif
            </div>
            
            <script>
            function toggleImageInput(type) {
                const fileInput = document.getElementById('image-file-input');
                const urlInput = document.getElementById('image-url-input');
                
                if (type === 'file') {
                    fileInput.classList.remove('hidden');
                    urlInput.classList.add('hidden');
                    document.getElementById('image_url').value = '';
                } else {
                    fileInput.classList.add('hidden');
                    urlInput.classList.remove('hidden');
                    document.getElementById('image_file').value = '';
                }
            }
            </script>

            <div class="flex justify-end space-x-3 pt-6 border-t">
                <a href="{{ route('products.index') }}" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary">Update Product</button>
            </div>
        </form>
        
        <!-- Delete Form (Separate) -->
        <form action="{{ route('products.destroy', $product) }}" method="POST" class="mt-6">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-600 hover:text-red-800 font-medium" 
                    onclick="return confirm('Are you sure you want to delete this product?')">
                🗑️ Delete Product
            </button>
        </form>
    </div>
</div>
@endsection
