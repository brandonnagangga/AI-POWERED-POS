@extends('layouts.app')

@section('title', 'Point of Sale')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 h-full">
    <!-- Products Section -->
    <div class="lg:col-span-2">
        <div class="card h-full">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold text-gray-900">Products</h2>
                <div class="flex space-x-2">
                    <input type="text" id="product-search" placeholder="Search products..." class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <select id="category-filter" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Categories</option>
                        @foreach($categories as $categoryName => $products)
                            <option value="{{ $categoryName }}">{{ $categoryName }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 max-h-96 overflow-y-auto">
                @foreach($products as $product)
                <div class="product-card bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow cursor-pointer" 
                     data-product-id="{{ $product->id }}" 
                     data-category="{{ $product->category->name ?? 'Uncategorized' }}">
                    <div class="aspect-square bg-gray-100 rounded-lg mb-3 flex items-center justify-center">
                        @if($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover rounded-lg">
                        @else
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        @endif
                    </div>
                    <h3 class="font-medium text-gray-900 text-sm mb-1">{{ $product->name }}</h3>
                    <p class="text-blue-600 font-semibold">${{ number_format($product->price, 2) }}</p>
                    <p class="text-xs text-gray-500">Stock: {{ $product->stock_quantity }}</p>
                    @if($product->isLowStock())
                        <span class="inline-block mt-1 px-2 py-1 text-xs bg-red-100 text-red-800 rounded-full">Low Stock</span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <!-- Cart Section -->
    <div class="lg:col-span-1">
        <div class="card h-full flex flex-col">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Current Sale</h2>
            
            <!-- Cart Items -->
            <div id="cart-items" class="flex-1 overflow-y-auto mb-6 space-y-2">
                <div id="empty-cart" class="text-center text-gray-500 py-8">
                    <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6M7 13l-1.5-6m0 0h15M17 21a2 2 0 100-4 2 2 0 000 4zM9 21a2 2 0 100-4 2 2 0 000 4z"></path>
                    </svg>
                    <p>No items in cart</p>
                </div>
                <!-- Cart items will be dynamically added here -->
            </div>
            
            <!-- Customer Selection -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Customer (Optional)</label>
                <select id="customer-select" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Walk-in Customer</option>
                    <!-- Customers will be loaded via AJAX -->
                </select>
            </div>
            
            <!-- Discount and Tax -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Discount ($)</label>
                    <input type="number" id="discount-amount" step="0.01" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tax (%)</label>
                    <input type="number" id="tax-rate" step="0.01" min="0" max="100" value="8.5" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            
            <!-- Totals -->
            <div class="border-t pt-4 mb-6">
                <div class="flex justify-between text-sm mb-2">
                    <span>Subtotal:</span>
                    <span id="subtotal">$0.00</span>
                </div>
                <div class="flex justify-between text-sm mb-2">
                    <span>Discount:</span>
                    <span id="discount-display">$0.00</span>
                </div>
                <div class="flex justify-between text-sm mb-2">
                    <span>Tax:</span>
                    <span id="tax-display">$0.00</span>
                </div>
                <div class="flex justify-between text-lg font-semibold">
                    <span>Total:</span>
                    <span id="total-amount">$0.00</span>
                </div>
            </div>
            
            <!-- Payment Method -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Payment Method</label>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" class="payment-method-btn btn-secondary" data-method="cash">Cash</button>
                    <button type="button" class="payment-method-btn btn-secondary" data-method="card">Card</button>
                    <button type="button" class="payment-method-btn btn-secondary" data-method="digital_wallet">Digital</button>
                </div>
            </div>

            <!-- Payment Amount Input -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Amount Paid</label>
                <input type="number" id="amount-paid" step="0.01" min="0" placeholder="0.00" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <div id="change-amount" class="mt-2 text-sm font-medium text-green-600 hidden">
                    Change: $<span id="change-value">0.00</span>
                </div>
            </div>
            
            <!-- Checkout Button -->
            <button id="checkout-btn" class="w-full btn-primary" disabled>
                Complete Sale
            </button>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div id="confirmation-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-center w-12 h-12 mx-auto bg-green-100 rounded-full mb-4">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 text-center mb-4">Confirm Sale</h3>
            <div class="bg-gray-50 rounded-lg p-4 mb-4">
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-600">Total Amount:</span>
                    <span class="font-semibold" id="confirm-total">$0.00</span>
                </div>
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-600">Payment Method:</span>
                    <span class="font-semibold capitalize" id="confirm-payment-method">-</span>
                </div>
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-600">Amount Paid:</span>
                    <span class="font-semibold" id="confirm-amount-paid">$0.00</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Change:</span>
                    <span class="font-semibold text-green-600" id="confirm-change">$0.00</span>
                </div>
            </div>
            <p class="text-sm text-gray-600 text-center mb-4">Are you sure you want to complete this sale?</p>
            <div class="flex justify-end space-x-2">
                <button id="cancel-sale" class="btn-secondary">Cancel</button>
                <button id="confirm-sale" class="btn-primary">Confirm & Print Receipt</button>
            </div>
        </div>
    </div>
</div>

<!-- Quantity Modal -->
<div id="quantity-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Select Quantity</h3>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Product: <span id="modal-product-name"></span></label>
                <label class="block text-sm font-medium text-gray-700 mb-2">Available Stock: <span id="modal-stock"></span></label>
                <input type="number" id="quantity-input" min="1" value="1" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex justify-end space-x-2">
                <button id="cancel-quantity" class="btn-secondary">Cancel</button>
                <button id="confirm-quantity" class="btn-primary">Add to Cart</button>
            </div>
        </div>
    </div>
</div>

<script>
let cart = {};
let selectedPaymentMethod = null;
let selectedProductId = null;

// Product search and filter
document.getElementById('product-search').addEventListener('input', filterProducts);
document.getElementById('category-filter').addEventListener('change', filterProducts);

function filterProducts() {
    const searchTerm = document.getElementById('product-search').value.toLowerCase();
    const selectedCategory = document.getElementById('category-filter').value;
    const productCards = document.querySelectorAll('.product-card');
    
    productCards.forEach(card => {
        const productName = card.querySelector('h3').textContent.toLowerCase();
        const productCategory = card.dataset.category;
        
        const matchesSearch = productName.includes(searchTerm);
        const matchesCategory = !selectedCategory || productCategory === selectedCategory;
        
        card.style.display = matchesSearch && matchesCategory ? 'block' : 'none';
    });
}

// Product selection
document.querySelectorAll('.product-card').forEach(card => {
    card.addEventListener('click', function() {
        const productId = this.dataset.productId;
        const productName = this.querySelector('h3').textContent;
        const stock = parseInt(this.querySelector('.text-xs').textContent.replace('Stock: ', ''));
        
        selectedProductId = productId;
        document.getElementById('modal-product-name').textContent = productName;
        document.getElementById('modal-stock').textContent = stock;
        document.getElementById('quantity-input').max = stock;
        document.getElementById('quantity-modal').classList.remove('hidden');
    });
});

// Quantity modal
document.getElementById('cancel-quantity').addEventListener('click', function() {
    document.getElementById('quantity-modal').classList.add('hidden');
});

document.getElementById('confirm-quantity').addEventListener('click', function() {
    const quantity = parseInt(document.getElementById('quantity-input').value);
    const maxStock = parseInt(document.getElementById('quantity-input').max);
    
    // Validate quantity
    if (quantity <= 0) {
        alert('Invalid quantity. Please enter a positive number.');
        return;
    }
    
    if (quantity > maxStock) {
        alert(`Insufficient stock. Only ${maxStock} items available.`);
        return;
    }
    
    if (selectedProductId) {
        addToCart(selectedProductId, quantity);
    }
    document.getElementById('quantity-modal').classList.add('hidden');
});

// Payment method selection
document.querySelectorAll('.payment-method-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.payment-method-btn').forEach(b => b.classList.remove('bg-blue-600', 'text-white'));
        this.classList.add('bg-blue-600', 'text-white');
        selectedPaymentMethod = this.dataset.method;
        updateCheckoutButton();
    });
});

// Add to cart
function addToCart(productId, quantity) {
    fetch('/pos/add-item', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            cart = data.cart;
            updateCartDisplay();
        } else {
            alert(data.message);
        }
    });
}

// Remove from cart
function removeFromCart(productId) {
    fetch('/pos/remove-item', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            cart = data.cart;
            updateCartDisplay();
        }
    });
}

// Update cart display
function updateCartDisplay() {
    const cartItemsContainer = document.getElementById('cart-items');
    const emptyCart = document.getElementById('empty-cart');
    
    if (Object.keys(cart).length === 0) {
        // Show empty cart message
        emptyCart.style.display = 'block';
        // Remove all cart items but keep empty cart div
        const cartItems = cartItemsContainer.querySelectorAll('.flex.justify-between');
        cartItems.forEach(item => item.remove());
    } else {
        // Hide empty cart message
        emptyCart.style.display = 'none';
        
        // Remove existing cart items (but not empty cart div)
        const existingItems = cartItemsContainer.querySelectorAll('.flex.justify-between');
        existingItems.forEach(item => item.remove());
        
        // Add cart items
        Object.values(cart).forEach(item => {
            const itemElement = document.createElement('div');
            itemElement.className = 'flex justify-between items-center py-2 border-b bg-white rounded px-2';
            itemElement.innerHTML = `
                <div class="flex-1">
                    <h4 class="font-medium text-sm">${item.name}</h4>
                    <p class="text-xs text-gray-500">${item.quantity} × $${parseFloat(item.price).toFixed(2)}</p>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="font-medium">$${parseFloat(item.total).toFixed(2)}</span>
                    <button onclick="removeFromCart(${item.product_id})" class="text-red-600 hover:text-red-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
            `;
            cartItemsContainer.appendChild(itemElement);
        });
    }
    
    updateTotals();
    updateCheckoutButton();
}

// Update totals
function updateTotals() {
    const subtotal = Object.values(cart).reduce((sum, item) => sum + item.total, 0);
    const discountAmount = parseFloat(document.getElementById('discount-amount').value) || 0;
    const taxRate = parseFloat(document.getElementById('tax-rate').value) || 0;
    const taxAmount = (subtotal - discountAmount) * (taxRate / 100);
    const total = subtotal - discountAmount + taxAmount;
    
    document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
    document.getElementById('discount-display').textContent = `$${discountAmount.toFixed(2)}`;
    document.getElementById('tax-display').textContent = `$${taxAmount.toFixed(2)}`;
    document.getElementById('total-amount').textContent = `$${total.toFixed(2)}`;
}

// Update checkout button
function updateCheckoutButton() {
    const checkoutBtn = document.getElementById('checkout-btn');
    const hasItems = Object.keys(cart).length > 0;
    const hasPaymentMethod = selectedPaymentMethod !== null;
    
    checkoutBtn.disabled = !(hasItems && hasPaymentMethod);
}

// Payment amount calculation
document.getElementById('amount-paid').addEventListener('input', function() {
    const amountPaid = parseFloat(this.value) || 0;
    const totalAmount = parseFloat(document.getElementById('total-amount').textContent.replace('$', '')) || 0;
    const change = amountPaid - totalAmount;
    
    if (change >= 0) {
        document.getElementById('change-amount').classList.remove('hidden');
        document.getElementById('change-value').textContent = change.toFixed(2);
    } else {
        document.getElementById('change-amount').classList.add('hidden');
    }
});

// Discount and tax change handlers
document.getElementById('discount-amount').addEventListener('input', updateTotals);
document.getElementById('tax-rate').addEventListener('input', updateTotals);

// Show confirmation modal
document.getElementById('checkout-btn').addEventListener('click', function() {
    const totalAmount = parseFloat(document.getElementById('total-amount').textContent.replace('$', '')) || 0;
    const amountPaid = parseFloat(document.getElementById('amount-paid').value) || 0;
    const change = amountPaid - totalAmount;
    
    // Validate payment amount
    if (amountPaid < totalAmount) {
        alert('Insufficient payment amount!');
        return;
    }
    
    // Populate confirmation modal
    document.getElementById('confirm-total').textContent = `$${totalAmount.toFixed(2)}`;
    document.getElementById('confirm-payment-method').textContent = selectedPaymentMethod.replace('_', ' ');
    document.getElementById('confirm-amount-paid').textContent = `$${amountPaid.toFixed(2)}`;
    document.getElementById('confirm-change').textContent = `$${change.toFixed(2)}`;
    
    // Show modal
    document.getElementById('confirmation-modal').classList.remove('hidden');
});

// Cancel sale confirmation
document.getElementById('cancel-sale').addEventListener('click', function() {
    document.getElementById('confirmation-modal').classList.add('hidden');
});

// Confirm and complete sale
document.getElementById('confirm-sale').addEventListener('click', function() {
    const customerId = document.getElementById('customer-select').value || null;
    const discountAmount = parseFloat(document.getElementById('discount-amount').value) || 0;
    const taxRate = parseFloat(document.getElementById('tax-rate').value) || 0;
    const amountPaid = parseFloat(document.getElementById('amount-paid').value) || 0;
    
    fetch('/pos/checkout', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            payment_method: selectedPaymentMethod,
            customer_id: customerId,
            discount_amount: discountAmount,
            tax_rate: taxRate,
            amount_paid: amountPaid
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Hide confirmation modal
            document.getElementById('confirmation-modal').classList.add('hidden');
            
            // Open receipt in new tab
            window.open(`/pos/receipt/${data.sale_id}`, '_blank');
            
            // Reset cart and form
            cart = {};
            selectedPaymentMethod = null;
            document.getElementById('discount-amount').value = '';
            document.getElementById('amount-paid').value = '';
            document.getElementById('customer-select').value = '';
            document.getElementById('change-amount').classList.add('hidden');
            document.querySelectorAll('.payment-method-btn').forEach(b => b.classList.remove('bg-blue-600', 'text-white'));
            updateCartDisplay();
        } else {
            alert(data.message);
        }
    });
});

// Update totals when discount or tax changes
document.getElementById('discount-amount').addEventListener('input', updateTotals);
document.getElementById('tax-rate').addEventListener('input', updateTotals);

// Load cart from session on page load
function loadCart() {
    fetch('/pos/get-cart', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            cart = data.cart || {};
            updateCartDisplay();
        }
    })
    .catch(error => {
        console.error('Error loading cart:', error);
        updateCartDisplay();
    });
}

// Initialize
loadCart();
</script>
@endsection
