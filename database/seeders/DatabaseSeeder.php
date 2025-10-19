<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create categories
        $beverages = Category::create([
            'name' => 'Beverages',
            'description' => 'Hot and cold drinks',
            'color' => '#3B82F6'
        ]);

        $food = Category::create([
            'name' => 'Food',
            'description' => 'Pastries, sandwiches, and meals',
            'color' => '#10B981'
        ]);

        $desserts = Category::create([
            'name' => 'Desserts',
            'description' => 'Sweet treats and cakes',
            'color' => '#F59E0B'
        ]);

        // Create products
        $products = [
            // Beverages
            ['name' => 'Espresso', 'sku' => 'BEV001', 'price' => 2.50, 'cost' => 0.80, 'stock_quantity' => 100, 'category_id' => $beverages->id],
            ['name' => 'Americano', 'sku' => 'BEV002', 'price' => 3.00, 'cost' => 0.90, 'stock_quantity' => 100, 'category_id' => $beverages->id],
            ['name' => 'Latte', 'sku' => 'BEV003', 'price' => 4.50, 'cost' => 1.20, 'stock_quantity' => 80, 'category_id' => $beverages->id],
            ['name' => 'Cappuccino', 'sku' => 'BEV004', 'price' => 4.00, 'cost' => 1.10, 'stock_quantity' => 75, 'category_id' => $beverages->id],
            ['name' => 'Iced Latte', 'sku' => 'BEV005', 'price' => 4.75, 'cost' => 1.30, 'stock_quantity' => 60, 'category_id' => $beverages->id],
            ['name' => 'Green Tea', 'sku' => 'BEV006', 'price' => 2.75, 'cost' => 0.70, 'stock_quantity' => 90, 'category_id' => $beverages->id],
            
            // Food
            ['name' => 'Croissant', 'sku' => 'FOOD001', 'price' => 3.50, 'cost' => 1.00, 'stock_quantity' => 25, 'category_id' => $food->id],
            ['name' => 'Bagel with Cream Cheese', 'sku' => 'FOOD002', 'price' => 4.25, 'cost' => 1.50, 'stock_quantity' => 30, 'category_id' => $food->id],
            ['name' => 'Avocado Toast', 'sku' => 'FOOD003', 'price' => 8.50, 'cost' => 3.00, 'stock_quantity' => 20, 'category_id' => $food->id],
            ['name' => 'Grilled Sandwich', 'sku' => 'FOOD004', 'price' => 7.75, 'cost' => 2.50, 'stock_quantity' => 15, 'category_id' => $food->id],
            
            // Desserts
            ['name' => 'Chocolate Muffin', 'sku' => 'DES001', 'price' => 3.25, 'cost' => 1.00, 'stock_quantity' => 20, 'category_id' => $desserts->id],
            ['name' => 'Cheesecake Slice', 'sku' => 'DES002', 'price' => 5.50, 'cost' => 2.00, 'stock_quantity' => 12, 'category_id' => $desserts->id],
            ['name' => 'Chocolate Chip Cookie', 'sku' => 'DES003', 'price' => 2.25, 'cost' => 0.75, 'stock_quantity' => 40, 'category_id' => $desserts->id],
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }

        // Create sample customers
        $customers = [
            ['name' => 'John Smith', 'email' => 'john@example.com', 'phone' => '+1234567890'],
            ['name' => 'Sarah Johnson', 'email' => 'sarah@example.com', 'phone' => '+1234567891'],
            ['name' => 'Mike Davis', 'email' => 'mike@example.com', 'phone' => '+1234567892'],
            ['name' => 'Emily Brown', 'email' => 'emily@example.com', 'phone' => '+1234567893'],
        ];

        foreach ($customers as $customerData) {
            Customer::create($customerData);
        }

        // Create sample sales for the dashboard
        $this->createSampleSales();
    }

    private function createSampleSales()
    {
        $products = Product::all();
        $customers = Customer::all();

        // Create sales for the current month
        for ($i = 0; $i < 50; $i++) {
            $customer = $customers->random();
            $saleDate = now()->subDays(rand(0, 30));
            
            $sale = Sale::create([
                'transaction_id' => 'TXN-' . $saleDate->format('Ymd') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'customer_id' => rand(0, 1) ? $customer->id : null, // 50% chance of having a customer
                'subtotal' => 0,
                'tax_amount' => 0,
                'discount_amount' => 0,
                'total_amount' => 0,
                'payment_method' => ['cash', 'card', 'digital_wallet'][rand(0, 2)],
                'status' => 'completed',
                'completed_at' => $saleDate,
                'created_at' => $saleDate,
                'updated_at' => $saleDate,
            ]);

            // Add 1-4 items to each sale
            $itemCount = rand(1, 4);
            $subtotal = 0;

            for ($j = 0; $j < $itemCount; $j++) {
                $product = $products->random();
                $quantity = rand(1, 3);
                $unitPrice = $product->price;
                $totalPrice = $unitPrice * $quantity;

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                ]);

                $subtotal += $totalPrice;
            }

            // Update sale totals
            $discountAmount = $subtotal > 20 ? rand(0, 5) : 0;
            $taxAmount = ($subtotal - $discountAmount) * 0.085; // 8.5% tax
            $totalAmount = $subtotal - $discountAmount + $taxAmount;

            $sale->update([
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
            ]);

            // Update customer stats if customer exists
            if ($sale->customer_id) {
                $customer->updateSpendingStats($totalAmount);
            }
        }
    }
}
